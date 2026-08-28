{{-- resources/views/sections/selected-work.blade.php --}}
<section id="selected-work" class="w-full max-w-[1161px] mx-auto px-4 py-12 font-sans scroll-mt-20">
    
    <!-- Title -->
    <h2 class="text-black text-3xl md:text-[32px] font-medium leading-none tracking-tight mb-8 work-reveal-title">
        Selected Work
    </h2>

    <!-- Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Card: NARA -->
        <a href="{{ Route::has('projects.nara') ? route('projects.nara') : '#' }}" 
           class="group relative w-full h-[500px] lg:h-[774px] overflow-hidden rounded-xl block work-reveal-card work-delay-1">
            <!-- Image -->
            <img 
                src="{{ asset('assets/images/projects/ecovest.jpg') }}" 
                alt="NARA Project" 
                loading="eager"
                fetchpriority="high"
                decoding="sync"
                class="w-full h-full object-cover rounded-xl scale-100 transition-transform duration-700 ease-out group-hover:scale-[1.05] will-change-transform"
            />
            
            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors duration-500 rounded-xl"></div>
            
            <!-- Content -->
            <div class="absolute bottom-0 left-0 p-6 text-white z-10">
                <h3 class="text-xl font-bold tracking-wide">NARA</h3>
                <p class="text-xs text-gray-200 mt-1 opacity-90">Featured Case Study</p>
            </div>
        </a>

        <!-- Right Stack -->
        <div class="flex flex-col gap-6 h-full">
            
            <!-- Card: ECOVEST -->
            <a href="{{ Route::has('projects.ecovest') ? route('projects.ecovest') : '#' }}" 
               class="group relative w-full h-[240px] lg:h-[375px] overflow-hidden rounded-xl block work-reveal-card work-delay-2">
                <!-- Image -->
                <img 
                    src="{{ asset('assets/images/projects/ecovest.jpg') }}" 
                    alt="ECOVEST Project" 
                    loading="eager"
                    fetchpriority="high"
                    decoding="sync"
                    class="w-full h-full object-cover rounded-xl scale-100 transition-transform duration-700 ease-out group-hover:scale-[1.05] will-change-transform"
                />
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors duration-500 rounded-xl"></div>
                
                <!-- Content -->
                <div class="absolute bottom-0 left-0 p-6 text-white z-10">
                    <h3 class="text-xl font-bold tracking-wide">ECOVEST</h3>
                    <p class="text-xs text-gray-200 mt-1 opacity-90">Sustainability Platform</p>
                </div>
            </a>

            <!-- Card: MySkill -->
            <a href="{{ Route::has('projects.myskill') ? route('projects.myskill') : '#' }}" 
               class="group relative w-full h-[240px] lg:h-[375px] overflow-hidden rounded-xl block work-reveal-card work-myskill">
                <!-- Image -->
                <img 
                    src="{{ asset('assets/images/projects/myskill.png') }}" 
                    alt="MySkill Project" 
                    loading="eager"
                    fetchpriority="high"
                    decoding="sync"
                    class="w-full h-full object-cover rounded-xl scale-100 transition-transform duration-700 ease-out group-hover:scale-[1.05] will-change-transform"
                />
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors duration-500 rounded-xl"></div>
                
                <!-- Content -->
                <div class="absolute bottom-0 left-0 p-6 text-white z-10">
                    <h3 class="text-xl font-bold tracking-wide">MySkill</h3>
                    <p class="text-xs text-gray-200 mt-1 opacity-90">EdTech Platform</p>
                </div>
            </a>

        </div>

    </div>
</section>

{{-- Reveal & Motion Styles --}}
<style>
    .work-reveal-title {
        opacity: 0;
        transform: translateX(-35px);
        transition: opacity 1200ms cubic-bezier(0.16, 1, 0.3, 1), 
                    transform 1200ms cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    .work-reveal-card {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 1200ms cubic-bezier(0.16, 1, 0.3, 1), 
                    transform 1200ms cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    .work-reveal-title.is-visible,
    .work-reveal-card.is-visible {
        opacity: 1;
        transform: translate(0, 0);
    }

    .work-delay-1 { transition-delay: 0ms; }
    .work-delay-2 { transition-delay: 150ms; }
    .work-myskill { transition-delay: 90ms; }

    @media (prefers-reduced-motion: reduce) {
        .work-reveal-title,
        .work-reveal-card {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }

        .group:hover img {
            transform: none !important;
        }
    }
</style>

{{-- Intersection Observer --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const titleEl = document.querySelector('#selected-work .work-reveal-title');
        const topCards = document.querySelectorAll('#selected-work .work-delay-1, #selected-work .work-delay-2');
        const myskillCard = document.querySelector('#selected-work .work-myskill');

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

        if (topCards.length > 0) {
            const topObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        topCards.forEach(card => card.classList.add('is-visible'));
                        obs.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

            topObserver.observe(topCards[0]);
        }

        if (myskillCard) {
            const myskillObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px 0px 0px', threshold: 0.05 });

            myskillObserver.observe(myskillCard);
        }
    });
</script>