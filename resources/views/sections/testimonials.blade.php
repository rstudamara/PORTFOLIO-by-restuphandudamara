@php
    $testimonials = [
        [
            'name' => 'Delon Pratama',
            'role' => 'Front-end Developer | ECOVEST',
            'avatar' => asset('assets/images/testimonials/delon-pratama.png'),
            'quote' => 'Restu delivers structured and consistent UI/UX designs that translate smoothly into development. He collaborates closely with developers, welcomes technical feedback, and ensures every design decision is practical to implement.',
        ],
        [
            'name' => 'Collaborator Name',
            'role' => 'Role & Company Name',
            'avatar' => asset('assets/images/testimonials/collaborator-2.png'),
            'quote' => 'Restu is an exceptional designer who brings clarity to complex problems. His attention to detail and user-centered approach make working together a seamless and rewarding experience.',
        ],
    ];
@endphp

<section id="testimonials" class="w-full py-12 md:py-16 lg:py-20 bg-white">
    <div class="max-w-[1160px] mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Title --}}
        <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight mb-8 md:mb-10 lg:mb-11">
            Kind Words from Collaborators
        </h2>

        <!-- Testimonial List -->
        <div class="flex flex-col gap-10 sm:gap-12 md:gap-[42px]">
            @foreach ($testimonials as $testimonial)
                <div class="flex flex-col md:flex-row items-center md:items-start gap-6 sm:gap-8 md:gap-10">
                    {{-- Avatar Image --}}
                    <div class="flex-shrink-0">
                        <img 
                            src="{{ $testimonial['avatar'] }}" 
                            alt="{{ $testimonial['name'] }}" 
                            class="w-48 h-48 sm:w-56 sm:h-56 md:w-[260px] md:h-[260px] rounded-xl object-cover shadow-sm"
                            loading="lazy"
                        >
                    </div>

                    <!-- Text Content -->
                    <div class="flex-1 flex flex-col justify-start items-start gap-6 sm:gap-8 text-center md:text-left">
                        <!-- Person Meta Info -->
                        <div class="flex flex-col gap-1 w-full md:w-auto">
                            <h3 class="text-base sm:text-[15px] font-medium text-black tracking-[0.15px]">
                                {{ $testimonial['name'] }}
                            </h3>
                            <p class="text-xs sm:text-[12px] font-medium text-[#B6B6B6] leading-[18px]">
                                {{ $testimonial['role'] }}
                            </p>
                        </div>

                        <!-- Quote Text -->
                        <blockquote class="text-lg sm:text-xl md:text-[22px] font-medium text-black leading-snug sm:leading-relaxed max-w-[637px]">
                            "{{ $testimonial['quote'] }}"
                        </blockquote>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>