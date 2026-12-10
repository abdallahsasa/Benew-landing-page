<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ClinicalCase;
use App\Models\MedicalServiceImage;
use App\Models\Service;
use App\Models\SiteContent;
use App\Support\HomepagePhoto;
use Illuminate\View\View;

class AdminViewController extends Controller
{
    public function login(): View
    {
        return view('admin.login');
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'services' => Service::with('caseImages')->orderBy('display_order')->get(),
            'caseResults' => ClinicalCase::orderBy('display_order')->orderBy('id')->get()->map->editorData(),
            'medicalServicePhotos' => MedicalServiceImage::all()->mapWithKeys(fn (MedicalServiceImage $image) => [
                $image->service_key => HomepagePhoto::present($image->photo),
            ]),
            'whoWeAre' => SiteContent::where('section_key', 'who_we_are')->first(),
        ]);
    }
}
