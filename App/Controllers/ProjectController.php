<?php

namespace App\Controllers;

use App\Helpers\ImageUpload;
use App\Models\Project;
use App\Models\ProjectTester;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\UploadedFile;

/**
 * Class ProjectController
 * Detail of a game, its CRUD for the developer, and joining the testing.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Controllers
 */
class ProjectController extends BaseController
{
    /**
     * The detail is public, everything else needs a logged-in user with the right permission.
     */
    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'show') {
            return true;
        }
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        // Without an id, save creates a new game
        if ($action === 'save' && !$this->hasId($request)) {
            $action = 'add';
        }

        return match ($action) {
            'index' => true,
            'add' => $this->user->canCreateProject(),
            'edit', 'save' => $this->user->canManageProject($this->getProjectOr404($request)),
            'delete' => $this->user->canDeleteProject($this->getProjectOr404($request)),
            'join', 'leave' => $this->user->canJoinProject($this->getProjectOr404($request)),
            default => false,
        };
    }

    /**
     * My projects: games the user owns and games the user tests.
     */
    public function index(Request $request): Response
    {
        $userId = $this->user->getId();
        return $this->html([
            'owned' => Project::getAll('`userId` = ?', [$userId], '`createdAt` desc'),
            'tested' => Project::getAll(
                '`id` IN (SELECT `projectId` FROM `project_testers` WHERE `userId` = ?)',
                [$userId],
                '`name`'
            ),
        ]);
    }

    /**
     * Displays the detail of a game.
     */
    public function show(Request $request): Response
    {
        $project = $this->getProjectOr404($request);
        return $this->html(['project' => $project, 'builds' => $project->getBuilds()]);
    }

    public function add(Request $request): Response
    {
        return $this->html(['project' => new Project(), 'errors' => []], 'form');
    }

    public function edit(Request $request): Response
    {
        return $this->html(['project' => $this->getProjectOr404($request), 'errors' => []], 'form');
    }

    /**
     * Saves a new game (empty id) or changes an existing one, including its cover image.
     */
    public function save(Request $request): Response
    {
        $this->requirePost($request);

        $project = $this->hasId($request) ? $this->getProjectOr404($request) : new Project();
        $project->setFromRequest($request); // only name, genre and description (Project::$fillable)
        $project->setName(trim((string)$project->getName()));
        $project->setDescription(trim((string)$project->getDescription()));

        $cover = $request->file('cover');
        $errors = $this->validate($project, $cover);
        if (count($errors) > 0) {
            return $this->html(['project' => $project, 'errors' => $errors], 'form');
        }

        if ($project->getId() === null) {
            $project->setUserId($this->user->getId());
            $project->setCreatedAt(date('Y-m-d H:i:s'));
        }

        $oldCover = '';
        if (ImageUpload::isSent($cover)) {
            $oldCover = (string)$project->getCoverImage();
            $project->setCoverImage(ImageUpload::store($cover));
        }

        $project->save();
        ImageUpload::delete($oldCover); // only now, when the database no longer points to the old file

        return $this->redirect($this->url('project.show', ['id' => $project->getId()]));
    }

    /**
     * Deletes the game with its builds, reports and cover image.
     */
    public function delete(Request $request): Response
    {
        $this->requirePost($request);

        $project = $this->getProjectOr404($request);
        $project->delete();
        ImageUpload::delete((string)$project->getCoverImage());

        return $this->redirect($this->url('home.index'));
    }

    /**
     * Adds the logged-in user to the testers of the game.
     */
    public function join(Request $request): Response
    {
        $this->requirePost($request);

        $project = $this->getProjectOr404($request);
        if (!$project->hasTester($this->user->getId())) {
            $tester = new ProjectTester();
            $tester->setProjectId($project->getId());
            $tester->setUserId($this->user->getId());
            $tester->setJoinedAt(date('Y-m-d H:i:s'));
            $tester->save();
        }

        return $this->testingResponse($request, $project, true);
    }

    /**
     * Removes the logged-in user from the testers. Reports they have written stay.
     */
    public function leave(Request $request): Response
    {
        $this->requirePost($request);

        $project = $this->getProjectOr404($request);
        foreach ($project->getTesters() as $tester) {
            if ($tester->getUserId() === $this->user->getId()) {
                $tester->delete();
            }
        }

        return $this->testingResponse($request, $project, false);
    }

    /**
     * JSON for projects.js, a redirect for a browser without JavaScript.
     */
    private function testingResponse(Request $request, Project $project, bool $joined): Response
    {
        if (!$request->wantsJson()) {
            return $this->redirect($this->url('project.show', ['id' => $project->getId()]));
        }
        return $this->json([
            'joined' => $joined,
            'testers' => ProjectTester::getCount('`projectId` = ?', [$project->getId()]),
        ]);
    }

    /**
     * Does the request name an existing game? An empty or missing id means a new one.
     */
    private function hasId(Request $request): bool
    {
        return (int)$request->value('id') > 0;
    }

    /**
     * The game from the request. Used by authorize() and by the actions, so both always mean the same game.
     */
    private function getProjectOr404(Request $request): Project
    {
        return Project::getOne((int)$request->value('id')) ?? throw new HttpException(404);
    }

    private function requirePost(Request $request): void
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
    }

    /**
     * @return string[] Error messages for the user, empty if everything is valid.
     */
    private function validate(Project $project, ?UploadedFile $cover): array
    {
        $errors = [];

        if ($project->getName() === '') {
            $errors[] = 'Name is required.';
        } elseif (mb_strlen($project->getName()) > 100) {
            $errors[] = 'Name can have at most 100 characters.';
        }

        if (!array_key_exists((string)$project->getGenre(), Project::GENRES)) {
            $errors[] = 'Choose a genre.';
        }

        if (mb_strlen($project->getDescription()) < 20 || mb_strlen($project->getDescription()) > 2000) {
            $errors[] = 'Description must have 20–2000 characters.';
        }

        if (ImageUpload::isSent($cover)) {
            $coverError = ImageUpload::validate($cover);
            if ($coverError !== null) {
                $errors[] = $coverError;
            }
        }

        return $errors;
    }
}