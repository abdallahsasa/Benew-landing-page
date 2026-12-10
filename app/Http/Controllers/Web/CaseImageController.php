<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CaseImageController extends Controller
{
    public function show(string $serviceSlug, string $filename): StreamedResponse
    {
        $disk = Storage::disk('public');
        $path = "cases/{$serviceSlug}/{$filename}";

        abort_unless($disk->fileExists($path), 404);

        return $disk->response($path, $filename, ['X-Content-Type-Options' => 'nosniff']);
    }
}
