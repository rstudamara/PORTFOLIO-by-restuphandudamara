{{-- Selected work, data in config/projects.php --}}
<section id="selected-work" class="container-page py-12 md:py-16 scroll-mt-16">
    <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight mb-8 md:mb-10" data-reveal>
        {{ __('site.work.title') }}
    </h2>

    @php
        // desktop only: stagger left to right within each bento row (2 cards, then 3)
        $stagger = ['', 'lg:[--reveal-delay:120ms]', '', 'lg:[--reveal-delay:120ms]', 'lg:[--reveal-delay:240ms]'];
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 sm:gap-6">
        @foreach (config('projects') as $slug => $project)
            @php $text = __("site.work.projects.$slug"); @endphp
            <a href="{{ route('projects.show', $slug) }}"
               class="group relative block overflow-hidden rounded-2xl bg-[#F5F5F5] h-[360px] sm:h-[400px] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#141414] {{ $project['bento'] }} {{ $project['media'] }} {{ $stagger[$loop->index] ?? '' }}"
               data-reveal>

                @if ($project['image'])
                    <img
                        src="{{ asset($project['image']) }}"
                        alt="{{ $project['name'] }}"
                        loading="lazy"
                        decoding="async"
                        class="absolute inset-0 w-full h-full object-cover {{ $project['position'] ?? 'object-center' }} reveal-zoom motion-safe:group-hover:scale-[1.03]"
                    />
                @else
                    @include('partials.visual-pending', ['dark' => true])
                    <span class="absolute left-1/2 top-[64%] -translate-x-1/2 whitespace-nowrap rounded-full bg-white/10 px-3 py-1 text-xs text-white/80">{{ __('site.project.soon_title') }}</span>
                @endif

                {{-- keeps the text readable on light images --}}
                <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/70 via-black/25 to-transparent pointer-events-none"></div>

                <span class="absolute top-4 right-4 rounded-full border border-white/80 bg-black/40 px-3 py-1 text-xs font-medium text-white transition-colors duration-300 group-hover:bg-white group-hover:text-[#141414]">
                    {{ __('site.work.view') }}
                </span>

                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 flex flex-col gap-1 text-white">
                    @isset($text['award'])
                        <p class="text-xs font-normal text-white/80">{{ $text['award_short'] ?? $text['award'] }}</p>
                    @endisset
                    <h3 class="text-lg md:text-xl font-medium tracking-tight">{{ $project['name'] }}</h3>
                    <p class="text-sm font-normal text-white/80 leading-snug line-clamp-2 max-w-[260px]">{{ $text['short'] }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
