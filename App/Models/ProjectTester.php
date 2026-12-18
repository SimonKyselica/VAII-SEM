<?php

namespace App\Models;
use Framework\Core\Models;

/**
 * Class ProjectTester
 * One user testing one game: the M:N relation between users and projects, stored in `project_testers`.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Models
 */
class ProjectTester extends Model
{
    //Because of the convention
    protected static ?string $tableName = 'project_testers';

    protected ?int $id = null;
    protected ?int $projectId = null;
    protected ?int $userId = null;
    protected ?string $joinedAt = null;

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function setProjectId(int $projectId): void
    {
        $this->projectId = $projectId;
    }

    public function setJoinedAt(string $joinedAt): void
    {
        $this->joinedAt = $joinedAt;
    }
}