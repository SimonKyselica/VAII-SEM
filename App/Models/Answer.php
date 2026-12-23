<?php

namespace App\Models;
use Framework\Core\Model;

/**
 * Class Answer
 * The answer to one question in one submission, stored in the `answers` table.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Models
 */
class Answer extends Model
{
    protected ?int $id = null;
    protected ?int $submissionId = null;
    protected ?int $questionId = null;
    protected ?string $value = null;

     public static function create(int $submissionId, int $questionId, string $value): void
    {
        $answer = new Answer();
        $answer->submissionId = $submissionId;
        $answer->questionId = $questionId;
        $answer->value = $value;
        $answer->save();
    }
}