<?php

namespace App\Support;

class YouTube
{
    /** IDs de vídeo do YouTube têm exactamente 11 caracteres. */
    private const VIDEO_ID_PATTERN = '[A-Za-z0-9_-]{11}';

    private const PLAYLIST_ID_PATTERN = '[A-Za-z0-9_-]{10,}';

    private const HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'music.youtube.com',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com',
    ];

    public static function videoId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $url = trim($url);

        if (preg_match('~^https?://(?:www\.)?youtu\.be/('.self::VIDEO_ID_PATTERN.')(?:\?|/|$)~i', $url, $matches)) {
            return $matches[1];
        }

        $parts = parse_url($url);

        if ($parts === false || ! self::isYouTubeHost($parts['host'] ?? '')) {
            return null;
        }

        $path = rtrim($parts['path'] ?? '', '/');

        foreach (['/embed/', '/shorts/', '/live/', '/v/'] as $prefix) {
            if (preg_match('~^'.preg_quote($prefix, '~').'('.self::VIDEO_ID_PATTERN.')(?:/|$)~', $path, $matches)) {
                return $matches[1];
            }
        }

        if ($path === '/watch') {
            parse_str($parts['query'] ?? '', $query);
            $videoId = $query['v'] ?? null;

            if (is_string($videoId) && preg_match('~^'.self::VIDEO_ID_PATTERN.'$~', $videoId)) {
                return $videoId;
            }
        }

        return null;
    }

    public static function playlistId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $parts = parse_url(trim($url));

        if ($parts === false || ! self::isYouTubeHost($parts['host'] ?? '')) {
            return null;
        }

        parse_str($parts['query'] ?? '', $query);
        $playlistId = $query['list'] ?? null;

        if (is_string($playlistId) && preg_match('~^'.self::PLAYLIST_ID_PATTERN.'$~', $playlistId)) {
            return $playlistId;
        }

        return null;
    }

    public static function isSupportedUrl(?string $url): bool
    {
        return self::videoId($url) !== null || self::playlistId($url) !== null;
    }

    public static function isValidVideoId(mixed $videoId): bool
    {
        return is_string($videoId) && preg_match('~^'.self::VIDEO_ID_PATTERN.'$~', $videoId) === 1;
    }

    public static function watchUrl(string $videoId): string
    {
        return 'https://www.youtube.com/watch?v='.rawurlencode($videoId);
    }

    public static function embedUrl(string $videoId): string
    {
        return 'https://www.youtube-nocookie.com/embed/'.rawurlencode($videoId);
    }

    public static function thumbnailUrl(?string $videoId): ?string
    {
        return $videoId !== null ? 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg' : null;
    }

    /** Só aceita miniaturas do YouTube: evita renderizar URLs arbitrárias vindas da base de dados. */
    public static function thumbnailVideoId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $parts = parse_url($url);

        if ($parts === false || strtolower($parts['host'] ?? '') !== 'i.ytimg.com') {
            return null;
        }

        if (preg_match('~^/vi/('.self::VIDEO_ID_PATTERN.')/~', $parts['path'] ?? '', $matches)) {
            return $matches[1];
        }

        return null;
    }

    private static function isYouTubeHost(string $host): bool
    {
        return in_array(strtolower($host), self::HOSTS, true);
    }
}
