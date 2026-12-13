<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class WorkController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'local' => self::localVideos(),
            'social' => collect(config('portfolio.social_videos'))
                ->map(fn (string $url) => $this->parseSocial($url))
                ->filter()
                ->values(),
        ]);
    }

    /**
     * Video files in the configured folder, newest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function localVideos(): array
    {
        $dir = config('portfolio.videos_path');
        $extensions = config('portfolio.video_extensions');
        $meta = config('portfolio.video_meta');

        if (! is_dir($dir)) {
            return [];
        }

        return collect(scandir($dir))
            ->filter(fn ($f) => is_file($dir.DIRECTORY_SEPARATOR.$f)
                && in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $extensions, true)
                && empty($meta[$f]['hidden']))
            ->sortByDesc(fn ($f) => filemtime($dir.DIRECTORY_SEPARATOR.$f))
            ->map(fn ($f) => [
                'type' => 'local',
                'file' => $f,
                'title' => $meta[$f]['title'] ?? Str::headline(pathinfo($f, PATHINFO_FILENAME)),
                'tag' => $meta[$f]['tag'] ?? 'Edit',
                'src' => url('/media/'.rawurlencode($f)),
                'size_mb' => round(filesize($dir.DIRECTORY_SEPARATOR.$f) / 1048576),
            ])
            ->values()
            ->all();
    }

    private function parseSocial(string $url): ?array
    {
        if (preg_match('~tiktok\.com/@([^/]+)/video/(\d+)~', $url, $m)) {
            return [
                'type' => 'tiktok',
                'id' => $m[2],
                'author' => '@'.$m[1],
                'url' => "https://www.tiktok.com/@{$m[1]}/video/{$m[2]}",
                'embed' => "https://www.tiktok.com/player/v1/{$m[2]}?description=0&music_info=0&rel=0&closed_caption=0",
            ];
        }

        if (preg_match('~instagram\.com/(?:reel|p)/([A-Za-z0-9_-]+)~', $url, $m)) {
            return [
                'type' => 'instagram',
                'id' => $m[1],
                'url' => "https://www.instagram.com/reel/{$m[1]}/",
                'embed' => "https://www.instagram.com/reel/{$m[1]}/embed",
            ];
        }

        return null;
    }
}
