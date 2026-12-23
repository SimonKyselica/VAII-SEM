<?php

namespace App\Controllers;

use App\Models\Project;
use App\Models\Question;
use App\Models\Questionnaire;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class QuestionnaireController
 * CRUD for the questionnaires of a game. The list and a new questionnaire get the game in the URL (?project=1).
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Controllers
 */
class QuestionnaireController extends BaseController
{
    /**
     * Questionnaires are managed only by the owner of the game.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index', 'results', 'add', 'edit', 'save', 'delete' => $this->user->isLoggedIn()
                && $this->user->canManageProject($this->getProjectOr404($request)),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        $project = $this->getProjectOr404($request);
        return $this->html(['project' => $project, 'questionnaires' => $project->getQuestionnaires()]);
    }

    /**
     * Displays the answers of testers, separately for each build.
     */
    public function results(Request $request): Response
    {
        // Not getQuestionnaireOr404(): that one refuses questionnaires that already have answers
        $questionnaire = Questionnaire::getOne((int)$request->value('id')) ?? throw new HttpException(404);
        return $this->html([
            'project' => $questionnaire->getProject(),
            'questionnaire' => $questionnaire,
            'builds' => $questionnaire->getBuilds(),
            'averages' => $questionnaire->getAverages(),
            'textAnswers' => $questionnaire->getTextAnswers(),
        ]);
    }

    public function add(Request $request): Response
    {
        return $this->form($this->getProjectOr404($request), new Questionnaire(), [], []);
    }

    public function edit(Request $request): Response
    {
        $questionnaire = $this->getQuestionnaireOr404($request);
        return $this->form($questionnaire->getProject(), $questionnaire, $questionnaire->getQuestions(), []);
    }

    /**
     * Saves a new questionnaire (empty id) or changes an existing one, including its questions.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $project = $this->getProjectOr404($request);
        $isNew = (int)$request->value('id') === 0;
        $questionnaire = $isNew ? new Questionnaire() : $this->getQuestionnaireOr404($request);
        $questionnaire->setFromRequest($request);
        $questionnaire->setTitle(trim((string)$questionnaire->getTitle()));
        $questions = Question::fromForm($request->post('questions'));

        $errors = $this->validate($questionnaire, $questions);
        if (count($errors) > 0) {
            return $this->form($project, $questionnaire, $questions, $errors);
        }

        if ($isNew) {
            $questionnaire->setProjectId($project->getId());
            $questionnaire->setCreatedAt(date('Y-m-d H:i:s'));
        }
        $questionnaire->saveWithQuestions($questions);
        return $this->redirect($this->url('questionnaire.index', ['project' => $project->getId()]));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $questionnaire = $this->getQuestionnaireOr404($request);
        $questionnaire->delete();
        return $this->redirect($this->url('questionnaire.index', ['project' => $questionnaire->getProjectId()]));
    }

    /**
     * @param Question[] $questions
     */
    private function form(Project $project, Questionnaire $questionnaire, array $questions, array $errors): Response
    {
        return $this->html([
            'project' => $project,
            'questionnaire' => $questionnaire,
            'questions' => count($questions) > 0 ? $questions : [new Question()], // always at least one empty row
            'errors' => $errors,
        ], 'form');
    }

    /**
     * @param Question[] $questions
     * @return string[] Error messages for the user, empty if everything is valid.
     */
    private function validate(Questionnaire $questionnaire, array $questions): array
    {
        $errors = [];

        if ($questionnaire->getTitle() === '' || mb_strlen($questionnaire->getTitle()) > 100) {
            $errors[] = 'Title must have 1–100 characters.';
        }
        if (count($questions) === 0 || count($questions) > 30) {
            $errors[] = 'A questionnaire must have 1–30 questions.';
        }
        foreach ($questions as $question) {
            if (mb_strlen($question->getText()) > Question::TEXT_MAX) {
                $errors[] = 'A question can have at most ' . Question::TEXT_MAX . ' characters.';
                break;
            }
        }

        return $errors;
    }

    /**
     * The game from the request: with an id it is the game of that questionnaire, otherwise the one in ?project=1.
     */
    private function getProjectOr404(Request $request): Project
    {
        $id = (int)$request->value('id');
        $project = $id > 0
            ? Questionnaire::getOne($id)?->getProject()
            : Project::getOne((int)$request->value('project'));
        return $project ?? throw new HttpException(404);
    }

    /**
     * Used only by edit, save and delete, and none of them is allowed for a locked questionnaire.
     *
     * @throws HttpException 404 if it does not exist, 409 if testers have already answered it.
     */
    private function getQuestionnaireOr404(Request $request): Questionnaire
    {
        $questionnaire = Questionnaire::getOne((int)$request->value('id')) ?? throw new HttpException(404);
        if ($questionnaire->isLocked()) {
            throw new HttpException(409, 'Testers have already answered this questionnaire, it cannot be changed.');
        }
        return $questionnaire;
    }
}