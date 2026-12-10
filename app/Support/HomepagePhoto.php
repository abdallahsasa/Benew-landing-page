<?php

namespace App\Support;

use App\Models\CaseImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class HomepagePhoto
{
    public const IMAGE_RULES = ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'];

    public static function rules(string $field): array
    {
        return [
            $field => ['sometimes', 'array:action,file,media_id,alt_en,alt_ar'],
            "$field.action" => ["required_with:$field", 'in:keep,upload,library,remove'],
            "$field.file" => ["required_if:$field.action,upload", "exclude_unless:$field.action,upload", ...self::IMAGE_RULES],
            "$field.media_id" => ["required_if:$field.action,library", "exclude_unless:$field.action,library", 'integer'],
            "$field.alt_en" => ['nullable', 'string', 'max:255'],
            "$field.alt_ar" => ['nullable', 'string', 'max:255'],
        ];
    }

    public static function update(?array $current, array $input, string $field, array &$uploads): ?array
    {
        if (!$input) {
            return $current;
        }

        $path = match ($input['action']) {
            'remove' => null,
            'keep' => $current['path'] ?? null,
            'library' => CaseImage::query()->lockForUpdate()->find($input['media_id'])?->image_path,
            'upload' => $input['file']->store('homepage-media', 'public'),
        };

        if ($input['action'] === 'upload' && $path) {
            $uploads[] = $path;
        }

        if (in_array($input['action'], ['upload', 'library'], true) && !self::available(['path' => $path])) {
            throw ValidationException::withMessages([$field => 'The selected image is unavailable.']);
        }

        return $path ? [
            'path' => $path,
            'alt_en' => $input['alt_en'] ?? '',
            'alt_ar' => $input['alt_ar'] ?? '',
        ] : null;
    }

    public static function available(?array $photo): bool
    {
        return !empty($photo['path']) && Storage::disk('public')->fileExists($photo['path']);
    }

    public static function present(?array $photo): ?array
    {
        if (!self::available($photo)) {
            return null;
        }

        return [
            'url' => asset('storage/' . ltrim($photo['path'], '/')),
            'alt_en' => $photo['alt_en'],
            'alt_ar' => $photo['alt_ar'],
        ];
    }
}
