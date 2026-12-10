<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CaseImageController extends Controller
{
    public function show(string $serviceSlug, string $filename): StreamedResponse
    {
        return $this->servePublicFile("cases/{$serviceSlug}/{$filename}", $filename);
    }

    public function showHomepageMedia(string $filename): StreamedResponse
    {
        return $this->servePublicFile("homepage-media/{$filename}", $filename);
    }

    private function servePublicFile(string $path, string $filename): StreamedResponse
    {
        $disk = Storage::disk('public');

        abort_unless($disk->fileExists($path), 404);

        return $disk->response($path, $filename, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
