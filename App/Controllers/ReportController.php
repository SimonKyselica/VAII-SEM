<?php

namespace App\Controllers;

use App\Models\Report;
use App\Models\Build;
use App\Models\Project;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class ReportController
 * Handles actions related to the reports of a game. The list and a new report get the game in the URL (?project=1).
 *
 * AI: partly generated with Claude (Anthropic): link to the game, status change with AJAX and validation.
 *
 * @package App\Controllers
 */
class ReportController extends BaseController
{
    /**
     * Displays the list of reports with filters.
     *
     * @return Response The response object containing the rendered HTML for the reports page.
     */
    public function index(Request $request): Response
    {
        // All reports of the game; reports.js filters them in the browser (also ?build=3 from the builds page)
        $project = $this->getProjectOr404($request);
        return $this->html([
            'project' => $project,
            'reports' => $project->getReports(),
            'builds' => $project->getBuilds(),
        ]);
    }

    /**
     * Who may run which action. Called by the framework before every action of this controller.
     *
     * false for a guest = redirect to the login page, false for a logged-in user = 403 Forbidden.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        $project = $this->getProjectOr404($request);
        return match ($action) {
            'index', 'show' => $this->user->canViewReports($project),
            'add' => $this->user->canCreateReport($project),
            'edit', 'save', 'delete' => $this->canChangeReport($request, $action, $project),
            'status' => $this->user->canManageProject($project),
            default => false, // any other public method (e.g. ?a=setApp) is not an action
        };
    }

        /**
     * Displays one report with everything the tester wrote.
     */
    public function show(Request $request): Response
    {
        $report = $this->getReportOr404($request);
        return $this->html(['project' => $report->getProject(), 'report' => $report]);
    }

    /**
     * Displays an empty form for a new report.
     *
     * The form view is shared with the edit action, so it always gets a report and a (here empty) list of errors.
     *
     * @return Response The response object containing the rendered HTML for the report form.
     */
    public function add(Request $request): Response
    {
        return $this->form($this->getProjectOr404($request), new Report(), []);
    }

    /**
     * Displays the form filled with an existing report.
     *
     * @return Response The response object containing the rendered HTML for the report form.
     * @throws HttpException 404 if the report does not exist.
     */
    public function edit(Request $request): Response
    {
        $report = $this->getReportOr404($request);
        return $this->form($report->getProject(), $report, []);
    }

    /**
     * Saves a new report (empty id) or changes an existing one, then redirects to the list.
     *
     * If the data are not valid, the form is shown again with the errors and the values the user entered.
     *
     * @return Response Redirect to the list, or the form with errors.
     * @throws HttpException 405 if the request is not POST, 404 if the edited report does not exist.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $project = $this->getProjectOr404($request);

        // New report or an existing one? The hidden id field decides.
        $report = (int)$request->value('id') > 0 ? $this->getReportOr404($request) : new Report();

        // Only the owner may change the status. For others the field is ignored, even if someone adds it to the form.
        $fields = ['title', 'type', 'severity', 'description', 'steps'];
        if ($this->user->canManageProject($project)) {
            $fields[] = 'status';
        }
        $report->setFromRequest($request, $fields);
        $report->setBuildId((int)$request->post('buildId'));
        $report->setTitle(trim((string)$report->getTitle()));
        $report->setDescription(trim((string)$report->getDescription()));
        $report->setSteps(trim((string)$report->getSteps()));

        if ($report->getId() === null) {
            $report->setCreatedAt(date('Y-m-d H:i:s'));
            $report->setUserId($this->user->getId());
        }

        $errors = $this->validate($report, $project);
        if (count($errors) > 0) {
            return $this->form($project, $report, $errors);
        }

        $report->save();
        return $this->redirect($this->url('report.index', ['project' => $project->getId()]));
    }

    /**
     * Changes only the status. Called by reports.js from the select in the table, answers with JSON.
     *
     * @throws HttpException 400 if the status does not exist.
     */
    public function status(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $report = $this->getReportOr404($request);
        $status = (string)$request->post('status');
        if (!array_key_exists($status, Report::STATUSES)) {
            throw new HttpException(400, 'Unknown status.');
        }

        $report->setStatus($status);
        $report->save();
        return $this->json(['id' => $report->getId(), 'status' => $status, 'label' => $report->getStatusLabel()]);
    }

    /**
     * Deletes a report and redirects to the list.
     *
     * @return Response Redirect to the list.
     * @throws HttpException 405 if the request is not POST, 404 if the report does not exist.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $report = $this->getReportOr404($request);
        $projectId = $report->getProject()->getId();
        $report->delete();
        return $this->redirect($this->url('report.index', ['project' => $projectId]));
    }

    /**
     * The game from the request: with an id it is the game of that report, otherwise the one in ?project=1.
     *
     * Used by authorize() and by the actions, so both always mean the same game.
     */
    private function getProjectOr404(Request $request): Project
    {
        $id = (int)$request->value('id');
        $project = $id > 0 ? Report::getOne($id)?->getProject() : Project::getOne((int)$request->value('project'));
        return $project ?? throw new HttpException(404);
    }

    private function getReportOr404(Request $request): Report
    {
        return Report::getOne((int)$request->value('id')) ?? throw new HttpException(404);
    }

    /**
     * Checks the values from the form.
     *
     * @return string[] Error messages for the user, empty if everything is valid.
     */
    private function validate(Report $report, Project $project): array
    {
        $errors = [];

        if ($report->getTitle() === '') {
            $errors[] = 'Title is required.';
        } elseif (mb_strlen($report->getTitle()) > 200) {
            $errors[] = 'Title can have at most 200 characters.';
        }

        if (mb_strlen($report->getDescription()) > Report::DESCRIPTION_MAX) {
            $errors[] = 'Description can have at most ' . Report::DESCRIPTION_MAX . ' characters.';
        }

        if (mb_strlen($report->getSteps()) > Report::DESCRIPTION_MAX) {
            $errors[] = 'Steps can have at most ' . Report::DESCRIPTION_MAX . ' characters.';
        }

        if (!array_key_exists((string)$report->getType(), Report::TYPES)) {
            $errors[] = 'Choose a type.';
        }
        if (!array_key_exists((string)$report->getSeverity(), Report::SEVERITIES)) {
            $errors[] = 'Choose a severity.';
        }
        if (!array_key_exists((string)$report->getStatus(), Report::STATUSES)) {
            $errors[] = 'Choose a status.';
        }

        // The build must belong to this game. Otherwise a tester of one game could write reports to another one.
        if (Build::getOne($report->getBuildId())?->getProjectId() !== $project->getId()) {
            $errors[] = 'Choose a build.';
        }

        return $errors;
    }

    private function form(Project $project, Report $report, array $errors): Response
    {
        return $this->html([
            'project' => $project,
            'report' => $report,
            'builds' => $project->getBuilds(),
            'errors' => $errors,
        ], 'form');
    }

    /**
     * May the user edit, save or delete the report in the request? Private, so it cannot be called as an action.
     */
    private function canChangeReport(Request $request, string $action, Project $project): bool
    {
        $report = Report::getOne((int)$request->value('id'));
        if ($report === null) {
            return $this->user->canCreateReport($project); // saving a new report
        }

        return $action === 'delete'
            ? $this->user->canDeleteReport($report)
            : $this->user->canEditReport($report);
    }
}