<?php

namespace App\Controllers;

use App\Models\Build;
use App\Models\Project;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * The home page: a public catalog of games with search and filters.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * The catalog is public, also for visitors who are not logged in.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index', 'search' => true,
            default => false,
        };
    }

    /**
     * Displays the whole page. It understands the same filters as search(), so a reload or a shared link keeps them.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'projects' => $this->findProjects($request),
            'filters' => $request->get(),
        ]);
    }

    /**
     * Returns only the cards (HTML without the layout). Called by projects.js while the user types.
     */
    public function search(Request $request): Response
    {
        return $this->html(['projects' => $this->findProjects($request)]);
    }

    /**
     * Finds games by the filters in the URL. Unknown genres and platforms are ignored.
     *
     * @return Project[]
     */
    private function findProjects(Request $request): array
    {
        $where = [];
        $params = [];

        $name = trim((string)$request->get('q'));
        if ($name !== '') {
            // % and _ are wildcards in LIKE, so they are escaped to mean just themselves
            $where[] = '`name` LIKE ?';
            $params[] = '%' . addcslashes($name, '%_\\') . '%';
        }

        $genre = (string)$request->get('genre');
        if (array_key_exists($genre, Project::GENRES)) {
            $where[] = '`genre` = ?';
            $params[] = $genre;
        }

        $platform = (string)$request->get('platform');
        if (array_key_exists($platform, Build::PLATFORMS)) {
            $where[] = '`id` IN (SELECT `projectId` FROM `builds` WHERE `platform` = ?)';
            $params[] = $platform;
        }

        return Project::getAll(
            count($where) > 0 ? implode(' AND ', $where) : null,
            $params,
            '`createdAt` desc, `id` desc'
        );
    }
}