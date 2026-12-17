<!DOCTYPE html>
<html lang="en" dir="ltr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteUrl = url()->current();
        $ogTitle = 'Benew® Clinic | Transform Your Smile — عيادة بينيو للأسنان والتجميل';
        $ogDescription = 'Hollywood Smile, Emax Veneer Lenses, Dental Implants, Laser Whitening, Orthodontics & Plastic Surgery. Book your free consultation today! | ابتسامة هوليوود وزراعة وتجميل الأسنان — احجز استشارتك المجانية الآن.';
        $ogImage = asset('images/og-cover.jpg');
        $ogSecureImage = preg_replace('/^http:/i', 'https:', $ogImage);
    @endphp
    <title>Benew® | Be New To Be Fine — Dental &amp; Plastic Surgery Clinic</title>
    <meta name="description" content="{{ $ogDescription }}">
    <meta name="keywords" content="Benew Clinic, Dental Clinic, Hollywood Smile, Emax Veneers, Dental Implants, Laser Teeth Whitening, Orthodontics, Zirconium Crowns, Plastic Surgery, عيادة بينيو, ابتسامة هوليوود, زراعة الأسنان, عدسات إيماكس, تبييض الأسنان بالليزر, تقويم الأسنان">
    <meta name="author" content="Benew® Clinic">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#1E083B">
    <link rel="canonical" href="{{ $siteUrl }}">

    <!-- Favicons & Apple Touch Icon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <!-- Open Graph / WhatsApp / Facebook / Instagram / LinkedIn / Telegram -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Benew® Clinic">
    <meta property="og:url" content="{{ $siteUrl }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:image" content="{{ app()->environment('production') ? $ogSecureImage : $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogSecureImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Benew® — Be New To Be Fine | Dental Treatments & Plastic Surgery Clinic">
    <meta property="og:locale" content="en_US">
    <meta property="og:locale:alternate" content="ar_AR">
    <meta property="og:locale:alternate" content="it_IT">

    <!-- X (Twitter) Large Image Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $siteUrl }}">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription }}">
    <meta name="twitter:image" content="{{ app()->environment('production') ? $ogSecureImage : $ogImage }}">
    <meta name="twitter:image:alt" content="Benew® — Be New To Be Fine | Dental Treatments & Plastic Surgery Clinic">

    <!-- Structured Data (Schema.org Medical/Dental Clinic) -->
    @php
        $schemaData = [
            '@context' => 'https://schema.org',
            '@type' => 'Dentist',
            'name' => 'Benew® Clinic',
            'alternateName' => 'عيادة Benew® للأسنان والتجميل',
            'description' => $ogDescription,
            'url' => url('/'),
            'logo' => asset('images/benew-logo-white.png'),
            'image' => app()->environment('production') ? $ogSecureImage : $ogImage,
            'telephone' => $clinic['phone'] ?? '',
            'email' => $clinic['email'],
            'sameAs' => array_values(array_filter($clinic['social'] ?? [])),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', 'Cairo', sans-serif;
        }

        [dir="rtl"] body {
            font-family: 'Cairo', 'Inter', sans-serif;
        }

        .font-serif-display {
            font-family: 'Playfair Display', 'Cairo', Georgia, serif;
        }

        .bg-benew-gradient {
            background: linear-gradient(135deg, #1E083B 0%, #330F63 100%);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .case-comparison { --case-split: 50%; }
        .case-comparison [data-case-photo="before"] { clip-path: inset(0 calc(100% - var(--case-split)) 0 0); }
        [dir="rtl"] .case-comparison [data-case-photo="before"] { clip-path: inset(0 0 0 calc(100% - var(--case-split))); }
        .case-divider { inset-inline-start: var(--case-split); transform: translateX(-50%); }
        [dir="rtl"] .case-divider { transform: translateX(50%); }
        .case-handle { left: 50%; transform: translate(-50%, -50%); }
        .case-comparison:focus-within .case-handle { outline: 3px solid #6d28d9; outline-offset: 3px; }
        .case-comparison input { touch-action: none; }
    </style>
    @if(!empty($clinic['meta_pixel_id']))
        <script>
            !function (f, b, e, v, n, t, s) {
                if (f.fbq) return; n = f.fbq = function () {
                    n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                }; if (!f._fbq) f._fbq = n;
                n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; t = b.createElement(e); t.async = !0;
                t.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s)
            }(window,
                document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $clinic['meta_pixel_id'] }}');
            fbq('track', 'PageView');
        </script>
    @endif
</head>

<body class="bg-[#F6F3FA] text-gray-800 antialiased pb-16 md:pb-0">

    <!-- Navbar (No Admin Dashboard button) -->
    <header
        class="bg-[#1A0633]/95 backdrop-blur-md text-white sticky top-0 z-40 border-b border-white/10 shadow-[0_8px_30px_rgba(14,3,28,0.35)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[4.5rem] sm:h-20 flex items-center justify-between gap-4">
            <a id="homepageBrandLink" href="#heroSection" aria-label="Benew Clinic Home"
                class="group flex items-center shrink-0 py-1 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300/70">
                <img src="{{ asset('images/benew-logo-white.png') }}" alt="Benew® — Be New To Be Fine" width="712"
                    height="248" fetchpriority="high" decoding="async"
                    class="h-10 sm:h-12 w-auto object-contain translate-y-[2px] select-none transition-all duration-200 group-hover:opacity-90 group-hover:scale-[1.02]">
            </a>
            <nav class="hidden md:flex items-center gap-3 lg:gap-8 text-sm font-medium text-purple-100/90">
                <a href="{{ $caseResults->isNotEmpty() ? '#servicesSection' : '#medicalServicesSection' }}" data-i18n="nav_services"
                    class="relative py-1.5 hover:text-amber-300 transition-colors after:content-[''] after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:rounded-full after:bg-amber-300 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200">Dental
                    Services</a>
                <a href="#plasticSurgerySection" data-i18n="plastic_surgery_title" class="py-1.5 hover:text-amber-300 transition-colors">Plastic Surgery</a>
                <a href="#whoWeAreSection" data-i18n="nav_who"
                    class="relative py-1.5 hover:text-amber-300 transition-colors after:content-[''] after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:rounded-full after:bg-amber-300 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200">Who
                    We Are</a>
                <a href="#footerSection" data-i18n="nav_contact"
                    class="relative py-1.5 hover:text-amber-300 transition-colors after:content-[''] after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:rounded-full after:bg-amber-300 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200">Contact</a>
                <a href="{{ $clinic['website'] }}" target="_blank" rel="noopener noreferrer" data-i18n="nav_live"
                    class="rounded-full border border-white/25 px-3 py-1.5 font-semibold whitespace-nowrap hover:text-amber-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300">Live Website ↗</a>
            </nav>
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <div id="languageSwitcher" role="group" aria-label="Language" class="inline-flex rounded-full border border-white/20 p-0.5">
                    @foreach (['ar' => 'العربية', 'en' => 'English', 'it' => 'Italiano'] as $lang => $language)
                        <button type="button" lang="{{ $lang }}" data-language="{{ $lang }}" aria-label="{{ $language }}"
                            aria-pressed="{{ $lang === 'en' ? 'true' : 'false' }}"
                            class="rounded-full px-1.5 sm:px-2 py-1.5 text-xs font-bold hover:bg-white/15 aria-pressed:bg-white aria-pressed:text-[#1E083B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-300">{{ strtoupper($lang) }}</button>
                    @endforeach
                </div>
                <a href="#heroFormCard" data-i18n="nav_book"
                    class="bg-gradient-to-r from-amber-300 via-amber-400 to-amber-300 text-[#1E083B] text-xs sm:text-sm font-bold px-4 sm:px-5 py-2.5 rounded-full shadow-[0_4px_14px_rgba(251,191,36,0.3)] hover:shadow-[0_6px_20px_rgba(251,191,36,0.45)] hover:-translate-y-0.5 transition-all duration-200 whitespace-nowrap">
                    Book Consultation
                </a>
            </div>
        </div>
        <nav class="md:hidden flex justify-center border-t border-white/10 py-2 text-sm text-purple-100">
            <a href="#plasticSurgerySection" data-i18n="plastic_surgery_title" class="hover:text-amber-300">Plastic Surgery</a>
        </nav>
    </header>

    <!-- Hero Section: Side by Side -->
    <section id="heroSection" class="bg-benew-gradient text-white py-10 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span data-i18n="hero_badge"
                    class="inline-block bg-white/10 border border-white/20 text-amber-300 text-xs font-semibold px-3 py-1 rounded-full tracking-wide uppercase">
                    Precision Dental &amp; Aesthetic Care
                </span>
                <h1 data-i18n="hero_title"
                    class="text-3xl sm:text-4xl lg:text-5xl font-serif-display font-bold leading-tight">
                    Transform Your Smile with <span class="text-amber-300">Benew®</span>
                </h1>
                <p data-i18n="hero_desc" class="text-purple-100 text-base sm:text-lg leading-relaxed">
                    From Emax Veneer Lenses and Dental Implants to Laser Whitening and Orthodontics, our specialists
                    deliver pain-free, natural-looking dental treatments tailored to your facial harmony.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 text-sm">
                    <div class="bg-white/10 rounded-xl p-3 border border-white/10 flex items-center gap-3">
                        <img src="{{ asset('images/dental-services.jpg') }}" alt="14 Dental Services"
                            class="w-10 h-10 rounded-lg object-cover shrink-0">
                        <div class="min-w-0">
                            <p data-i18n="stat_1_title" class="font-bold text-amber-300 truncate">14 Dental Services</p>
                            <p data-i18n="stat_1_sub" class="text-purple-200 text-xs truncate">Complete smile care</p>
                        </div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3 border border-white/10 flex items-center gap-3">
                        <img src="{{ asset('images/specialist-doctors.jpg') }}" alt="Specialist Doctors"
                            class="w-10 h-10 rounded-lg object-cover shrink-0">
                        <div class="min-w-0">
                            <p data-i18n="stat_2_title" class="font-bold text-amber-300 truncate">Specialist Doctors</p>
                            <p data-i18n="stat_2_sub" class="text-purple-200 text-xs truncate">Certified materials</p>
                        </div>
                    </div>

                </div>
            </div>

            <div id="heroFormCard"
                class="lg:col-span-6 bg-white text-gray-800 rounded-2xl shadow-2xl p-6 sm:p-8 transition-shadow duration-300">
                <h2 data-i18n="form_title" class="text-2xl font-bold text-[#1E083B] mb-1">Contact Us &amp; Free
                    Assessment</h2>
                <p data-i18n="form_subtitle" class="text-sm text-gray-500 mb-5">Leave your details and our dental
                    coordinator will contact you shortly.</p>

                <div id="leadSuccessAlert"
                    class="hidden bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 mb-4 text-sm">
                </div>
                <div id="leadErrorAlert"
                    class="hidden bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 mb-4 text-sm"></div>

                <form id="leadForm" class="space-y-4">
                    <div>
                        <label for="leadName" data-i18n="label_name"
                            class="block text-xs font-semibold text-gray-600 mb-1">Full Name *</label>
                        <input id="leadName" type="text" required
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-purple-700 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="leadPhone" data-i18n="label_phone"
                                class="block text-xs font-semibold text-gray-600 mb-1">Phone / WhatsApp *</label>
                            <input id="leadPhone" type="tel" required
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-purple-700 focus:outline-none">
                        </div>
                        <div>
                            <label for="leadEmail" data-i18n="label_email"
                                class="block text-xs font-semibold text-gray-600 mb-1">Email (Optional)</label>
                            <input id="leadEmail" type="email"
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-purple-700 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="leadService" data-i18n="label_service"
                            class="block text-xs font-semibold text-gray-600 mb-1">Treatment of Interest *</label>
                        <select id="leadService" required
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-purple-700 focus:outline-none"></select>
                    </div>
                    <div>
                        <label for="leadMessage" data-i18n="label_notes"
                            class="block text-xs font-semibold text-gray-600 mb-1">Notes / Questions</label>
                        <textarea id="leadMessage" rows="2"
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-purple-700 focus:outline-none"></textarea>
                    </div>
                    <button id="btnSubmitLead" type="submit" data-i18n="btn_submit"
                        class="w-full bg-benew-gradient text-white font-semibold py-3 rounded-xl hover:opacity-95 transition shadow-md">
                        Request Free Consultation
                    </button>
                </form>
            </div>
        </div>

        <!-- Hero Service Visual Showcase (Dummy Explanatory Cards for Every Service) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pt-8 border-t border-white/10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-5">
                <div>
                    <span data-i18n="hero_guide_badge"
                        class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-amber-300">
                        ✦ Interactive Visual Treatment Guide
                    </span>
                    <h2 data-i18n="hero_guide_title"
                        class="text-xl sm:text-2xl font-serif-display font-bold text-white mt-1">
                        Explore Every Service &amp; How It Works
                    </h2>
                    <p data-i18n="hero_guide_sub" class="text-xs sm:text-sm text-purple-200/90 mt-0.5">
                        Swipe through our illustrated treatment cards — tap any card to pre-select it in the
                        consultation form above.
                    </p>
                </div>
                <div class="flex items-center justify-between md:justify-end gap-3">
                    <div id="heroFilterPills" class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-1"></div>
                    <div class="hidden sm:flex items-center gap-2 shrink-0">
                        <button id="btnHeroPrev" type="button" aria-label="Previous services"
                            class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 flex items-center justify-center text-white transition">
                            <span id="iconHeroPrev" aria-hidden="true">&#8592;</span>
                        </button>
                        <button id="btnHeroNext" type="button" aria-label="Next services"
                            class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 flex items-center justify-center text-white transition">
                            <span id="iconHeroNext" aria-hidden="true">&#8594;</span>
                        </button>
                    </div>
                </div>
            </div>

            <div id="heroServicesTrack"
                class="flex gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth pb-2"></div>
        </div>
    </section>

    @include('homepage.case-results', [
        'cases' => $caseResults, 'sectionId' => 'servicesSection',
        'titleKey' => 'case_title', 'title' => 'Case Results', 'showEmpty' => false,
    ])
    @include('homepage.case-results', [
        'cases' => $plasticSurgeryResults, 'sectionId' => 'plasticSurgerySection',
        'titleKey' => 'plastic_surgery_title', 'title' => 'Plastic Surgery', 'showEmpty' => true,
    ])

    <!-- Who We Are (Dynamic DB Section) -->
    <section id="whoWeAreSection" class="py-14 bg-white border-y border-purple-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span data-i18n="about_badge" class="text-xs font-bold uppercase tracking-widest text-purple-700">About
                Benew®</span>
            <h2 id="whoWeAreTitle" class="text-3xl font-serif-display font-bold text-[#1E083B] mt-2">{{ $whoWeAre?->title_en ?? config('about-benew.title_en') }}</h2>
            <p id="whoWeAreSubtitle" class="text-purple-700 font-medium mt-2" @if (!$whoWeAre?->subtitle_en) hidden @endif>{{ $whoWeAre?->subtitle_en }}</p>
            <p id="whoWeAreBody"
                class="mt-5 text-gray-600 leading-relaxed text-base sm:text-lg max-w-3xl mx-auto whitespace-pre-line">
                {{ $whoWeAre?->body_en ?? config('about-benew.body_en') }}
            </p>
        </div>
    </section>

    @include('homepage.medical-services')

    <!-- Footer -->
    <footer id="footerSection" class="bg-benew-gradient text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <img src="{{ asset('images/benew-logo-white.png') }}" alt="Benew® — Be New To Be Fine" width="712"
                    height="248" loading="lazy" class="h-12 w-auto object-contain mb-4">
                <p data-i18n="footer_tagline" class="text-purple-200 text-sm">Be New To Be Fine — Dental Treatments,
                    Plastic Surgery &amp; Hair Transplantation.</p>
            </div>
            <div class="space-y-2.5 text-sm">
                <h3 data-i18n="footer_contact" class="font-bold text-amber-300 uppercase tracking-wider text-xs mb-3">
                    Contact Us</h3>
                <p><span data-i18n="contact_phone">Phone</span>
                    <a href="tel:{{ preg_replace('/\s+/', '', $clinic['phone']) }}"
                        class="block underline hover:text-amber-300"><bdi>{{ $clinic['phone'] }}</bdi></a>
                    <a href="tel:{{ preg_replace('/\s+/', '', $clinic['phone_secondary']) }}"
                        class="block underline hover:text-amber-300"><bdi>{{ $clinic['phone_secondary'] }}</bdi></a>
                </p>
                <p><span data-i18n="contact_email">Email</span>
                    <a href="mailto:{{ $clinic['email'] }}" class="block underline hover:text-amber-300"><bdi>{{ $clinic['email'] }}</bdi></a>
                </p>
            </div>
            <div>
                <h3 data-i18n="footer_follow" class="font-bold text-amber-300 uppercase tracking-wider text-xs mb-3">
                    Follow Us</h3>
                <div class="flex flex-wrap gap-2.5 text-xs">
                    <a href="{{ $clinic['social']['instagram'] }}" target="_blank" rel="noopener noreferrer"
                        class="bg-white/10 px-3 py-2 rounded-lg hover:bg-white/20">Instagram</a>
                    <a href="{{ $clinic['social']['facebook'] }}" target="_blank" rel="noopener noreferrer"
                        class="bg-white/10 px-3 py-2 rounded-lg hover:bg-white/20">Facebook</a>
                    <a href="{{ $clinic['social']['tiktok'] }}" target="_blank"
                        class="bg-white/10 px-3 py-2 rounded-lg hover:bg-white/20">TikTok</a>
                    <a href="https://wa.me/{{ $clinic['whatsapp'] }}" target="_blank"
                        class="bg-emerald-500 text-white px-3 py-2 rounded-lg hover:bg-emerald-400">WhatsApp</a>
                </div>
            </div>
        </div>
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-purple-300">
            <span data-i18n="footer_copy">&copy; {{ date('Y') }} Benew® Clinic. All rights reserved.</span>
            <a href="{{ $clinic['website'] }}" target="_blank" rel="noopener noreferrer"
                class="text-amber-300 hover:underline font-semibold" dir="ltr">benewclinic.net ↗</a>
            <span><span data-i18n="powered_by">Powered by</span> <a href="https://threedigitsoftware.com" target="_blank" rel="noopener noreferrer"
                    class="text-amber-300 hover:underline font-semibold">Threedigitsoftware</a></span>
        </div>
    </footer>

    <!-- Sticky Mobile Bottom CTA Bar -->
    <div
        class="md:hidden fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 px-3 py-2 flex gap-2 z-40 shadow-lg">
        <a href="tel:{{ preg_replace('/\s+/', '', $clinic['phone']) }}" data-i18n="mob_call"
            class="flex-1 text-center bg-gray-100 text-[#1E083B] font-semibold text-xs py-2.5 rounded-lg">Call</a>
        <a href="https://wa.me/{{ $clinic['whatsapp'] }}" target="_blank" data-i18n="mob_wa"
            class="flex-1 text-center bg-emerald-500 text-white font-semibold text-xs py-2.5 rounded-lg">WhatsApp</a>
        <a href="#heroFormCard" data-i18n="mob_book"
            class="flex-1 text-center bg-[#2B0C54] text-white font-semibold text-xs py-2.5 rounded-lg">Book Now</a>
        <a href="{{ $clinic['website'] }}" target="_blank" rel="noopener noreferrer" data-i18n="nav_live"
            class="flex-1 text-center bg-purple-50 text-[#1E083B] font-semibold text-xs py-2.5 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-purple-700">Live Website ↗</a>
    </div>

    <script>
        let currentLang = 'en';
        const allServices = {{ Illuminate\Support\Js::from($services) }};
        const dentalInterests = {
            'emax-veneer-lenses': { name_en: 'Hollywood Smile', name_ar: 'ابتسامة هوليوود', name_it: 'Hollywood Smile' },
            'dental-implant': { name_en: 'Implant', name_ar: 'زراعة الأسنان', name_it: 'Impianto dentale' },
            'orthodontic': { name_en: 'Invisalign', name_ar: 'إنفزلاين', name_it: 'Invisalign' },
        };
        const medicalInterests = {{ Illuminate\Support\Js::from($medicalServices->except('dental')->map(fn ($service) => [
            'name_en' => $service['interest'],
            'name_ar' => $service['title_ar'],
            'name_it' => $service['title_it'],
        ])->values()) }};
        const medicalText = Array.from(document.querySelectorAll('[data-medical-ar]'), element => ({
            element, en: element.textContent, ar: element.dataset.medicalAr, it: element.dataset.medicalIt,
        }));
        const whoWeAreData = {{ Illuminate\Support\Js::from([
            ...config('about-benew'),
            ...($whoWeAre?->toArray() ?? []),
            ...config('homepage-italian.about'),
        ]) }};
        const italianTreatments = {{ Illuminate\Support\Js::from(config('homepage-italian.treatments')) }};

        const i18n = {
            en: {
                page_title: 'Benew® | Be New To Be Fine — Dental & Plastic Surgery Clinic', home_link: 'Benew Clinic Home',
                nav_services: 'Dental Services', nav_who: 'Who We Are', nav_contact: 'Contact', nav_book: 'Book Consultation',
                nav_live: 'Live Website ↗',
                hero_badge: 'Precision Dental & Aesthetic Care',
                hero_title: 'Transform Your Smile with <span class="text-amber-300">Benew®</span>',
                hero_desc: 'From Emax Veneer Lenses and Dental Implants to Laser Whitening and Orthodontics, our specialists deliver pain-free, natural-looking dental treatments tailored to your facial harmony.',
                stat_1_title: '14 Dental Services', stat_1_sub: 'Complete smile care',
                stat_2_title: 'Specialist Doctors', stat_2_sub: 'Certified materials',
                stat_3_title: 'Plastic Surgery', stat_3_sub: 'Full aesthetic suite',
                hero_guide_badge: '✦ Interactive Visual Treatment Guide',
                hero_guide_title: 'Explore Every Service & How It Works',
                hero_guide_sub: 'Swipe through our illustrated treatment cards — tap any card to pre-select it in the consultation form above.',
                form_title: 'Contact Us & Free Assessment', form_subtitle: 'Leave your details and our dental coordinator will contact you shortly.',
                label_name: 'Full Name *', label_phone: 'Phone / WhatsApp *', label_email: 'Email (Optional)',
                label_service: 'Treatment of Interest *', label_notes: 'Notes / Questions', btn_submit: 'Request Free Consultation',
                case_title: 'Case Results', case_before: 'Before', case_after: 'After',
                plastic_surgery_title: 'Plastic Surgery', case_empty: 'No before-and-after cases are currently available.',
                case_previous: 'Previous', case_next: 'Next', case_split: 'Before and after comparison',
                case_count: (index, total) => `Case ${index} of ${total}`,
                case_value: percent => `${percent}% Before`,
                about_badge: 'About Benew®', footer_tagline: 'Be New To Be Fine — Dental Treatments, Plastic Surgery & Hair Transplantation.',
                footer_contact: 'Contact Us', contact_phone: 'Phone', contact_email: 'Email', footer_follow: 'Follow Us',
                footer_copy: '© {{ date("Y") }} Benew® Clinic. All rights reserved.',
                language: 'Language', guide_demo: 'Demo', guide_select: 'Select for Free Assessment',
                guide_prev: 'Previous services', guide_next: 'Next services', powered_by: 'Powered by',
                form_success: 'Thank you! Our Benew team will contact you shortly.', form_invalid: 'Please check your details and try again.',
                form_network: 'Network error. Please try again.',
                mob_call: 'Call', mob_wa: 'WhatsApp', mob_book: 'Book Now'
            },
            ar: {
                page_title: 'Benew® | عيادة الأسنان والجراحة التجميلية', home_link: 'الصفحة الرئيسية لعيادة Benew',
                nav_services: 'خدمات الأسنان', nav_who: 'من نحن', nav_contact: 'تواصل معنا', nav_book: 'احجز استشارة',
                nav_live: 'الموقع المباشر ↗',
                hero_badge: 'رعاية دقيقة للأسنان والطب التجميلي',
                hero_title: 'جدّد ابتسامتك مع <span class="text-amber-300">Benew®</span>',
                hero_desc: 'من عدسات الإيماكس وزراعة الأسنان إلى تبييض الليزر وتقويم الأسنان، يقدم أطباؤنا علاجات أسنان بدون ألم وبنتائج طبيعية متناغمة مع ملامح وجهك.',
                stat_1_title: '14 خدمة أسنان', stat_1_sub: 'عناية متكاملة بالابتسامة',
                stat_2_title: 'أطباء مختصون', stat_2_sub: 'خامات طبية معتمدة',
                stat_3_title: 'جراحة التجميل', stat_3_sub: 'خدمات تجميلية شاملة',
                hero_guide_badge: '✦ الدليل المصوّر التفاعلي للخدمات',
                hero_guide_title: 'تعرّف على كل خدمة وكيف تتم خطوة بخطوة',
                hero_guide_sub: 'تصفح البطاقات التوضيحية لجميع خدماتنا — اضغط على أي خدمة لاختيارها تلقائياً في نموذج الاستشارة أعلاه.',
                form_title: 'تواصل معنا واحصل على تقييم مجاني', form_subtitle: 'اترك بياناتك وسيتواصل معك منسق العيادة في أقرب وقت.',
                label_name: 'الاسم الكامل *', label_phone: 'رقم الهاتف / الواتساب *', label_email: 'البريد الإلكتروني (اختياري)',
                label_service: 'الخدمة المطلوبة *', label_notes: 'ملاحظات أو استفسارات', btn_submit: 'اطلب استشارة مجانية',
                case_title: 'نتائج الحالات', case_before: 'قبل', case_after: 'بعد',
                plastic_surgery_title: 'جراحة التجميل', case_empty: 'لا توجد صور قبل وبعد متاحة حالياً.',
                case_previous: 'السابق', case_next: 'التالي', case_split: 'مقارنة الصور قبل العلاج وبعده',
                case_count: (index, total) => `الحالة ${index} من ${total}`,
                case_value: percent => `${percent}٪ من صورة قبل العلاج`,
                about_badge: 'عن عيادة Benew®', footer_tagline: 'Be New To Be Fine — علاجات الأسنان وجراحة التجميل وزراعة الشعر.',
                footer_contact: 'تواصل معنا', contact_phone: 'الهاتف', contact_email: 'البريد الإلكتروني', footer_follow: 'تابعنا',
                footer_copy: '© {{ date("Y") }} عيادة Benew®. جميع الحقوق محفوظة.',
                language: 'اللغة', guide_demo: 'توضيحي', guide_select: 'اختر هذه الخدمة للحجز',
                guide_prev: 'الخدمات السابقة', guide_next: 'الخدمات التالية', powered_by: 'تنفيذ',
                form_success: 'تم استلام طلبك بنجاح! سيتواصل معك فريقنا قريباً.', form_invalid: 'يرجى التحقق من بياناتك والمحاولة مرة أخرى.',
                form_network: 'حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.',
                mob_call: 'اتصال', mob_wa: 'واتساب', mob_book: 'احجز الآن'
            },
            it: {
                page_title: 'Benew® | Clinica odontoiatrica e di chirurgia plastica', home_link: 'Pagina iniziale della clinica Benew',
                nav_services: 'Servizi dentali', nav_who: 'Chi siamo', nav_contact: 'Contatti', nav_book: 'Prenota una consulenza',
                nav_live: 'Sito ufficiale ↗', language: 'Lingua',
                hero_badge: 'Odontoiatria e medicina estetica di precisione',
                hero_title: 'Rinnova il tuo sorriso con <span class="text-amber-300">Benew®</span>',
                hero_desc: 'Dalle faccette E-max e dagli impianti dentali allo sbiancamento laser e all’ortodonzia, i nostri specialisti offrono trattamenti confortevoli dai risultati naturali, nel rispetto dell’armonia del viso.',
                stat_1_title: '14 servizi dentali', stat_1_sub: 'Cura completa del sorriso',
                stat_2_title: 'Medici specialisti', stat_2_sub: 'Materiali certificati',
                stat_3_title: 'Chirurgia plastica', stat_3_sub: 'Percorsi estetici completi',
                hero_guide_badge: '✦ Guida illustrata ai trattamenti',
                hero_guide_title: 'Scopri tutti i servizi e come funzionano',
                hero_guide_sub: 'Scorri le schede illustrate e seleziona un trattamento per ritrovarlo nel modulo di consulenza qui sopra.',
                guide_demo: 'Dimostrazione', guide_select: 'Seleziona per una valutazione gratuita',
                guide_prev: 'Trattamento precedente', guide_next: 'Trattamento successivo',
                form_title: 'Contattaci per una valutazione gratuita', form_subtitle: 'Lascia i tuoi recapiti e il nostro coordinatore ti contatterà a breve.',
                label_name: 'Nome e cognome *', label_phone: 'Telefono / WhatsApp *', label_email: 'Email (facoltativa)',
                label_service: 'Trattamento di interesse *', label_notes: 'Note o domande', btn_submit: 'Richiedi una consulenza gratuita',
                form_success: 'Grazie! Il team Benew ti contatterà a breve.', form_invalid: 'Controlla i dati inseriti e riprova.',
                form_network: 'Errore di connessione. Riprova.',
                case_title: 'Risultati clinici', case_before: 'Prima', case_after: 'Dopo',
                plastic_surgery_title: 'Chirurgia plastica', case_empty: 'Al momento non sono disponibili casi prima e dopo.',
                case_previous: 'Precedente', case_next: 'Successivo', case_split: 'Confronto prima e dopo',
                case_count: (index, total) => `Caso ${index} di ${total}`,
                case_value: percent => `${percent}% dell’immagine prima del trattamento`,
                about_badge: 'La clinica Benew®', footer_tagline: 'Be New To Be Fine — Odontoiatria, chirurgia plastica e trapianto di capelli.',
                footer_contact: 'Contattaci', contact_phone: 'Telefono', contact_email: 'Email', footer_follow: 'Seguici',
                footer_copy: '© {{ date("Y") }} Clinica Benew®. Tutti i diritti riservati.',
                mob_call: 'Chiama', mob_wa: 'WhatsApp', mob_book: 'Prenota', powered_by: 'Realizzato da'
            }
        };

        let activeHeroFilter = 'all';
        const serviceVisualMeta = {
            'filling': { group: 'crowns', tag_en: 'Restorative', tag_ar: 'ترميم تجميلي', note_en: '1-Visit • Seamless Shade Match', note_ar: 'زيارة واحدة • تطابق لوني طبيعي' },
            'orthodontic': { group: 'implants', tag_en: 'Alignment', tag_ar: 'تقويم وإطباق', note_en: 'Clear Aligners & Modern Braces', note_ar: 'قوالب شفافة وتقويم حديث' },
            'normal-gingivectomy': { group: 'smile', tag_en: 'Smile Frame', tag_ar: 'تجميل اللثة', note_en: 'Gentle Symmetrical Gum Line', note_ar: 'تنسيق متناغم لخط اللثة' },
            'dentures': { group: 'implants', tag_en: 'Prosthetics', tag_ar: 'تعويضات سنية', note_en: 'Custom Full & Partial Arch', note_ar: 'تركيبات مريحة كاملة وجزئية' },
            'jaw-surgery': { group: 'implants', tag_en: 'Maxillofacial', tag_ar: 'جراحة الوجه والفكين', note_en: '3D Bite & Profile Balance', note_ar: 'توازن الفكين وتناسق الوجه' },
            'laser-whitening': { group: 'smile', tag_en: 'Brightening', tag_ar: 'تبييض فوري', note_en: 'Up to 8 Shades in 45 Mins', note_ar: 'تفتيح فوري آمن خلال جلسة' },
            'root-canal-treatment': { group: 'crowns', tag_en: 'Endodontics', tag_ar: 'حفظ السن الطبيعي', note_en: 'Pain-Free Rotary Precision', note_ar: 'تنظيف وحشو جذور بدون ألم' },
            'bone-grafts': { group: 'implants', tag_en: 'Regenerative', tag_ar: 'بناء العظم', note_en: 'Solid Implant Foundation', note_ar: 'تقوية عظم الفك قبل الزراعة' },
            'dental-implant': { group: 'implants', tag_en: 'Implantology', tag_ar: 'زراعة دائمة', note_en: 'Titanium Root + Zirconia Crown', note_ar: 'غرسة تيتانيوم وتاج زيركون' },
            'porcelain-crown': { group: 'crowns', tag_en: 'Crown Cap', tag_ar: 'تغطية وحماية', note_en: '360° Tooth Reinforcement', note_ar: 'حماية شاملة ومظهر طبيعي' },
            'lumineers': { group: 'smile', tag_en: 'No-Prep Veneer', tag_ar: 'بدون برد للأسنان', note_en: '0.2mm Ultra-Thin Lenses', note_ar: 'عدسات رقيقة جداً 0.2 ملم' },
            'emax-crowns': { group: 'crowns', tag_en: 'All-Ceramic', tag_ar: 'خزف عالي الشفافية', note_en: 'Lifelike Enamel Translucency', note_ar: 'شفافية تحاكي المينا الطبيعية' },
            'emax-veneer-lenses': { group: 'smile', tag_en: 'Hollywood Smile', tag_ar: 'ابتسامة هوليوود', note_en: 'Custom Digital Smile Design', note_ar: 'تصميم رقمي متكامل للابتسامة' },
            'zirconium-crowns': { group: 'crowns', tag_en: 'Bio-Zirconia', tag_ar: 'زيركون خالٍ من المعادن', note_en: 'Maximum Strength & Biocompatible', note_ar: 'أقصى متانة وتوافق حيوي للثة' },
            'plastic-surgery-consultation': { group: 'aesthetic', tag_en: 'Aesthetic Suite', tag_ar: 'التجميل الجراحي', note_en: 'Facial & Body Harmony Plan', note_ar: 'خطة تجميلية مخصصة للوجه والجسم' }
        };

        const heroFilters = [
            { key: 'all', en: 'All (15)', ar: 'الكل (15)', it: 'Tutti (15)' },
            { key: 'smile', en: 'Smile & Whitening', ar: 'الابتسامة والتبييض', it: 'Sorriso e sbiancamento' },
            { key: 'crowns', en: 'Crowns & Care', ar: 'التيجان والعلاج', it: 'Corone e cure dentali' },
            { key: 'implants', en: 'Implants & Ortho', ar: 'الزراعة والتقويم', it: 'Impianti e ortodonzia' },
            { key: 'aesthetic', en: 'Plastic Surgery', ar: 'جراحة التجميل', it: 'Chirurgia plastica' }
        ];

        function renderHeroVisualGuide() {
            const pillsEl = document.getElementById('heroFilterPills');
            const trackEl = document.getElementById('heroServicesTrack');
            if (!pillsEl || !trackEl) return;

            document.getElementById('iconHeroPrev').innerHTML = currentLang === 'ar' ? '&#8594;' : '&#8592;';
            document.getElementById('iconHeroNext').innerHTML = currentLang === 'ar' ? '&#8592;' : '&#8594;';

            pillsEl.innerHTML = '';
            heroFilters.forEach(f => {
                const btn = document.createElement('button');
                btn.type = 'button';
                const active = activeHeroFilter === f.key;
                btn.className = active
                    ? 'px-3 py-1.5 rounded-full text-xs font-bold bg-amber-400 text-[#1E083B] shadow-sm whitespace-nowrap transition'
                    : 'px-3 py-1.5 rounded-full text-xs font-medium bg-white/10 text-purple-100 hover:bg-white/20 border border-white/10 whitespace-nowrap transition';
                btn.textContent = f[currentLang];
                btn.addEventListener('click', () => {
                    activeHeroFilter = f.key;
                    renderHeroVisualGuide();
                    trackEl.scrollTo({ left: 0, behavior: 'smooth' });
                });
                pillsEl.appendChild(btn);
            });

            trackEl.innerHTML = '';
            const filtered = allServices.filter(s => {
                if (activeHeroFilter === 'all') return true;
                const meta = serviceVisualMeta[s.slug];
                return meta ? meta.group === activeHeroFilter : (activeHeroFilter === 'aesthetic' && s.category === 'plastic_surgery');
            });

            filtered.forEach((s, idx) => {
                const meta = serviceVisualMeta[s.slug] || {
                    tag_en: s.category === 'plastic_surgery' ? 'Aesthetic Suite' : 'Dental Care',
                    tag_ar: s.category === 'plastic_surgery' ? 'جراحة التجميل' : 'عناية الأسنان',
                    note_en: 'Specialist Personalized Plan',
                    note_ar: 'خطة علاجية بإشراف أخصائي'
                };
                const num = String(s.display_order || (idx + 1)).padStart(2, '0');
                const imgSrc = `/images/services/${s.slug}.svg`;
                const fallbackSrc = '/images/dental-services.jpg';
                const card = document.createElement('article');
                card.className = 'w-[268px] sm:w-[292px] shrink-0 snap-start bg-white/[0.07] hover:bg-white/[0.12] backdrop-blur-sm rounded-2xl border border-white/15 hover:border-amber-300/60 overflow-hidden transition-all duration-300 flex flex-col group cursor-pointer';
                card.innerHTML = `
                    <div class="relative aspect-[16/10] bg-[#16042C] overflow-hidden border-b border-white/10">
                        <img src="${imgSrc}" onerror="this.onerror=null;this.src='${fallbackSrc}'" alt="${svcName(s)}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-2.5 start-2.5 px-2.5 py-0.5 rounded-full bg-[#1E083B]/85 backdrop-blur-md border border-white/15 text-[11px] font-bold text-amber-300">
                            #${num} · ${currentLang === 'it' ? italianTreatments[s.slug]?.[2] ?? 'Trattamento' : meta['tag_' + currentLang]}
                        </span>
                        <span class="absolute top-2.5 end-2.5 px-2 py-0.5 rounded-md bg-white/15 backdrop-blur-md text-[10px] font-medium text-purple-100">
                            ${i18n[currentLang].guide_demo}
                        </span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-base text-white group-hover:text-amber-300 transition-colors">${svcName(s)}</h3>
                            <p class="text-xs text-purple-100/85 leading-relaxed mt-1.5 line-clamp-3">${svcDesc(s) || ''}</p>
                        </div>
                        <div class="space-y-2.5 pt-1">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 border border-white/10 text-[11px] text-amber-200 font-medium">
                                <span>✦</span>
                                <span>${currentLang === 'it' ? italianTreatments[s.slug]?.[3] ?? 'Piano personalizzato con uno specialista' : meta['note_' + currentLang]}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs font-bold text-amber-300 pt-1 border-t border-white/10">
                                <span>${i18n[currentLang].guide_select}</span>
                                <span aria-hidden="true" class="transition-transform group-hover:translate-x-0.5">${currentLang === 'ar' ? '&#8592;' : '&#8594;'}</span>
                            </div>
                        </div>
                    </div>
                `;
                card.addEventListener('click', () => {
                    const select = document.getElementById('leadService');
                    if (select) {
                        select.value = s.category === 'dental' ? dentalInterests[s.slug]?.name_en ?? '' : s.name_en;
                        select.classList.add('ring-2', 'ring-amber-400');
                        setTimeout(() => select.classList.remove('ring-2', 'ring-amber-400'), 1600);
                    }
                    document.getElementById('heroFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
                trackEl.appendChild(card);
            });
        }

        document.getElementById('btnHeroPrev')?.addEventListener('click', () => {
            const trackEl = document.getElementById('heroServicesTrack');
            const dirFactor = currentLang === 'ar' ? 1 : -1;
            trackEl.scrollBy({ left: dirFactor * 310, behavior: 'smooth' });
        });

        document.getElementById('btnHeroNext')?.addEventListener('click', () => {
            const trackEl = document.getElementById('heroServicesTrack');
            const dirFactor = currentLang === 'ar' ? -1 : 1;
            trackEl.scrollBy({ left: dirFactor * 310, behavior: 'smooth' });
        });
        function svcName(s) {
            return s['name_' + currentLang] ?? (currentLang === 'it' ? italianTreatments[s.slug]?.[0] : null) ?? s.name_en;
        }

        function svcDesc(s) {
            return s['short_description_' + currentLang] ?? (currentLang === 'it' ? italianTreatments[s.slug]?.[1] : null) ?? s.short_description_en;
        }

        function applyTranslations() {
            const dict = i18n[currentLang];
            document.documentElement.lang = currentLang;
            document.documentElement.dir = currentLang === 'ar' ? 'rtl' : 'ltr';
            document.title = dict.page_title;
            document.getElementById('homepageBrandLink').setAttribute('aria-label', dict.home_link);
            document.getElementById('languageSwitcher').setAttribute('aria-label', dict.language);
            document.querySelectorAll('[data-language]').forEach(button => {
                button.setAttribute('aria-pressed', String(button.dataset.language === currentLang));
            });
            document.getElementById('btnHeroPrev').setAttribute('aria-label', dict.guide_prev);
            document.getElementById('btnHeroNext').setAttribute('aria-label', dict.guide_next);
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const k = el.getAttribute('data-i18n');
                if (dict[k]) {
                    if (k === 'hero_title') el.innerHTML = dict[k];
                    else el.textContent = dict[k];
                }
            });
            document.getElementById('whoWeAreTitle').textContent = whoWeAreData['title_' + currentLang];
            const aboutSubtitle = document.getElementById('whoWeAreSubtitle');
            aboutSubtitle.textContent = whoWeAreData['subtitle_' + currentLang] ?? '';
            aboutSubtitle.hidden = !aboutSubtitle.textContent;
            document.getElementById('whoWeAreBody').textContent = whoWeAreData['body_' + currentLang];
            renderConsultationOptions();
            renderHeroVisualGuide();
            medicalText.forEach(text => { text.element.textContent = text[currentLang]; });
            document.querySelectorAll('[data-alt-en]').forEach(image => {
                image.alt = image.getAttribute('data-alt-' + currentLang) ?? '';
                if (!image.alt && image.dataset.casePhoto) {
                    image.alt = dict['case_' + image.dataset.casePhoto];
                }
            });
            updateCaseGalleries.forEach(update => update());
        }

        function renderConsultationOptions() {
            const select = document.getElementById('leadService');
            const previous = select.value;
            const options = [...Object.values(dentalInterests), ...allServices.filter(service => service.category !== 'dental')];
            medicalInterests.forEach(interest => {
                if (!options.some(option => option.name_en === interest.name_en)) options.push(interest);
            });
            select.replaceChildren(...options.map(option => new Option(svcName(option), option.name_en)));
            if (previous) select.value = previous;
        }

        const updateCaseGalleries = Array.from(document.querySelectorAll('[data-case-gallery]'), gallery => {
            const slides = gallery.querySelectorAll('[data-case-slide]');
            const split = gallery.querySelector('[data-case-split]');
            const comparison = gallery.querySelector('.case-comparison');
            const counter = gallery.querySelector('[data-case-counter]');
            let activeIndex = 0;

            function renderSplit() {
                comparison.style.setProperty('--case-split', split.value + '%');
                const percent = new Intl.NumberFormat(currentLang).format(split.value);
                split.setAttribute('aria-valuetext', i18n[currentLang].case_value(percent));
            }

            function renderGallery() {
                const dict = i18n[currentLang];
                split.setAttribute('aria-label', dict.case_split);
                if (counter) {
                    const numbers = new Intl.NumberFormat(currentLang);
                    counter.textContent = dict.case_count(numbers.format(activeIndex + 1), numbers.format(slides.length));
                }
                renderSplit();
            }

            function openCase(step) {
                slides[activeIndex].hidden = true;
                activeIndex = (activeIndex + step + slides.length) % slides.length;
                slides[activeIndex].hidden = false;
                split.value = 50;
                renderGallery();
            }

            split.addEventListener('input', renderSplit);
            gallery.querySelector('[data-case-previous]')?.addEventListener('click', () => openCase(-1));
            gallery.querySelector('[data-case-next]')?.addEventListener('click', () => openCase(1));

            return renderGallery;
        });

        document.querySelectorAll('[data-consultation-interest]').forEach(link => {
            link.addEventListener('click', () => {
                const select = document.getElementById('leadService');
                select.value = link.dataset.consultationInterest;
                select.focus({ preventScroll: true });
            });
        });

        document.querySelectorAll('[data-language]').forEach(button => {
            button.addEventListener('click', () => {
                currentLang = button.dataset.language;
                applyTranslations();
            });
        });

        document.getElementById('leadForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const params = new URLSearchParams(window.location.search);
            const okBox = document.getElementById('leadSuccessAlert');
            const errBox = document.getElementById('leadErrorAlert');
            okBox.classList.add('hidden');
            errBox.classList.add('hidden');
            try {
                const res = await fetch('/api/v1/leads', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        full_name: document.getElementById('leadName').value,
                        phone: document.getElementById('leadPhone').value,
                        email: document.getElementById('leadEmail').value || null,
                        service_interest: document.getElementById('leadService').value,
                        message: document.getElementById('leadMessage').value || null,
                        utm_source: params.get('utm_source'),
                        utm_medium: params.get('utm_medium'),
                        utm_campaign: params.get('utm_campaign'),
                        utm_content: params.get('utm_content'),
                        fbclid: params.get('fbclid'),
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    errBox.textContent = currentLang === 'en' ? data.message || i18n.en.form_invalid : i18n[currentLang].form_invalid;
                    errBox.classList.remove('hidden');
                    return;
                }
                okBox.textContent = i18n[currentLang].form_success;
                okBox.classList.remove('hidden');
                document.getElementById('leadForm').reset();
                if (typeof fbq === 'function') fbq('track', 'Lead');
            } catch (err) {
                errBox.textContent = i18n[currentLang].form_network;
                errBox.classList.remove('hidden');
            }
        });

        applyTranslations();
    </script>
</body>

</html>
