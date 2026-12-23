<?php

namespace App\Controllers;

use App\Models\Build;
use App\Models\Project;
use App\Models\Questionnaire;
use App\Models\Report;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class BuildController
 * CRUD for the builds (test versions) of a game. The list and a new build get the game in the URL (?project=1).
 *
 * AI: partly generated with Claude (Anthropic): link to the game, permission checks and validation.
 *
 * @package App\Controllers
 */
class BuildController extends BaseController
{
    /**
     * Displays the list of builds, newest first, with the number of reports of each build.
     */
    public function index(Request $request): Response
    {
        $project = $this->getProjectOr404($request);
        return $this->html(['project' => $project, 'builds' => $project->getBuilds()]);
    }

    /**
     * The list of builds is public (testers decide what to download). Everything else is for the owner of the game.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index' => true,
            'add', 'edit', 'save', 'delete' => $this->user->isLoggedIn()
                && $this->user->canManageProject($this->getProjectOr404($request)),
            default => false,
        };
    }

    /**
     * Displays an empty form for a new build.
     */
    public function add(Request $request): Response
    {
        return $this->form($this->getProjectOr404($request), new Build(), []);
    }

    /**
     * Displays the form filled with an existing build.
     *
     * @throws HttpException 404 if the build does not exist.
     */
    public function edit(Request $request): Response
    {
        $build = $this->getBuildOr404($request);
        return $this->form($build->getProject(), $build, []);
    }

    /**
     * Saves a new build (empty id) or changes an existing one, then redirects to the list.
     *
     * @throws HttpException 405 if the request is not POST, 404 if the edited build does not exist.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $project = $this->getProjectOr404($request);
        $build = (int)$request->value('id') > 0 ? $this->getBuildOr404($request) : new Build();

        $build->setFromRequest($request);
        $build->setProjectId($project->getId()); // not in $fillable, so a build cannot be moved to another game
        $build->setVersion(trim((string)$build->getVersion()));
        $build->setChangelog(trim((string)$build->getChangelog()));
        $build->setDownloadUrl(trim((string)$build->getDownloadUrl()));

        // Not in $fillable: only a questionnaire of the same game can be chosen. Older answers stay with their questionnaire.
        $questionnaire = Questionnaire::getOne((int)$request->post('questionnaireId'));
        $isOurs = $questionnaire?->getProjectId() === $project->getId();
        $build->setQuestionnaireId($isOurs ? $questionnaire->getId() : null);

        $errors = $this->validate($build);
        if (count($errors) > 0) {
            return $this->form($project, $build, $errors);
        }

        $build->save();
        return $this->redirect($this->url('build.index', ['project' => $project->getId()]));
    }

    /**
     * Deletes a build that has no reports and redirects to the list.
     *
     * @throws HttpException 405 if not POST, 404 if the build does not exist, 409 if it still has reports.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $build = $this->getBuildOr404($request);

        // The FK (ON DELETE RESTRICT) would stop it anyway, but with an SQL error page; this message is readable
        $count = Report::getCount('`buildId` = ?', [$build->getId()]);
        if ($count > 0) {
            throw new HttpException(409, "Build {$build->getVersion()} still has $count report(s). Move them to another build or delete them first.");
        }
        
        if ($build->countSubmissions() > 0) {
            throw new HttpException(409, "Testers have already answered the questionnaire of build {$build->getVersion()}.");
        }
        $build->delete();
        return $this->redirect($this->url('build.index', ['project' => $build->getProjectId()]));
    }

    private function form(Project $project, Build $build, array $errors): Response
    {
        return $this->html(['project' => $project, 'build' => $build, 'errors' => $errors], 'form');
    }

    /**
     * The game from the request: with an id it is the game of that build, otherwise the one in ?project=1.
     *
     * Used by authorize() and by the actions, so both always mean the same game.
     */
    private function getProjectOr404(Request $request): Project
    {
        $id = (int)$request->value('id');
        $project = $id > 0 ? Build::getOne($id)?->getProject() : Project::getOne((int)$request->value('project'));
        return $project ?? throw new HttpException(404);
    }

    private function getBuildOr404(Request $request): Build
    {
        return Build::getOne((int)$request->value('id')) ?? throw new HttpException(404);
    }

    /**
     * @return string[] Error messages for the user, empty if everything is valid.
     */
    private function validate(Build $build): array
    {
        $errors = [];

        if ($build->getVersion() === '') {
            $errors[] = 'Version is required.';
        } elseif (mb_strlen($build->getVersion()) > 20) {
            $errors[] = 'Version can have at most 20 characters.';
        }

        if (!array_key_exists((string)$build->getPlatform(), Build::PLATFORMS)) {
            $errors[] = 'Choose a platform.';
        }

        if (mb_strlen($build->getChangelog()) > Build::CHANGELOG_MAX) {
            $errors[] = 'Changelog can have at most ' . Build::CHANGELOG_MAX . ' characters.';
        }

        // FILTER_VALIDATE_URL also accepts javascript://… and the link would then run a script, so check http(s) too
        if (filter_var($build->getDownloadUrl(), FILTER_VALIDATE_URL) === false
            || preg_match('#^https?://#i', $build->getDownloadUrl()) !== 1
            || mb_strlen($build->getDownloadUrl()) > 255
        ) {
            $errors[] = 'Download link must be a full URL starting with https:// or http://.';
        }

        // <input type="date"> sends Y-m-d, the same format as the DATE column. PHP turns 2026-02-31 into 2026-03-03
        // without an error, so the date is valid only if it stays the same when it is written back.
        $releasedAt = (string)$build->getReleasedAt();
        $date = \DateTime::createFromFormat('Y-m-d', $releasedAt);
        if ($date === false || $date->format('Y-m-d') !== $releasedAt) {
            $errors[] = 'Choose a release date.';
        }

        return $errors;
    }
}