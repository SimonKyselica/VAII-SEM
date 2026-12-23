<?php 

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Build
 * A test version of a game, stored in the `builds` table.
 *
 * AI: partly generated with Claude (Anthropic): link to the game and the changelog limit.
 *
 * @package App\Models
 */
class Build extends Model
{
    public const PLATFORMS = ['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux'];

    /** Longest changelog in characters. The TEXT column holds 65 535 bytes and one character can take up to 4. */
    public const CHANGELOG_MAX = 5000;

    protected static ?array $fillable = ['version', 'platform', 'changelog', 'downloadUrl', 'releasedAt'];

    protected ?int $id = null;
    protected ?int $projectId = null;
    protected ?int $questionnaireId = null;
    protected ?string $version = null;
    protected ?string $platform = null;
    protected ?string $changelog = null;
    protected ?string $downloadUrl = null;
    protected ?string $releasedAt = null;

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

    /**
     * The game this build belongs to.
     */
    public function getProject(): ?Project
    {
        return $this->getOneRelated(Project::class);
    }

        public function getQuestionnaireId(): ?int
    {
        return $this->questionnaireId;
    }

    public function setQuestionnaireId(?int $questionnaireId): void
    {
        $this->questionnaireId = $questionnaireId;
    }

    /**
     * Questions for the testers of this build, null if it has none.
     */
    public function getQuestionnaire(): ?Questionnaire
    {
        return Questionnaire::getOne($this->questionnaireId);
    }

    /**
     * How many times testers have filled in a questionnaire for this build.
     */
    public function countSubmissions(): int
    {
        return Submission::getCount('`buildId` = ?', [$this->id]);
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(string $version): void
    {
        $this->version = $version;
    }

    public function getPlatform(): ?string
    {
        return $this->platform;
    }

    public function setPlatform(string $platform): void
    {
        $this->platform = $platform;
    }

    public function getChangelog(): ?string
    {
        return $this->changelog;
    }

    public function setChangelog(string $changelog): void
    {
        $this->changelog = $changelog;
    }

    public function getDownloadUrl(): ?string
    {
        return $this->downloadUrl;
    }

    public function setDownloadUrl(string $downloadUrl): void
    {
        $this->downloadUrl = $downloadUrl;
    }

    /**
     * @return string|null Date in the database format, e.g. "2026-11-06".
     */
    public function getReleasedAt(): ?string
    {
        return $this->releasedAt;
    }

    public function setReleasedAt(string $releasedAt): void
    {
        $this->releasedAt = $releasedAt;
    }

    /**
     * Label of the platform for the UI, e.g. "macOS" for "macos".
     */
    public function getPlatformLabel(): string
    {
        return self::PLATFORMS[$this->platform] ?? (string)$this->platform;
    }

    /**
     * Reports of this build (1:N). Works only on a build loaded from the DB (getOne/getAll).
     *
     * @return Report[]
     */
    public function getReports(): array
    {
        return $this->getAllRelated(Report::class);
    }
}

?>