@php
    $testimonials = [
        [
            'name' => 'Delon Pratama',
            'role' => 'Front-end Developer | ECOVEST',
            'avatar' => asset('assets/images/profile/delon-profile.webp'),
            'quote' => 'Restu delivers structured and consistent UI/UX designs that translate smoothly into development. He collaborates closely with developers, welcomes technical feedback, and ensures every design decision is practical to implement.',
        ],
        [
            'name' => 'Maria Anes Rutgraheya',
            'role' => 'Product Manager | Boost Portfolio Batch 2',
            'avatar' => asset('assets/images/profile/maria-profile.webp'),
            'quote' => 'Restu is an exceptional designer who brings clarity to complex problems. His attention to detail and user-centered approach make working together a seamless and rewarding experience.',
        ],
    ];
@endphp

<section id="testimonials" class="w-full py-12 md:py-16 lg:py-20 bg-white">
    <div class="container-page">
        
        <!-- Header & Nav Buttons (Fixed Positions) -->
        <div class="flex items-center justify-between mb-8 md:mb-10 lg:mb-11">
            <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight" data-reveal>
                {{ __('site.testimonials.title') }}
            </h2>

            <!-- Navigation Buttons: Posisi & Icon SELALU Tetap -->
            <div class="flex items-center gap-3 shrink-0">
                <!-- Left Button: Previous -->
                <button 
                    type="button" 
                    id="prev-btn"
                    aria-label="{{ __('site.testimonials.prev') }}"
                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border flex items-center justify-center transition-colors duration-300"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                
                <!-- Right Button: Next -->
                <button 
                    type="button" 
                    id="next-btn"
                    aria-label="{{ __('site.testimonials.next') }}"
                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border flex items-center justify-center transition-colors duration-300"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Carousel Viewport -->
        <div id="testimonial-container" class="relative overflow-hidden min-h-[420px] sm:min-h-[360px] md:min-h-[280px]" data-reveal style="--reveal-delay: 120ms;">
            @foreach ($testimonials as $index => $testimonial)
                <div 
                    class="testimonial-slide absolute inset-0 w-full flex flex-col md:flex-row items-center md:items-start gap-6 sm:gap-8 md:gap-10 transition-all duration-500 ease-in-out opacity-0 pointer-events-none"
                    data-index="{{ $index }}"
                >
                    <!-- Avatar -->
                    <div class="flex-shrink-0">
                        <img 
                            src="{{ $testimonial['avatar'] }}" 
                            alt="{{ $testimonial['name'] }}" 
                            class="w-44 h-44 sm:w-52 sm:h-52 md:w-[260px] md:h-[260px] rounded-xl object-cover"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>

                    <!-- Content -->
                    <div class="flex-1 flex flex-col justify-start items-center md:items-start gap-6 sm:gap-8 text-center md:text-left">
                        <div class="flex flex-col gap-1 w-full md:w-auto">
                            <h3 class="text-base sm:text-[15px] font-medium text-black tracking-[0.15px]">
                                {{ $testimonial['name'] }}
                            </h3>
                            <p class="text-xs sm:text-[12px] font-medium text-[#B6B6B6] leading-[18px]">
                                {{ $testimonial['role'] }}
                            </p>
                        </div>

                        <blockquote class="text-lg sm:text-xl md:text-[22px] font-medium text-black leading-snug sm:leading-relaxed max-w-[637px]">
                            "{{ $testimonial['quote'] }}"
                        </blockquote>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- Motion Styles --}}
<style>
    /* Clean Slide Motion States */
    .testimonial-slide {
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        will-change: opacity, transform;
    }

    .testimonial-slide.active {
        opacity: 1;
        pointer-events: auto;
        transform: translate3d(0, 0, 0);
        z-index: 10;
    }

    .testimonial-slide.exit-left {
        opacity: 0;
        pointer-events: none;
        transform: translate3d(-15px, 0, 0);
        z-index: 1;
    }

    .testimonial-slide.exit-right {
        opacity: 0;
        pointer-events: none;
        transform: translate3d(15px, 0, 0);
        z-index: 1;
    }

    .testimonial-slide.enter-right {
        opacity: 0;
        pointer-events: none;
        transform: translate3d(15px, 0, 0);
        z-index: 1;
    }

    .testimonial-slide.enter-left {
        opacity: 0;
        pointer-events: none;
        transform: translate3d(-15px, 0, 0);
        z-index: 1;
    }

    /* Button State Classes */
    .btn-active {
        background-color: #141414;
        color: #FFFFFF;
        border-color: #141414;
        opacity: 1;
        cursor: pointer;
    }

    .btn-inactive {
        background-color: #F5F5F5;
        color: #A3A3A3;
        border-color: #D4D4D4;
        cursor: not-allowed;
    }

    /* Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        /* leave opacity alone or the slides stack */
        .testimonial-slide {
            transform: none !important;
            transition: none !important;
        }
    }
</style>

