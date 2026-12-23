<?php

namespace App\Controllers;

use App\Models\Build;
use App\Models\Submission;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class SubmissionController
 * The questionnaire of a build from the tester's point of view. The build is in the URL (?build=5).
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Controllers
 */
class SubmissionController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'add', 'save' => $this->user->isLoggedIn()
                && $this->user->canFillQuestionnaire($this->getBuildOr404($request)),
            default => false,
        };
    }

    /**
     * Required by BaseController. The answers are on the page of the questionnaire, authorize() lets nobody in here.
     */
    public function index(Request $request): Response
    {
        throw new HttpException(404);
    }

    public function add(Request $request): Response
    {
        return $this->form($this->getBuildOr404($request), [], []);
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $build = $this->getBuildOr404($request);
        $sent = (array)$request->post('answers');
        $values = [];
        $errors = [];

        // We go through the questions, not through the sent data, so nobody can answer a question of another game
        foreach ($build->getQuestionnaire()->getQuestions() as $question) {
            $value = $sent[$question->getId()] ?? '';
            $value = is_string($value) ? trim($value) : '';
            $values[$question->getId()] = $value;

            $error = $question->getAnswerError($value);
            if ($error !== null) {
                $errors[] = $error;
            }
        }
        // Also stops answers to a questionnaire that the developer has replaced in the meantime
        if (count($errors) === 0 && implode('', $values) === '') {
            $errors[] = 'Answer at least one question.';
        }
        if (count($errors) > 0) {
            return $this->form($build, $values, $errors);
        }

        Submission::create($build->getId(), $build->getQuestionnaireId(), $this->user->getId(), $values);
        return $this->redirect($this->url('build.index', ['project' => $build->getProjectId()]));
    }

    private function form(Build $build, array $values, array $errors): Response
    {
        return $this->html([
            'project' => $build->getProject(),
            'build' => $build,
            'questionnaire' => $build->getQuestionnaire(),
            'values' => $values,
            'errors' => $errors,
        ], 'form');
    }

    private function getBuildOr404(Request $request): Build
    {
        return Build::getOne((int)$request->value('build')) ?? throw new HttpException(404);
    }
}