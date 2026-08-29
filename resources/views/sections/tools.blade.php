@php
    $tools = [
        [
            'name' => 'ChatGPT',
            'desktop_pos' => 'left-[23%] top-[18%]',
            'img_gray' => asset('assets/images/logo/logo-1.png'),
            'img_color' => asset('assets/images/logo/logo-1-(1).png'),
            'class' => 'w-[42px] h-[42px]',
        ],
        [
            'name' => 'Figma',
            'desktop_pos' => 'left-[41%] top-[30%]',
            'img_gray' => asset('assets/images/logo/logo-2.png'),
            'img_color' => asset('assets/images/logo/logo-2-(1).png'),
            'class' => 'w-[44px] h-[66px]',
        ],
        [
            'name' => 'Photoshop',
            'desktop_pos' => 'left-[67%] top-[18%]',
            'img_gray' => asset('assets/images/logo/logo-3.png'),
            'img_color' => asset('assets/images/logo/logo-3-(1).png'),
            'class' => 'w-9 h-9',
        ],
        [
            'name' => 'Claude',
            'desktop_pos' => 'left-[83%] top-[48%]',
            'img_gray' => asset('assets/images/logo/logo-4.png'),
            'img_color' => asset('assets/images/logo/logo-4-(1).png'),
            'class' => 'w-10 h-10',
        ],
        [
            'name' => 'Notion',
            'desktop_pos' => 'left-[50%] top-[62%]',
            'img_gray' => asset('assets/images/logo/logo-5.png'),
            'img_color' => asset('assets/images/logo/logo-5-(1).png'),
            'class' => 'w-[42px] h-[44px]',
        ],
        [
            'name' => 'Canva',
            'desktop_pos' => 'left-[12%] top-[50%]',
            'img_gray' => asset('assets/images/logo/logo-6.png'),
            'img_color' => asset('assets/images/logo/logo-6-(1).png'),
            'class' => 'h-6 w-auto',
        ],
        [
            'name' => 'Illustrator',
            'desktop_pos' => 'left-[24%] top-[82%]',
            'img_gray' => asset('assets/images/logo/logo-7.png'),
            'img_color' => asset('assets/images/logo/logo-7-(1).png'),
            'class' => 'w-8 h-8',
        ],
        [
            'name' => 'Gemini',
            'desktop_pos' => 'left-[67%] top-[82%]',
            'img_gray' => asset('assets/images/logo/logo-8.png'),
            'img_color' => asset('assets/images/logo/logo-8-(1).png'),
            'class' => 'w-11 h-11',
        ],
    ];
@endphp

