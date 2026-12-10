@if ($caseResults->isNotEmpty())
    <section id="servicesSection" aria-labelledby="caseResultsTitle" class="py-14 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 id="caseResultsTitle" data-i18n="case_title" class="text-center text-3xl font-serif-display font-bold text-[#1E083B] mb-8">Case Results</h2>

        <div id="caseComparison" class="case-comparison relative aspect-[4/3] sm:aspect-video rounded-2xl bg-[#1E083B] shadow-md">
            @foreach ($caseResults as $case)
                <div data-case-slide class="absolute inset-0" @if (!$loop->first) hidden @endif>
                    @foreach (['after', 'before'] as $side)
                        <img src="{{ $case[$side]['url'] }}" alt="{{ $case[$side]['alt_en'] }}"
                            data-alt-en="{{ $case[$side]['alt_en'] }}" data-alt-ar="{{ $case[$side]['alt_ar'] }}"
                            data-case-photo="{{ $side }}" draggable="false" class="absolute inset-0 w-full h-full rounded-2xl bg-[#1E083B] object-contain">
                    @endforeach
                </div>
            @endforeach

            <span data-i18n="case_before" class="absolute top-3 start-3 bg-[#1E083B] text-white rounded-lg px-3 py-1 text-sm font-bold pointer-events-none">Before</span>
            <span data-i18n="case_after" class="absolute top-3 end-3 bg-[#1E083B] text-white rounded-lg px-3 py-1 text-sm font-bold pointer-events-none">After</span>
            <div class="case-divider absolute inset-y-0 w-0.5 bg-white pointer-events-none" aria-hidden="true">
                <span class="case-handle absolute top-1/2 grid place-items-center rounded-full w-10 h-10 bg-white text-[#1E083B] shadow-md" dir="ltr">&#8596;</span>
            </div>
            <input id="caseSplit" type="range" min="0" max="100" value="50" aria-label="Before and after comparison"
                class="absolute inset-0 w-full h-full m-0 cursor-ew-resize opacity-0">
        </div>

        @if ($caseResults->count() > 1)
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-6 mt-6">
                <button id="casePrevious" type="button" data-i18n="case_previous" class="rounded-xl border border-purple-200 bg-white px-4 py-2 font-semibold text-[#2B0C54] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-700">Previous</button>
                <span id="caseCounter" role="status" aria-atomic="true" class="text-sm font-semibold text-gray-700"></span>
                <button id="caseNext" type="button" data-i18n="case_next" class="rounded-xl border border-purple-200 bg-white px-4 py-2 font-semibold text-[#2B0C54] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-700">Next</button>
            </div>
        @endif
    </section>
@endif
