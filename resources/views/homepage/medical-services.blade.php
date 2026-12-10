<section id="medicalServicesSection" aria-labelledby="medicalServicesTitle" class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 id="medicalServicesTitle" data-medical-ar="خدماتنا الطبية" data-medical-it="I nostri servizi medici" class="text-center text-3xl font-serif-display font-bold text-[#1E083B] mb-8">Our Medical Services</h2>

    <div class="space-y-6">
        @foreach ($medicalServices as $service)
            <article class="grid {{ $service['photo'] ? 'md:grid-cols-2' : '' }} overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm">
                @if ($service['photo'])
                    <div class="relative aspect-[4/3] md:aspect-auto md:min-h-64">
                        <img src="{{ $service['photo']['url'] }}" loading="lazy" alt="{{ $service['photo']['alt_en'] }}"
                            data-alt-en="{{ $service['photo']['alt_en'] }}" data-alt-ar="{{ $service['photo']['alt_ar'] }}"
                            data-alt-it="{{ $service['photo']['alt_en'] || $service['photo']['alt_ar'] ? $service['title_it'] : '' }}"
                            class="absolute inset-0 w-full h-full object-cover">
                    </div>
                @endif
                <div class="p-6 sm:p-8 space-y-4">
                    <h3 data-medical-ar="{{ $service['title_ar'] }}" data-medical-it="{{ $service['title_it'] }}" class="text-2xl font-serif-display font-bold text-[#1E083B]">{{ $service['title_en'] }}</h3>
                    @isset($service['body_en'])
                        <p data-medical-ar="{{ $service['body_ar'] }}" data-medical-it="{{ $service['body_it'] }}" class="text-gray-600 leading-relaxed">{{ $service['body_en'] }}</p>
                    @endisset
                    @foreach ($service['details'] ?? [] as $detail)
                        <div>
                            <h4 data-medical-ar="{{ $detail['title_ar'] }}" data-medical-it="{{ $detail['title_it'] }}" class="font-bold text-[#1E083B]">{{ $detail['title_en'] }}</h4>
                            <p data-medical-ar="{{ $detail['body_ar'] }}" data-medical-it="{{ $detail['body_it'] }}" class="mt-1 text-gray-600 leading-relaxed">{{ $detail['body_en'] }}</p>
                        </div>
                    @endforeach
                    @isset($service['items_en'])
                        <div>
                            <h4 data-medical-ar="{{ $service['list_title_ar'] }}" data-medical-it="{{ $service['list_title_it'] }}" class="font-bold text-[#1E083B]">{{ $service['list_title_en'] }}</h4>
                            <ul class="mt-2 list-disc ps-5 space-y-1 text-gray-600">
                                @foreach ($service['items_en'] as $index => $item)
                                    <li data-medical-ar="{{ $service['items_ar'][$index] }}" data-medical-it="{{ $service['items_it'][$index] }}">{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endisset
                    <a href="#heroFormCard" data-consultation-interest="{{ $service['interest'] }}"
                        class="inline-flex items-center gap-2 font-bold text-purple-800 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                        <span data-medical-ar="{{ $service['cta_ar'] }}" data-medical-it="{{ $service['cta_it'] }}">{{ $service['cta_en'] }}</span>
                        <span aria-hidden="true" class="rtl:rotate-180">&rarr;</span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>