{{-- Carousel Logic --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slides = document.querySelectorAll('#testimonials .testimonial-slide');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const container = document.getElementById('testimonial-container');

        if (!slides.length) return;

        // State variables
        let currentIndex = 0;
        let isAnimating = false;
        let isHovered = false;
        let autoTimer = null;
        let pauseTimeout = null;
        let touchStartX = 0;
        let touchEndX = 0;

        const AUTO_INTERVAL = 8000;
        const PAUSE_DURATION = 7000;
        const TRANSITION_DURATION = 500;
        const TOTAL_ITEMS = slides.length;

        // start autoplay once it's on screen
        if (container) {
            const observer = new IntersectionObserver((entries, obs) => {
                if (entries[0].isIntersecting) {
                    obs.disconnect();
                    startAutoSlide();
                }
            }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

            observer.observe(container);
        }

        // Initialize Slides & Navigation State
        function initCarousel() {
            slides.forEach((slide, idx) => {
                slide.classList.remove('active', 'exit-left', 'exit-right', 'enter-left', 'enter-right');
                if (idx === 0) {
                    slide.classList.add('active');
                } else {
                    slide.classList.add('enter-right');
                }
            });
            updateNavState();
        }

        // Bounded Button State (Purely based on currentIndex)
        function updateNavState() {
            // Left Button (Previous)
            if (currentIndex === 0) {
                setButtonState(prevBtn, false);
            } else {
                setButtonState(prevBtn, true);
            }

            // Right Button (Next)
            if (currentIndex === TOTAL_ITEMS - 1) {
                setButtonState(nextBtn, false);
            } else {
                setButtonState(nextBtn, true);
            }
        }

        function setButtonState(btn, active) {
            if (!btn) return;
            btn.disabled = !active;
            if (active) {
                btn.classList.add('btn-active');
                btn.classList.remove('btn-inactive');
            } else {
                btn.classList.add('btn-inactive');
                btn.classList.remove('btn-active');
            }
        }

        // Core Transition Logic (Directional & Non-wrapping)
        function goToSlide(newIndex, direction = 'next') {
            if (isAnimating || newIndex === currentIndex || newIndex < 0 || newIndex >= TOTAL_ITEMS) return;

            isAnimating = true;

            const currentSlide = slides[currentIndex];
            const nextSlide = slides[newIndex];

            // Reset motion classes
            currentSlide.classList.remove('active', 'exit-left', 'exit-right', 'enter-left', 'enter-right');
            nextSlide.classList.remove('active', 'exit-left', 'exit-right', 'enter-left', 'enter-right');

            // Apply direction specific motion
            if (direction === 'next') {
                currentSlide.classList.add('exit-left');
                nextSlide.classList.add('enter-right');
            } else {
                currentSlide.classList.add('exit-right');
                nextSlide.classList.add('enter-left');
            }

            // Force reflow and reveal target slide
            requestAnimationFrame(() => {
                nextSlide.classList.remove('enter-right', 'enter-left');
                nextSlide.classList.add('active');
            });

            // Lock index
            currentIndex = newIndex;

            // Update button states AFTER transition finishes
            setTimeout(() => {
                isAnimating = false;
                updateNavState();
                
                // Stop autoplay if reached the end item
                if (currentIndex === TOTAL_ITEMS - 1) {
                    stopAutoSlide();
                }
            }, TRANSITION_DURATION);
        }

        // Forward Next Action
        function nextSlide() {
            if (currentIndex < TOTAL_ITEMS - 1) {
                goToSlide(currentIndex + 1, 'next');
            } else {
                stopAutoSlide();
            }
        }

        // Backward Previous Action
        function prevSlide() {
            if (currentIndex > 0) {
                goToSlide(currentIndex - 1, 'previous');
            }
        }

        // Autoplay Loop (Forward Only, Bounded)
        function startAutoSlide() {
            stopAutoSlide();
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            if (currentIndex >= TOTAL_ITEMS - 1) return;

            autoTimer = setInterval(() => {
                if (!isHovered && !isAnimating) {
                    if (currentIndex < TOTAL_ITEMS - 1) {
                        nextSlide();
                    } else {
                        stopAutoSlide();
                    }
                }
            }, AUTO_INTERVAL);
        }

        function stopAutoSlide() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }

        // Pause & Resume Logic on Interaction
        function handleUserInteraction() {
            stopAutoSlide();
            if (pauseTimeout) clearTimeout(pauseTimeout);

            // Resume autoplay after pause duration only if not at the last item
            pauseTimeout = setTimeout(() => {
                if (currentIndex < TOTAL_ITEMS - 1) {
                    startAutoSlide();
                }
            }, PAUSE_DURATION);
        }

        // Event Listeners (Navigation Buttons)
        prevBtn?.addEventListener('click', () => {
            if (prevBtn.disabled || isAnimating) return;
            prevSlide();
            handleUserInteraction();
        });

        nextBtn?.addEventListener('click', () => {
            if (nextBtn.disabled || isAnimating) return;
            nextSlide();
            handleUserInteraction();
        });

        // Hover Handlers
        container?.addEventListener('mouseenter', () => {
            isHovered = true;
        });

        container?.addEventListener('mouseleave', () => {
            isHovered = false;
        });

        // Touch Swipe Handlers
        container?.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        container?.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });

        function handleSwipe() {
            if (isAnimating) return;
            const swipeThreshold = 40;
            if (touchEndX < touchStartX - swipeThreshold && !nextBtn?.disabled) {
                nextSlide();
                handleUserInteraction();
            } else if (touchEndX > touchStartX + swipeThreshold && !prevBtn?.disabled) {
                prevSlide();
                handleUserInteraction();
            }
        }

        initCarousel();
    });
</script>