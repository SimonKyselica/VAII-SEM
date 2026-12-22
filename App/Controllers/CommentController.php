<?php

namespace App\Controllers;

use App\Models\Comment;
use App\Models\Report;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CommentController
 * Adds and deletes comments. They are displayed by ReportController::show().
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Controllers
 */
class CommentController extends BaseController
{
    /**
     * Comments are written by the owner of the game and its testers.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        return match ($action) {
            'save' => $this->user->canCreateReport($this->getReportOr404($request)->getProject()),
            'delete' => $this->user->canDeleteComment($this->getCommentOr404($request)),
            default => false,
        };
    }

    /**
     * Required by BaseController. Comments have no page of their own, authorize() never lets anybody in.
     */
    public function index(Request $request): Response
    {
        throw new HttpException(404);
    }

    public function save(Request $request): Response
    {
        $this->requirePost($request);

        $text = trim((string)$request->post('text'));
        if ($text === '' || mb_strlen($text) > Comment::TEXT_MAX) {
            throw new HttpException(400, 'A comment must have 1–' . Comment::TEXT_MAX . ' characters.');
        }

        $report = $this->getReportOr404($request);
        $comment = new Comment();
        $comment->setReportId($report->getId());
        $comment->setUserId($this->user->getId());
        $comment->setText($text);
        $comment->setCreatedAt(date('Y-m-d H:i:s'));
        $comment->save();

        if ($request->isAjax()) {
            // Relations (the author) work only on an object loaded from the database
            return $this->html(['comment' => Comment::getOne($comment->getId())], 'item');
        }

        return $this->redirect($this->url('report.show', ['id' => $report->getId()]));
    }

    public function delete(Request $request): Response
    {
        $this->requirePost($request);

        $comment = $this->getCommentOr404($request);
        $reportId = $comment->getReport()->getId();
        $comment->delete();

        if($request->wantsJson()) {
            return $this->json(['deleted' =>true]);
        }

        return $this->redirect($this->url('report.show', ['id' => $reportId]));
    }

    private function getReportOr404(Request $request): Report
    {
        return Report::getOne((int)$request->post('report')) ?? throw new HttpException(404);
    }

    private function getCommentOr404(Request $request): Comment
    {
        return Comment::getOne((int)$request->post('id')) ?? throw new HttpException(404);
    }

    private function requirePost(Request $request): void
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
    }
}