<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SteamImportService
{
    private const API_URL = 'https://store.steampowered.com/api/appdetails';

    public function importBatch(int $startAppId, int $steps = 1, bool $onlyGames = true): array
    {
        set_time_limit(120);

        $report = [
            'imported' => [],
            'skipped' => [],
            'failed' => [],
        ];

        for ($i = 0; $i < $steps; $i++) {
            $appId = $startAppId + $i;

            if ($i > 0) {
                usleep(350_000);
            }

            $result = $this->importSingle($appId, $onlyGames);

            $report[$result['status']][] = [
                'app_id' => $appId,
                'title' => $result['title'] ?? null,
                'reason' => $result['reason'] ?? null,
            ];
        }

        return $report;
    }

    public function importSingle(int $appId, bool $onlyGames = true): array
    {
        if (Game::where('steam_app_id', $appId)->exists()) {
            return ['status' => 'skipped', 'reason' => 'Already exists in catalog'];
        }

        $response = Http::timeout(10)->get(self::API_URL, [
            'appids' => $appId,
            'l' => 'english',
        ]);

        if (!$response->successful()) {
            return ['status' => 'failed', 'reason' => 'Steam API HTTP error: ' . $response->status()];
        }

        $payload = $response->json((string) $appId);

        if (empty($payload['success']) || empty($payload['data'])) {
            return ['status' => 'skipped', 'reason' => 'App ID not found in Steam'];
        }

        $data = $payload['data'];

        if ($onlyGames && ($data['type'] ?? null) !== 'game') {
            return [
                'status' => 'skipped',
                'title' => $data['name'] ?? null,
                'reason' => 'Not a base game (type: ' . ($data['type'] ?? 'unknown') . ')',
            ];
        }

        $title = trim($data['name'] ?? '');
        if ($title === '') {
            return ['status' => 'failed', 'reason' => 'Empty game title'];
        }

        $description = html_entity_decode(
            strip_tags($data['short_description'] ?? $data['detailed_description'] ?? ''),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $coverPath = $this->downloadCover($data['header_image'] ?? null, $appId);

        $game = DB::transaction(function () use ($appId, $title, $description, $coverPath) {
            $nextId = ((int) Game::lockForUpdate()->max('game_id')) + 1;

            return Game::create([
                'game_id' => $nextId, // Уберите, если в БД стоит AUTO_INCREMENT
                'steam_app_id' => $appId,
                'title' => $title,
                'description' => $description,
                'img_src' => $coverPath,
                'average_rating' => 0,
                'ratings_count' => 0,
            ]);
        });

        return [
            'status' => 'imported',
            'title' => $game->title,
        ];
    }

    private function downloadCover(?string $imageUrl, int $appId): ?string
    {
        if (!$imageUrl) {
            return null;
        }

        try {
            $imgResponse = Http::timeout(10)->get($imageUrl);
            if (!$imgResponse->successful()) {
                return null;
            }

            $relativePath = "games/covers/steam_{$appId}.jpg";
            Storage::disk('public')->put($relativePath, $imgResponse->body());

            return 'storage/' . $relativePath;
        } catch (\Throwable) {
            return null;
        }
    }
}