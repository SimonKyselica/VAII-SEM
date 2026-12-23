<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Question
 * One question of a questionnaire, stored in the `questions` table.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Models
 */
class Question extends Model
{
    public const TYPES = [
        'short' => 'Short answer',
        'long' => 'Long answer',
        'scale' => 'Scale 1–5',
    ];
    public const TEXT_MAX = 255;

    protected ?int $id = null;
    protected ?int $questionnaireId = null;
    protected ?string $text = '';
    protected ?string $type = 'short';
    protected ?int $required = 0;
    protected ?int $position = 0;

    /**
     * Questions from the form: questions[0][text], questions[0][type], questions[0][required], questions[1][text]…
     *
     * The browser sends the rows in the order they have on the page, so this is also the order of the questions.
     *
     * @return Question[] Not saved yet. Rows without a text are skipped.
     */
    public static function fromForm(mixed $rows): array
    {
        $questions = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            $text = is_array($row) && is_string($row['text'] ?? null) ? trim($row['text']) : '';
            if ($text === '') {
                continue;
            }
            $question = new Question();
            $question->text = $text;
            $question->type = array_key_exists((string)($row['type'] ?? ''), self::TYPES) ? $row['type'] : 'short';
            $question->required = isset($row['required']) ? 1 : 0;
            $questions[] = $question;
        }
        return $questions;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setQuestionnaireId(int $questionnaireId): void
    {
        $this->questionnaireId = $questionnaireId;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function isRequired(): bool
    {
        return $this->required === 1;
    }

    public function setPosition(int $position): void
    {
        $this->position = $position;
    }
}