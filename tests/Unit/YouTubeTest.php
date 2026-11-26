<?php

namespace Tests\Unit;

use App\Support\YouTube;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class YouTubeTest extends TestCase
{
    #[DataProvider('videoUrls')]
    public function test_extrai_o_id_de_urls_de_video(string $url, string $expected): void
    {
        $this->assertSame($expected, YouTube::videoId($url));
    }

    public static function videoUrls(): array
    {
        return [
            'watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'dQw4w9WgXcQ'],
            'watch com outros parametros' => ['https://www.youtube.com/watch?t=30&v=dQw4w9WgXcQ&list=PL1234567890', 'dQw4w9WgXcQ'],
            'youtu.be' => ['https://youtu.be/dQw4w9WgXcQ?t=10', 'dQw4w9WgXcQ'],
            'embed' => ['https://www.youtube.com/embed/dQw4w9WgXcQ', 'dQw4w9WgXcQ'],
            'shorts' => ['https://www.youtube.com/shorts/dQw4w9WgXcQ', 'dQw4w9WgXcQ'],
            'movel' => ['https://m.youtube.com/watch?v=dQw4w9WgXcQ', 'dQw4w9WgXcQ'],
        ];
    }

    #[DataProvider('unsupportedUrls')]
    public function test_rejeita_urls_que_nao_identificam_um_video(?string $url): void
    {
        $this->assertNull(YouTube::videoId($url));
        $this->assertFalse(YouTube::isSupportedUrl($url));
    }

    public static function unsupportedUrls(): array
    {
        return [
            'outro site' => ['https://example.com/watch?v=dQw4w9WgXcQ'],
            'id demasiado curto' => ['https://www.youtube.com/watch?v=abc'],
            'texto' => ['qualquer coisa'],
            'vazio' => [null],
        ];
    }

    #[DataProvider('playlistUrls')]
    public function test_extrai_o_id_de_playlists(string $url, string $expected): void
    {
        $this->assertSame($expected, YouTube::playlistId($url));
    }

    public static function playlistUrls(): array
    {
        return [
            'playlist' => ['https://www.youtube.com/playlist?list=PL1234567890', 'PL1234567890'],
            'watch com playlist' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&list=PL1234567890', 'PL1234567890'],
            'apenas playlist' => ['https://www.youtube.com/watch?list=PL1234567890', 'PL1234567890'],
        ];
    }

    public function test_rejeita_playlist_de_outro_site(): void
    {
        $this->assertNull(YouTube::playlistId('https://example.com/playlist?list=PL1234567890'));
    }

    public function test_usa_o_dominio_de_embed_com_privacidade(): void
    {
        $this->assertSame(
            'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
            YouTube::embedUrl('dQw4w9WgXcQ'),
        );
    }

    public function test_aceita_apenas_miniaturas_do_youtube(): void
    {
        $this->assertSame(
            'dQw4w9WgXcQ',
            YouTube::thumbnailVideoId('https://i.ytimg.com/vi/dQw4w9WgXcQ/maxresdefault.jpg'),
        );
        $this->assertNull(YouTube::thumbnailVideoId('https://example.com/vi/dQw4w9WgXcQ/hqdefault.jpg'));
    }
}
