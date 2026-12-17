<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ClinicalCase;
use App\Models\MedicalServiceImage;
use App\Support\HomepagePhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class HomepageMediaController extends Controller
{
    public function storeCase(Request $request): JsonResponse
    {
        return $this->saveCase($request, new ClinicalCase());
    }

    public function updateCase(Request $request, ClinicalCase $clinicalCase): JsonResponse
    {
        return $this->saveCase($request, $clinicalCase);
    }

    private function saveCase(Request $request, ClinicalCase $case): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'in:dental,plastic_surgery'],
            'display_order' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'published' => ['required', 'boolean'],
            ...HomepagePhoto::rules('before'),
            ...HomepagePhoto::rules('after'),
        ]);
        $uploads = [];
        $creating = !$case->exists;

        try {
            $saved = DB::transaction(function () use ($case, $data, &$uploads) {
                $record = $case->exists ? ClinicalCase::lockForUpdate()->findOrFail($case->id) : $case;
                $before = HomepagePhoto::update($record->before, $data['before'] ?? [], 'before', $uploads);
                $after = HomepagePhoto::update($record->after, $data['after'] ?? [], 'after', $uploads);
                $complete = HomepagePhoto::available($before) && HomepagePhoto::available($after);
                $distinct = ($before['path'] ?? null) !== ($after['path'] ?? null);
                $removed = ($data['before']['action'] ?? '') === 'remove' || ($data['after']['action'] ?? '') === 'remove';
                $published = (bool) $data['published'];

                if ($published && (!$complete || !$distinct)) {
                    if (!$record->published || !$removed) {
                        throw ValidationException::withMessages(['published' => 'Publishing requires two distinct photos.']);
                    }
                    $published = false;
                }

                $record->fill([
                    'title' => $data['title'],
                    'category' => $data['category'] ?? $record->category ?? 'dental',
                    'display_order' => $data['display_order'],
                    'published' => $published,
                    'before' => $before,
                    'after' => $after,
                ])->save();

                return $record;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($uploads);
            throw $exception;
        }

        return response()->json(['data' => $saved->editorData()], $creating ? 201 : 200);
    }

    public function destroyCase(ClinicalCase $clinicalCase): JsonResponse
    {
        $clinicalCase->delete();

        return response()->json(['message' => 'Case deleted.']);
    }

    public function updateService(Request $request, MedicalServiceImage $medicalServiceImage): JsonResponse
    {
        $data = $request->validate(HomepagePhoto::rules('photo'));
        $uploads = [];

        try {
            $photo = DB::transaction(function () use ($medicalServiceImage, $data, &$uploads) {
                $record = MedicalServiceImage::lockForUpdate()->findOrFail($medicalServiceImage->getKey());
                $record->photo = HomepagePhoto::update($record->photo, $data['photo'] ?? [], 'photo', $uploads);
                $record->save();

                return $record->photo;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($uploads);
            throw $exception;
        }

        return response()->json(['data' => HomepagePhoto::present($photo)]);
    }
}
