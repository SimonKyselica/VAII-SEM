<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Comment
 * One message in the discussion under a report, stored in the `comments` table.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Models
 */
class Comment extends Model
{
    public const TEXT_MAX = 2000;

    protected ?int $id = null;
    protected ?int $reportId = null;
    protected ?int $userId = null;
    protected ?string $text = null;
    protected ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setReportId(int $reportId): void
    {
        $this->reportId = $reportId;
    }

    public function getReport(): ?Report
    {
        return $this->getOneRelated(Report::class);
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function getAuthor(): ?User
    {
        return $this->getOneRelated(User::class);
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): void
    {
        $this->text = $text;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
}