<section id="tools" class="w-full py-16 md:py-24 bg-white overflow-hidden">
    <div class="max-w-[1160px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-12 md:gap-16">

        <!-- Title -->
        <h2 class="text-2xl md:text-[32px] font-medium text-black text-center font-sans tracking-tight tool-reveal-title">
            Tools I Work With
        </h2>

        <!-- Desktop Canvas Layout (≥ md) -->
        <div id="tools-canvas" class="hidden md:block relative w-full h-[420px] max-w-[1000px] mx-auto">
            @foreach ($tools as $index => $tool)
                <div 
                    class="absolute {{ $tool['desktop_pos'] }} -translate-x-1/2 -translate-y-1/2 tool-item tool-reveal-item cursor-pointer flex flex-col items-center justify-center"
                    data-index="{{ $index }}"
                    style="--tool-delay: {{ $index * 110 }}ms;">
                    
                    <!-- Hover Tooltip -->
                    <div class="tool-tooltip absolute bottom-full mb-2.5 px-3 py-1 bg-black text-white text-xs font-medium rounded-md opacity-0 pointer-events-none transition-all duration-300 transform translate-y-1 whitespace-nowrap z-30 flex flex-col items-center">
                        <span>{{ $tool['name'] }}</span>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-black"></div>
                    </div>

                    <!-- Logo Wrapper -->
                    <div class="relative flex items-center justify-center transition-transform duration-300 ease-out tool-img-wrapper">
                        <!-- Gray Image (Default state) -->
                        <img 
                            src="{{ $tool['img_gray'] }}" 
                            alt="{{ $tool['name'] }}"
                            class="{{ $tool['class'] }} object-contain tool-img-gray transition-opacity duration-700"
                            loading="eager"
                            fetchpriority="high"
                            decoding="sync"
                        />
                        <!-- Color Image (Active state) -->
                        <img 
                            src="{{ $tool['img_color'] }}" 
                            alt="{{ $tool['name'] }} Active"
                            class="{{ $tool['class'] }} object-contain absolute inset-0 tool-img-color opacity-0 transition-opacity duration-700"
                            loading="eager"
                            fetchpriority="high"
                            decoding="sync"
                        />
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Mobile Layout (< md) -->
        <div class="grid md:hidden grid-cols-2 sm:grid-cols-4 gap-8 items-center justify-items-center">
            @foreach ($tools as $tool)
                <div class="flex items-center justify-center p-2">
                    <img 
                        src="{{ $tool['img_color'] }}" 
                        alt="{{ $tool['name'] }}"
                        class="max-h-12 max-w-[80px] object-contain"
                        loading="lazy"
                    />
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Motion --}}
<style>
    /* Title Entrance */
    .tool-reveal-title {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 650ms cubic-bezier(0.16, 1, 0.3, 1), 
                    transform 650ms cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    /* Tool Items Entrance */
    .tool-reveal-item {
        opacity: 0;
        transform: translate(-50%, calc(-50% + 20px)) scale(0.92);
        transition: opacity 600ms cubic-bezier(0.16, 1, 0.3, 1) var(--tool-delay, 0ms), 
                    transform 600ms cubic-bezier(0.16, 1, 0.3, 1) var(--tool-delay, 0ms);
        will-change: opacity, transform;
    }

    /* Active State Reveal */
    .tool-reveal-title.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .tool-reveal-item.is-visible {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }

    /* Hover State */
    .tool-item:hover .tool-img-wrapper {
        transform: scale(1.06);
    }

    .tool-item:hover .tool-tooltip {
        opacity: 1;
        transform: translate(0, 0);
    }

    .tool-item:hover .tool-img-color {
        opacity: 1 !important;
    }

    /* Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        .tool-reveal-title,
        .tool-reveal-item {
            opacity: 1 !important;
            transform: translate(-50%, -50%) scale(1) !important;
            transition: none !important;
        }

        .tool-item:hover .tool-img-wrapper {
            transform: none !important;
        }
    }
</style>

{{-- Observer & Ambient Loop --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const titleEl = document.querySelector('#tools .tool-reveal-title');
        const toolItems = document.querySelectorAll('#tools .tool-item');

        let ambientInterval = null;
        let isHovered = false;

        // Title Observer
        if (titleEl) {
            const titleObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

            titleObserver.observe(titleEl);
        }

        // Entrance Sequence & Trigger Ambient
        if (toolItems.length > 0) {
            const itemsObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        toolItems.forEach(item => item.classList.add('is-visible'));
                        obs.unobserve(entry.target);

                        // Sequence Timing: (8 items * 110ms) + 600ms duration = 1480ms + 400ms pause
                        const totalEntranceTime = (toolItems.length * 110) + 600 + 400;
                        setTimeout(() => {
                            startAmbientAnimation();
                        }, totalEntranceTime);
                    }
                });
            }, { rootMargin: '0px 0px -5% 0px', threshold: 0.1 });

            itemsObserver.observe(toolItems[0]);
        }

        // Ambient Loop Function
        function startAmbientAnimation() {
            if (ambientInterval || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            ambientInterval = setInterval(() => {
                if (isHovered) return;

                // Reset state sebelumnya
                toolItems.forEach(item => {
                    const colorImg = item.querySelector('.tool-img-color');
                    if (colorImg && !item.matches(':hover')) {
                        colorImg.style.opacity = '0';
                    }
                });

                // Pilih 1 tool acak untuk di-highlight
                const randIndex = Math.floor(Math.random() * toolItems.length);
                const activeItem = toolItems[randIndex];

                if (activeItem && !activeItem.matches(':hover')) {
                    const colorImg = activeItem.querySelector('.tool-img-color');
                    if (colorImg) colorImg.style.opacity = '1';
                }

            }, 2000); // Hold state 1.3s + transition 0.7s = 2s cycle
        }

        // Hover Handlers
        toolItems.forEach(item => {
            item.addEventListener('mouseenter', () => {
                isHovered = true;
                toolItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        const colorImg = otherItem.querySelector('.tool-img-color');
                        if (colorImg) colorImg.style.opacity = '0';
                    }
                });
            });

            item.addEventListener('mouseleave', () => {
                isHovered = false;
            });
        });
    });
</script>