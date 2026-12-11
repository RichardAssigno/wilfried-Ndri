<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicMediaController extends Controller
{
    public function __invoke(string $path): StreamedResponse|BinaryFileResponse
    {
        $path = trim(str_replace('\\', '/', rawurldecode($path)), '/');

        abort_if(
            $path === '' || str_contains($path, '..') || str_contains($path, "\0"),
            404
        );

        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        $headers = [
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ];

        // BinaryFileResponse supports byte ranges, so uploaded videos can seek without downloading again.
        if (config('filesystems.disks.public.driver') === 'local'
            && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['mp4', 'webm'], true)) {
            return response()->file($disk->path($path), $headers);
        }

        return $disk->response($path, basename($path), $headers);
    }
}
