<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCaseImageRequest;
use App\Http\Requests\UpdateCaseImageRequest;
use App\Http\Resources\CaseImageResource;
use App\Models\CaseImage;
use App\Models\ClinicalCase;
use App\Models\MedicalServiceImage;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CaseImageController extends Controller
{
    public function store(StoreCaseImageRequest $request, Service $service): JsonResponse
    {
        $created = [];
        $nextOrder = (int) $service->caseImages()->max('sort_order') + 1;

        foreach ($request->file('images') as $file) {
            $path = $file->store('cases/' . $service->slug, 'public');
            if (!$path) {
                return response()->json([
                    'message' => 'Failed to save uploaded image. Please check storage permissions.',
                ], 500);
            }
            $created[] = CaseImage::create([
                'service_id' => $service->id,
                'image_path' => $path,
                'caption' => $request->input('caption'),
                'sort_order' => $nextOrder++,
            ]);
        }

        return response()->json([
            'message' => 'Case image(s) uploaded successfully.',
            'data' => CaseImageResource::collection(collect($created)),
        ], 201);
    }

    public function update(UpdateCaseImageRequest $request, CaseImage $caseImage): CaseImageResource
    {
        $caseImage->update($request->validated());
        return new CaseImageResource($caseImage);
    }

    public function destroy(CaseImage $caseImage): JsonResponse
    {
        DB::transaction(function () use ($caseImage) {
            $image = CaseImage::lockForUpdate()->findOrFail($caseImage->id);
            $path = $image->image_path;
            $image->delete();

            $shared = CaseImage::where('image_path', $path)->exists()
                || ClinicalCase::where('before->path', $path)->orWhere('after->path', $path)->exists()
                || MedicalServiceImage::where('photo->path', $path)->exists();

            if (!$shared) {
                Storage::disk('public')->delete($path);
            }
        });

        return response()->json(['message' => 'Case image deleted.']);
    }
}
