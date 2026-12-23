<?php 

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Project
 * A game published for testing, stored in the `projects` table.
 *
 * It belongs to the developer who created it, has builds (1:N) and testers (M:N through ProjectTester).
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Models
 */
class Project extends Model
{
    /** Genres: code in DB => label in UI */
    public const GENRES = [
        'action' => 'Action',
        'adventure' => 'Adventure',
        'puzzle' => 'Puzzle',
        'rpg' => 'RPG',
        'simulation' => 'Simulation',
        'strategy' => 'Strategy',
        'other' => 'Other',
    ];

    protected static ?array $fillable = ['name', 'genre', 'description'];

    protected ?int $id = null;
    protected ?int $userId = null;
    protected ?string $name = null;
    protected ?string $genre = null;
    protected ?string $description = null;
    protected ?string $coverImage = '';
    protected ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function getGenreLabel(): string
    {
        return self::GENRES[$this->genre] ?? (string)$this->genre;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    /**
     * @return string|null Name of the file in public/uploads/, an empty string if the game has no cover.
     */
    public function getCoverImage(): ?string
    {
        return $this->coverImage;
    }

    public function setCoverImage(string $coverImage): void
    {
        $this->coverImage = $coverImage;
    }

    /**
     * Path of the cover for $link->asset(). A game without a cover gets the default picture.
     */
    public function getCoverPath(): string
    {
        return (string)$this->coverImage === '' ? 'images/no-cover.svg' : 'uploads/' . $this->coverImage;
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
     * The developer who owns the game.
     */
    public function getOwner(): ?User
    {
        return $this->getOneRelated(User::class);
    }

    /**
     * @return ProjectTester[] Who joined the testing. Loaded once for all projects of the same list.
     */
    public function getTesters(): array
    {
        return $this->getAllRelated(ProjectTester::class);
    }

    public function hasTester(?int $userId): bool
    {
        foreach ($this->getTesters() as $tester) {
            if ($tester->getUserId() === $userId) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return string[] Labels of the platforms the game has a build for, e.g. ['Windows', 'Linux'].
     */
    public function getPlatformLabels(): array
    {
        $labels = array_map(fn (Build $build) => $build->getPlatformLabel(), $this->getAllRelated(Build::class));
        return array_values(array_unique($labels));
    }

    /**
     * @return Questionnaire[]
     */
    public function getQuestionnaires(): array
    {
        return Questionnaire::getAll('`projectId`=?', [$this->id], '`title`');
    }

    /**
     * @return Build[] Builds of the game, newest first.
     */
    public function getBuilds(): array
    {
        return Build::getAll('`projectId` = ?', [$this->id], '`releasedAt` desc, `id` desc');
    }

    /**
     * @return Report[] Reports of all builds of the game, newest first.
     */
    public function getReports(): array
    {
        return Report::getAll(
            '`buildId` IN (SELECT `id` FROM `builds` WHERE `projectId` = ?)',
            [$this->id],
            '`createdAt` desc'
        );
    }

    /**
     * Deletes the game with everything that belongs to it.
     *
     * Reports go first: their foreign key protects builds from being deleted. Builds and testers are then removed by
     * the database itself (ON DELETE CASCADE).
     */
    public function delete(): void
    {
        foreach ($this->getReports() as $report) {
            $report->delete();
        }
        parent::delete();
    }
}