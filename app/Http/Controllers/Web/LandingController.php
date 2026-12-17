<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ClinicalCase;
use App\Models\MedicalServiceImage;
use App\Models\Service;
use App\Models\SiteContent;
use App\Support\HomepagePhoto;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('display_order')->get();
        $caseResults = ClinicalCase::where('published', true)->orderBy('display_order')->orderBy('id')->get()
            ->map(fn (ClinicalCase $case) => [
                'category' => $case->category,
                'before' => HomepagePhoto::present($case->before),
                'after' => HomepagePhoto::present($case->after),
            ])
            ->filter(fn (array $case) => $case['before'] && $case['after'] && $case['before']['url'] !== $case['after']['url'])
            ->groupBy('category');

        $servicePhotos = MedicalServiceImage::all()->keyBy('service_key');
        $medicalServices = collect(config('medical-services'))->map(function (array $service, string $key) use ($services, $servicePhotos) {
            $matching = $services->firstWhere('slug', $service['interest_slug'] ?? $key)
                ?? $services->firstWhere('name_en', $service['title_en']);
            $service['interest'] = $matching?->name_en ?? $service['title_en'];
            $service['photo'] = HomepagePhoto::present($servicePhotos->get($key)?->photo);

            return array_replace_recursive($service, config('homepage-italian.services.'.$key, []));
        });
        $whoWeAre = SiteContent::where('section_key', 'who_we_are')->first();

        return view('landing', [
            'services' => $services,
            'caseResults' => $caseResults->get('dental', collect()),
            'plasticSurgeryResults' => $caseResults->get('plastic_surgery', collect()),
            'medicalServices' => $medicalServices,
            'whoWeAre' => $whoWeAre,
            'clinic' => config('clinic'),
        ]);
    }
}
