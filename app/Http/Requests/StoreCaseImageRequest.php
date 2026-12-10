<?php

namespace App\Http\Requests;

use App\Support\HomepagePhoto;
use Illuminate\Foundation\Http\FormRequest;

class StoreCaseImageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', ...HomepagePhoto::IMAGE_RULES],
            'caption' => ['nullable', 'string', 'max:255'],
        ];
    }
}
