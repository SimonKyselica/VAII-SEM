<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Class User
 * An account in the `users` table.
 *
 * It is also the identity of the logged-in user: DbAuthenticator stores it in the session and the framework gives it
 * to every controller ($this->user) and view ($user). The can...() methods are the permission rules of the whole
 * application, so the controllers (which enforce them) and the views (which only hide buttons) never disagree.
 *
 * AI: partly generated with Claude (Anthropic): the can...() permission rules for games.
 *
 * @package App\Models
 */
class User extends Model implements IIdentity
{
    public const ROLES = [
        'tester' =>'Tester',
        'developer' => 'Developer',
        'admin' => 'Administrator',
    ];

    public const SIGNUP_ROLES = ['tester', 'developer'];

    /**
     * Only these come from the sign-up form through setFromRequest(). The role is checked against SIGNUP_ROLES first,
     * the password is hashed first, so the controller sets both itself.
     */
    protected static ?array $fillable = ['username', 'email'];

    protected ?int $id = null;
    protected ?string $username = null;
    protected ?string $email = null;
    protected ?string $passwordHash = null;
    protected ?string $role = null;
    protected ?int $blocked = 0;
    protected ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Required by IIdentity: the name the framework shows for the logged-in user.
     */
    public function getName(): string
    {
        return (string)$this->username;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    /**
     * Stores only a hash of the password (bcrypt with a random salt), never the password itself.
     */
    public function setPassword(string $password): void
    {
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Checks a password typed at login against the stored hash.
     */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, (string)$this->passwordHash);
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    /**
     * Label of the role for the UI, e.g. "Administrator" for "admin".
     */
    public function getRoleLabel(): string
    {
        return self::ROLES[$this->role] ?? (string)$this->role;
    }

    /**
     * A blocked user cannot log in. Their games and reports stay.
     */
    public function isBlocked(): bool
    {
        return $this->blocked === 1;
    }

    public function setBlocked(bool $blocked): void
    {
        $this->blocked = (int)$blocked;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * Two letters for the avatar in the header, e.g. "TE" for "tester".
     */
    public function getInitials(): string
    {
        return mb_strtoupper(mb_substr((string)$this->username, 0, 2));
    }

    public function isTester(): bool
    {
        return $this->role === 'tester';
    }

    public function isDeveloper(): bool
    {
        return $this->role === 'developer';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // ---------- Permissions ----------

    /**
     * Testers of the game fill in the questionnaire of a build, everybody only once.
     * When the developer gives the build another questionnaire, they can fill in that one too.
     */
    public function canFillQuestionnaire(Build $build): bool
    {
        return $build->getQuestionnaireId() !== null
            && $build->getProject()->hasTester($this->id)
            && !Submission::exists($build->getId(), $build->getQuestionnaireId(), $this->id);
    }

    /**
     * Only developers publish games.
     */
    public function canCreateProject(): bool
    {
        return $this->isDeveloper();
    }

    /**
     * The owner edits the game, manages its builds and sorts its reports. Other developers do not.
     */
    public function canManageProject(Project $project): bool
    {
        return $this->isDeveloper() && $project->getUserId() === $this->id;
    }

    /**
     * The admin may delete any game (moderation).
     */
    public function canDeleteProject(Project $project): bool
    {
        return $this->isAdmin() || $this->canManageProject($project);
    }

    /**
     * Testers and developers may test every game except their own. The admin only moderates.
     */
    public function canJoinProject(Project $project): bool
    {
        return !$this->isAdmin() && $project->getUserId() !== $this->id;
    }

    /**
     * Reports are written by those who joined the testing, and by the owner.
     */
    public function canCreateReport(Project $project): bool
    {
        return $this->canManageProject($project) || $project->hasTester($this->id);
    }

    public function canViewReports(Project $project): bool
    {
        return $this->isAdmin() || $this->canCreateReport($project);
    }

    /**
     * The owner of the game edits every report. A tester edits only their own, and only while it is New.
     */
    public function canEditReport(Report $report): bool
    {
        $project = $report->getProject();
        if ($this->canManageProject($project)) {
            return true;
        }
        return $project->hasTester($this->id) && $report->getUserId() === $this->id && $report->getStatus() === 'new';
    }

    /**
     * Whoever may edit a report may also delete it. The admin may delete any report (moderation).
     */
    public function canDeleteReport(Report $report): bool
    {
        return $this->isAdmin() || $this->canEditReport($report);
    }

     /**
     * Everybody deletes their own comments. The admin may delete any comment (moderation).
     */
    public function canDeleteComment(Comment $comment): bool
    {
        return $this->isAdmin() || $comment->getUserId() === $this->id;
    }
}
