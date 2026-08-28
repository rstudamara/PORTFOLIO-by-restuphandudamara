@php
    $skills = [
        [
            'title' => 'UI Design',
            'description' => 'Designing clean, modern interfaces that are intuitive to use.',
            'icon' => asset('assets/images/core-competencies/ui-design.png'),
        ],
        [
            'title' => 'UX Research',
            'description' => 'Conducting lightweight research to understand user needs and uncover real problems.',
            'icon' => asset('assets/images/core-competencies/ux-research.png'),
        ],
        [
            'title' => 'Wireframing',
            'description' => 'Structuring page flow and layout before moving into visual design.',
            'icon' => asset('assets/images/core-competencies/wireframing.png'),
        ],
        [
            'title' => 'Prototyping',
            'description' => 'Building interactive prototypes to validate ideas and user flow.',
            'icon' => asset('assets/images/core-competencies/prototyping.png'),
        ],
        [
            'title' => 'Design System',
            'description' => 'Building consistent, scalable component systems.',
            'icon' => asset('assets/images/core-competencies/design-system.png'),
        ],
        [
            'title' => "Responsive Design",
            'description' => "Adapting designs seamlessly across desktop, tablet, and mobile.",
            'icon' => asset('assets/images/core-competencies/responsive-design.png'),
        ]
    ];
@endphp

<section id="core-competencies" class="w-full py-12 md:py-16 bg-white">
    <div class="max-w-[1160px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-[42px]">

        <!-- Title -->
        <h2 class="text-2xl md:text-[32px] font-medium text-black text-center font-sans tracking-tight skill-reveal-title">
            Core Competencies
        </h2>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-[36px] items-stretch">
            @foreach ($skills as $index => $skill)
                @php
                    $isRow1 = $index < 3;
                    $staggerIndex = $isRow1 ? $index : ($index - 3);
                @endphp
                <article 
                    class="p-5 bg-white rounded-[16px] flex flex-col items-center gap-[28px] border border-[#141414] skill-reveal-card {{ $isRow1 ? 'skill-row-1' : 'skill-row-2' }}"
                    style="--card-delay: {{ $staggerIndex * 160 }}ms;">
                    
                    <!-- Icon -->
                    <div class="w-full max-w-[224px] aspect-square flex items-center justify-center">
                        <img 
                            src="{{ $skill['icon'] }}" 
                            alt="{{ $skill['title'] }} Icon" 
                            class="w-full h-full object-contain"
                            loading="eager"
                            fetchpriority="high"
                            decoding="sync"
                        />
                    </div>

                    <!-- Content -->
                    <div class="w-full flex flex-col gap-[16px] text-left">
                        <h3 class="text-lg md:text-[22px] font-medium leading-snug text-black">
                            {{ $skill['title'] }}
                        </h3>
                        <p class="text-xs md:text-[14px] font-normal leading-normal text-[#141414]/80">
                            {{ $skill['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Motion --}}
<style>
    .skill-reveal-title {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 800ms cubic-bezier(0.16, 1, 0.3, 1), 
                    transform 800ms cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    .skill-reveal-card {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 800ms cubic-bezier(0.16, 1, 0.3, 1) var(--card-delay, 0ms), 
                    transform 800ms cubic-bezier(0.16, 1, 0.3, 1) var(--card-delay, 0ms);
        will-change: opacity, transform;
    }

    .skill-reveal-title.is-visible,
    .skill-reveal-card.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .skill-reveal-title,
        .skill-reveal-card {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>

{{-- Observer --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const titleEl = document.querySelector('#core-competencies .skill-reveal-title');
        const row1Cards = document.querySelectorAll('#core-competencies .skill-row-1');
        const row2Cards = document.querySelectorAll('#core-competencies .skill-row-2');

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

        if (row1Cards.length > 0) {
            const row1Observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        row1Cards.forEach(card => card.classList.add('is-visible'));
                        obs.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

            row1Observer.observe(row1Cards[0]);
        }

        if (row2Cards.length > 0) {
            const row2Observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        row2Cards.forEach(card => card.classList.add('is-visible'));
                        obs.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -5% 0px', threshold: 0.15 });

            row2Observer.observe(row2Cards[0]);
        }
    });
</script>