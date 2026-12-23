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
        return Answer::getCount(
            '`questionId` IN (SELECT `id` FROM `questions` WHERE `questionnaireId` = ?)',
            [$this->id]
        ) > 0;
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