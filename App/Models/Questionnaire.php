<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\DB\Connection;

/**
 * Class Questionnaire
 * A set of questions the developer asks testers, stored in the `questionnaires` table.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Models
 */
class Questionnaire extends Model
{
    protected static ?array $fillable = ['title'];

    protected ?int $id = null;
    protected ?int $projectId = null;
    protected ?string $title = null;
    protected ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProjectId(): ?int
    {
        return $this->projectId;
    }

    public function setProjectId(int $projectId): void
    {
        $this->projectId = $projectId;
    }

    public function getProject(): ?Project
    {
        return $this->getOneRelated(Project::class);
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * @return Question[]
     */
    public function getQuestions(): array
    {
        return Question::getAll('`questionnaireId` = ?', [$this->id], '`position`');
    }

    /**
     * A questionnaire with answers cannot be changed or deleted, the answers would lose their questions.
     */
    public function isLocked(): bool
    {
        return Submission::getCount('`questionnaireId` = ?', [$this->id]) > 0;
    }

    /**
     * How many testers of the build have filled in this questionnaire.
     */
    public function countSubmissions(Build $build): int
    {
        return Submission::getCount('`questionnaireId` = ? AND `buildId` = ?', [$this->id, $build->getId()]);
    }

    /**
     * Averages of the scale questions for each build, the newest build first.
     *
     * @return array[] Rows with buildId, question, average and answers (how many testers answered).
     */
    public function getAverages(): array
    {
        return self::executeRawSQL(
            'SELECT s.`buildId`, q.`text` AS `question`, ROUND(AVG(a.`value`), 1) AS `average`, COUNT(*) AS `answers`
             FROM `answers` a
             JOIN `questions` q ON q.`id` = a.`questionId`
             JOIN `submissions` s ON s.`id` = a.`submissionId`
             WHERE q.`questionnaireId` = ? AND q.`type` = \'scale\'
             GROUP BY s.`buildId`, q.`id`, q.`text`, q.`position`
             ORDER BY q.`position`',
            [$this->id]
        );
    }

    /**
     * @return array[] Rows with buildId, question, answer and username.
     */
    public function getTextAnswers(): array
    {
        return self::executeRawSQL(
            'SELECT s.`buildId`, q.`text` AS `question`, a.`value` AS `answer`, u.`username`
             FROM `answers` a
             JOIN `questions` q ON q.`id` = a.`questionId`
             JOIN `submissions` s ON s.`id` = a.`submissionId`
             JOIN `users` u ON u.`id` = s.`userId`
             WHERE q.`questionnaireId` = ? AND q.`type` <> \'scale\'
             ORDER BY q.`position`, s.`createdAt`',
            [$this->id]
        );
    }

    /**
     * Builds that use this questionnaire now, and builds that used it before and have answers to it.
     *
     * @return Build[] Newest first.
     */
    public function getBuilds(): array
    {
        return Build::getAll(
            '`questionnaireId` = ? OR `id` IN (SELECT `buildId` FROM `submissions` WHERE `questionnaireId` = ?)',
            [$this->id, $this->id],
            '`releasedAt` desc, `id` desc'
        );
    }

    /**
     * Saves the questionnaire and replaces all its questions. Everything or nothing is saved.
     *
     * @param Question[] $questions
     */
    public function saveWithQuestions(array $questions): void
    {
        $db = Connection::getInstance();
        $db->beginTransaction();
        try {
            $this->save();
            self::executeRawSQL('DELETE FROM `questions` WHERE `questionnaireId` = ?', [$this->id]);
            foreach (array_values($questions) as $position => $question) {
                $question->setQuestionnaireId($this->id);
                $question->setPosition($position);
                $question->save();
            }
            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }
}