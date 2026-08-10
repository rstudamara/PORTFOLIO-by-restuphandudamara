@php
    $hero = [
        'greeting' => 'Hello, I’m',
        'name' => 'Restu Damara',
        'role' => 'UI/UX Designer',
        'image' => asset('assets/images/profile/restu-profile.png'),
    ];

    $socials = [
        ['label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/restudamara'],
        ['label' => 'Instagram', 'url' => 'https://instagram.com/restudamara'],
        ['label' => 'GitHub', 'url' => 'https://github.com/restudamara'],
    ];
@endphp

<section id="hero" class="relative w-full pt-12 lg:pt-16 pb-0 bg-white text-slate-900 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        
        <!-- Main Content (Layout 3-6-3) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-4 items-center">
            
            <!-- Left Column -->
            <div class="lg:col-span-3 flex flex-col items-center text-center lg:items-start lg:text-left space-y-1 order-2 lg:order-1 lg:pt-12">
                <span class="text-base font-normal text-[#141414]">{{ $hero['greeting'] }}</span>
                <h1 class="text-4xl sm:text-5xl lg:text-4xl font-semibold text-black leading-snug">{{ $hero['name'] }}</h1>
                <p class="text-base font-normal text-[#141414] pt-1">{{ $hero['role'] }}</p>
            </div>

            <!-- Center Column: Portrait PNG -->
           <div class="lg:col-span-6 flex justify-center items-end order-1 lg:order-2 relative">
                <div class="relative w-full max-w-[462px] h-[450px] sm:h-[600px] lg:h-[758px]">
                    <img src="{{ $hero['image'] }}" 
                        alt="{{ $hero['name'] }}" 
                        class="w-full h-full object-contain object-bottom">

                    <!-- Overlay Gradasi -->
                    <div class="absolute bottom-0 inset-x-0 h-[164px] pointer-events-none bg-gradient-to-t from-white via-white/80 via-[40%] to-transparent"></div>
                 </div>
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-3 flex flex-col items-center text-center lg:items-start lg:text-left order-3 lg:pt-12">
                <p class="text-[15px] leading-relaxed tracking-[0.15px] text-justify max-w-[200px] lg:max-w-[220px]">
                    <span class="font-medium text-black">Designing </span>
                    <span class="font-normal text-[#B6B6B6]">Interfaces that turn ideas into products </span>
                    <span class="font-medium text-black">people love</span>
                </p>
            </div>

        </div>

    </div>

   <!-- Info Bar Section -->
    <div class="w-full py-5 bg-transparent text-slate-900 text-sm font-medium relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">  
                <!-- Work Status -->
                <div class="flex items-center gap-2">
                    <span>Available For Work</span>
                </div>

                <!-- Scroll Indicator -->
                <a href="#about" class="flex items-center gap-1.5 text-slate-700 hover:text-black transition-colors">
                    <span>Scroll To View More</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </a>

                <!-- Social Links -->
               <div class="flex items-center gap-4 text-slate-700">
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" class="hover:text-black transition-colors">
                            {{ $social['label'] }}
                        </a>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</section>