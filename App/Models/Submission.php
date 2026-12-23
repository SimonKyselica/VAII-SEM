<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\DB\Connection;

/**
 * Class Submission
 * One tester filled in the questionnaire of one build, stored in the `submissions` table.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Models
 */
class Submission extends Model
{
    protected ?int $id = null;
    protected ?int $buildId = null;
    protected ?int $userId = null;
    protected ?string $createdAt = null;

    /**
     * Has the user already filled in the questionnaire of this build?
     */
    public static function exists(int $buildId, int $userId): bool
    {
        return self::getCount('`buildId` = ? AND `userId` = ?', [$buildId, $userId]) > 0;
    }

    /**
     * Saves the submission with all answers. Everything or nothing is saved.
     *
     * @param array<int, string> $values Id of the question => answer
     */
    public static function create(int $buildId, int $userId, array $values): void
    {
        $db = Connection::getInstance();
        $db->beginTransaction();
        try {
            $submission = new Submission();
            $submission->buildId = $buildId;
            $submission->userId = $userId;
            $submission->createdAt = date('Y-m-d H:i:s');
            $submission->save();

            foreach ($values as $questionId => $value) {
                if ($value !== '') { // an optional question without an answer
                    Answer::create($submission->id, $questionId, $value);
                }
            }
            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }
}