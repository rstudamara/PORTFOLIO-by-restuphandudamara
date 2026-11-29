@php
    $hero = [
        'greeting' => __('site.hero.greeting'),
        'name' => 'Restu Damara',
        'role' => __('site.hero.role'),
        'image' => asset('assets/images/profile/restu-profile.webp'),
    ];

    $socials = [
        ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/restuphandudamara'],
        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/resstpd'],
        ['label' => 'Behance', 'url' => route('behance')],
    ];
@endphp

<section id="hero" class="relative w-full pt-8 lg:pt-12 pb-0 bg-white text-slate-900 overflow-hidden">
    <div class="container-page relative">
        
        <!-- Hero Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-4 items-start">
            
            <!-- Left Column / Intro -->
            <div class="lg:col-span-3 flex flex-col items-center text-center lg:items-start lg:text-left space-y-1 order-2 lg:order-1 lg:pt-42 hero-anim-left">
                <span class="text-base font-normal text-[#141414]">{{ $hero['greeting'] }}</span>
                <h1 class="text-4xl sm:text-5xl lg:text-4xl font-semibold text-black leading-snug">{{ $hero['name'] }}</h1>
                <p class="text-base font-normal text-[#141414] pt-1">{{ $hero['role'] }}</p>
            </div>

            <!-- Center Column / Portrait -->
            <div class="lg:col-span-6 flex justify-center items-end order-1 lg:order-2 relative hero-anim-portrait">
                <div class="relative w-full max-w-[520px] sm:max-w-[560px] h-[500px] sm:h-[680px] lg:h-[820px]">
                    <img src="{{ $hero['image'] }}"
                         alt="{{ $hero['name'] }}"
                         width="747" height="1024"
                         fetchpriority="high"
                         class="w-full h-full object-contain object-bottom block">

                    <!-- Bottom Gradient Overlay -->
                    <div class="absolute -bottom-2 -inset-x-2 h-[220px] pointer-events-none bg-gradient-to-t from-white via-white/95 via-[35%] via-white/50 via-[65%] to-transparent"></div>
                </div>
            </div>

            <!-- Right Column / Tagline -->
            <div class="lg:col-span-3 flex flex-col items-center text-center lg:items-start lg:text-left order-3 lg:pt-100 hero-anim-right">
                <p class="text-[15px] leading-relaxed tracking-[0.15px] max-w-[260px] lg:max-w-[220px]">
                    <span class="font-medium text-black">{{ __('site.hero.tagline_start') }} </span>
                    <span class="font-normal text-[#737373]">{{ __('site.hero.tagline_middle') }} </span>
                    <span class="font-medium text-black">{{ __('site.hero.tagline_end') }}</span>
                </p>
            </div>

        </div>

    </div>

    <!-- Info Bar -->
    <div class="w-full py-5 bg-transparent text-slate-900 text-sm font-medium relative z-10 hero-anim-infobar">
        <div class="container-page">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">  
                <!-- Work Status -->
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    <span>{{ __('site.hero.status') }}</span>
                </div>

                <!-- Scroll Indicator -->
                <a href="#about" class="flex items-center gap-1.5 text-slate-700 hover:text-black transition-colors">
                    <span>{{ __('site.hero.scroll') }}</span>
                    <svg class="w-4 h-4 hero-arrow-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </a>

                <!-- Social Links -->
                <div class="flex items-center gap-4 text-slate-700">
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-black transition-colors">
                            {{ $social['label'] }}
                        </a>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Hero Keyframes & Motion --}}
<style>
    .hero-anim-portrait,
    .hero-anim-left,
    .hero-anim-right,
    .hero-anim-infobar {
        opacity: 0;
        will-change: transform, opacity;
    }

    @keyframes heroPortraitIn {
        from {
            opacity: 0;
            transform: translateY(24px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes heroLeftIn {
        from {
            opacity: 0;
            transform: translateX(-35px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes heroRightIn {
        from {
            opacity: 0;
            transform: translateX(35px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes heroInfoBarIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes heroArrowLoop {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(5px);
        }
    }

    .hero-anim-portrait {
        animation: heroPortraitIn 1600ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
        animation-delay: 0ms;
    }

    .hero-anim-left {
        animation: heroLeftIn 1400ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
        animation-delay: 300ms;
    }

    .hero-anim-right {
        animation: heroRightIn 1400ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
        animation-delay: 500ms;
    }

    .hero-anim-infobar {
        animation: heroInfoBarIn 1200ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
        animation-delay: 750ms;
    }

    .hero-arrow-bounce {
        animation: heroArrowLoop 1.6s ease-in-out infinite;
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-anim-portrait,
        .hero-anim-left,
        .hero-anim-right,
        .hero-anim-infobar {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }

        .hero-arrow-bounce {
            animation: none !important;
        }
    }
</style>