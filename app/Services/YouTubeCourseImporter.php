<?php

namespace App\Services;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Support\YouTube;
use DateInterval;
use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class YouTubeCourseImporter
{
    private const API_BASE_URL = 'https://www.googleapis.com/youtube/v3';

    private const MAX_PAGES = 2;

    public function hasApiKey(): bool
    {
        return filled(config('services.youtube.key'));
    }

    /**
     * @param  array{url: string, title: string, description?: string|null, level?: string|null, is_published?: bool}  $data
     */
    public function import(array $data): Course
    {
        $videoId = YouTube::videoId($data['url']);
        $playlistId = YouTube::playlistId($data['url']);
        $metadata = $this->hasApiKey() ? $this->fetchMetadata($videoId, $playlistId) : [];

        if ($playlistId !== null && $videoId === null && $metadata === []) {
            throw ValidationException::withMessages([
                'url' => 'Para importar uma playlist é necessário configurar a chave YOUTUBE_API_KEY.',
            ]);
        }

        $videos = $metadata['videos'] ?? ($videoId !== null ? [[
            'id' => $videoId,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]] : []);

        if ($videos === []) {
            throw ValidationException::withMessages([
                'url' => 'Não foi possível encontrar vídeos nesse link do YouTube.',
            ]);
        }

        $title = $metadata['title'] ?? $data['title'];
        $description = $metadata['description'] ?? $data['description'] ?? '';
        $thumbnail = $metadata['thumbnail'] ?? YouTube::thumbnailUrl($videoId);
        $durationHours = $metadata['duration_hours'] ?? null;

        return DB::transaction(function () use ($title, $description, $data, $thumbnail, $durationHours, $videos): Course {
            $course = Course::create([
                'title' => Str::limit($title, 255),
                'slug' => $this->uniqueSlug($title),
                'description' => $description ?: 'Curso importado do YouTube.',
                'provider' => 'YouTube',
                'level' => ($data['level'] ?? null) ?: 'beginner',
                'duration_hours' => $durationHours ?? 0,
                'thumbnail_path' => $thumbnail,
                'is_published' => (bool) ($data['is_published'] ?? true),
            ]);

            foreach (array_values($videos) as $index => $video) {
                LearningMaterial::create([
                    'course_id' => $course->id,
                    'title' => Str::limit($video['title'], 255),
                    'type' => 'video',
                    'url' => YouTube::watchUrl($video['id']),
                    'description' => $video['description'] ? Str::limit($video['description'], 1000) : null,
                    'sort_order' => $index + 1,
                ]);
            }

            return $course;
        });
    }

    /**
     * @return array{title: string|null, description: string|null, thumbnail: string|null, duration_hours: int|null, videos: array<int, array{id: string, title: string, description: string|null}>}|array{}
     */
    private function fetchMetadata(?string $videoId, ?string $playlistId): array
    {
        if ($playlistId !== null) {
            $playlist = $this->get('playlists', ['part' => 'snippet', 'id' => $playlistId])['items'][0] ?? null;

            if (! is_array($playlist)) {
                throw $this->notFound();
            }

            $videos = $this->fetchPlaylistVideos($playlistId);
            $durations = $this->fetchDurations(array_column($videos, 'id'));
            $minutes = 0;

            foreach ($videos as $video) {
                $minutes += $durations[$video['id']] ?? 0;
            }

            return [
                'title' => data_get($playlist, 'snippet.title'),
                'description' => data_get($playlist, 'snippet.description'),
                'thumbnail' => data_get($playlist, 'snippet.thumbnails.high.url')
                    ?: data_get($playlist, 'snippet.thumbnails.medium.url'),
                'duration_hours' => $minutes > 0 ? max(1, (int) ceil($minutes / 60)) : null,
                'videos' => $videos,
            ];
        }

        if ($videoId === null) {
            return [];
        }

        $video = $this->get('videos', ['part' => 'snippet,contentDetails', 'id' => $videoId])['items'][0] ?? null;

        if (! is_array($video)) {
            throw $this->notFound();
        }

        $minutes = $this->durationInMinutes((string) data_get($video, 'contentDetails.duration', ''));

        return [
            'title' => data_get($video, 'snippet.title'),
            'description' => data_get($video, 'snippet.description'),
            'thumbnail' => data_get($video, 'snippet.thumbnails.high.url')
                ?: data_get($video, 'snippet.thumbnails.medium.url'),
            'duration_hours' => $minutes > 0 ? max(1, (int) ceil($minutes / 60)) : null,
            'videos' => [[
                'id' => $videoId,
                'title' => data_get($video, 'snippet.title', $videoId),
                'description' => data_get($video, 'snippet.description'),
            ]],
        ];
    }

    /**
     * @return array<int, array{id: string, title: string, description: string|null}>
     */
    private function fetchPlaylistVideos(string $playlistId): array
    {
        $videos = [];
        $pageToken = null;

        for ($page = 0; $page < self::MAX_PAGES; $page++) {
            $response = $this->get('playlistItems', array_filter([
                'part' => 'snippet',
                'playlistId' => $playlistId,
                'maxResults' => 50,
                'pageToken' => $pageToken,
            ]));

            foreach ($response['items'] ?? [] as $item) {
                $videoId = data_get($item, 'snippet.resourceId.videoId');
                $title = data_get($item, 'snippet.title');

                if (! YouTube::isValidVideoId($videoId) || in_array($title, ['Private video', 'Deleted video'], true)) {
                    continue;
                }

                $videos[] = [
                    'id' => $videoId,
                    'title' => $title,
                    'description' => data_get($item, 'snippet.description'),
                ];
            }

            $pageToken = $response['nextPageToken'] ?? null;

            if (! $pageToken) {
                break;
            }
        }

        if ($videos === []) {
            throw $this->notFound();
        }

        return $videos;
    }

    /**
     * @param  array<int, string>  $videoIds
     * @return array<string, int>
     */
    private function fetchDurations(array $videoIds): array
    {
        $durations = [];

        foreach (array_chunk(array_values(array_unique($videoIds)), 50) as $chunk) {
            $response = $this->get('videos', ['part' => 'contentDetails', 'id' => implode(',', $chunk)]);

            foreach ($response['items'] ?? [] as $item) {
                $id = data_get($item, 'id');

                if (is_string($id)) {
                    $durations[$id] = $this->durationInMinutes((string) data_get($item, 'contentDetails.duration', ''));
                }
            }
        }

        return $durations;
    }

    private function durationInMinutes(string $duration): int
    {
        if ($duration === '') {
            return 0;
        }

        try {
            $interval = new DateInterval($duration);
        } catch (Exception) {
            return 0;
        }

        return ($interval->days * 24 + $interval->h) * 60 + $interval->i + ($interval->s >= 30 ? 1 : 0);
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function get(string $path, array $query): array
    {
        try {
            $response = Http::baseUrl(self::API_BASE_URL)
                ->connectTimeout(3)
                ->timeout(8)
                ->retry(2, 250, fn (Throwable $exception): bool => $exception instanceof ConnectionException
                    || ($exception instanceof RequestException
                        && ($exception->response->serverError() || $exception->response->status() === 429)))
                ->get($path, [...$query, 'key' => config('services.youtube.key')])
                ->throw()
                ->json();
        } catch (ConnectionException|RequestException) {
            throw ValidationException::withMessages([
                'url' => 'Não foi possível consultar o YouTube. Tente novamente mais tarde.',
            ]);
        }

        if (! is_array($response)) {
            throw $this->notFound();
        }

        return $response;
    }

    private function notFound(): ValidationException
    {
        return ValidationException::withMessages([
            'url' => 'Vídeo ou playlist não encontrado. Confirme que o link é público.',
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'curso-youtube';
        $slug = $base;
        $suffix = 2;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
