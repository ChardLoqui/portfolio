<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams a video from the videos folder with HTTP Range support.
 *
 * Each response is capped at a few MB so the browser fetches the video in
 * pieces. That keeps `php artisan serve` (one request at a time on Windows)
 * free to answer other requests while a video plays.
 */
class MediaController extends Controller
{
    private const CHUNK = 4 * 1024 * 1024;

    public function show(Request $request, string $file)
    {
        $file = basename($file);
        $allowed = array_column(WorkController::localVideos(), 'file');
        abort_unless(in_array($file, $allowed, true), 404);

        $path = config('portfolio.videos_path').DIRECTORY_SEPARATOR.$file;
        $size = filesize($path);
        $mime = match (strtolower(pathinfo($file, PATHINFO_EXTENSION))) {
            'webm' => 'video/webm',
            'mov' => 'video/quicktime',
            default => 'video/mp4',
        };

        $start = 0;
        $end = min(self::CHUNK, $size) - 1;

        if (preg_match('/bytes=(\d*)-(\d*)/', (string) $request->header('Range'), $m)) {
            if ($m[1] === '' && $m[2] !== '') {          // suffix range: last N bytes
                $start = max(0, $size - (int) $m[2]);
                $end = $size - 1;
            } else {
                $start = (int) $m[1];
                $end = $m[2] === '' ? $size - 1 : min((int) $m[2], $size - 1);
            }
            if ($start >= $size || $start > $end) {
                return response('', 416, ['Content-Range' => "bytes */$size"]);
            }
            $end = min($end, $start + self::CHUNK - 1);
        }

        $length = $end - $start + 1;

        return new StreamedResponse(function () use ($path, $start, $length) {
            $fh = fopen($path, 'rb');
            fseek($fh, $start);
            $left = $length;
            while ($left > 0 && ! feof($fh)) {
                $buf = fread($fh, min(262144, $left));
                $left -= strlen($buf);
                echo $buf;
                flush();
            }
            fclose($fh);
        }, 206, [
            'Content-Type' => $mime,
            'Content-Length' => $length,
            'Content-Range' => "bytes $start-$end/$size",
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
