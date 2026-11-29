@php
    // copy lives in lang/*/site.php, icons follow the same order
    $skills = collect(__('site.skills.items'))->map(fn ($skill, $i) => $skill + [
        'icon' => asset('assets/images/skill/skill-icon-' . ($i + 1) . '.png'),
    ]);
@endphp

<section id="core-competencies" class="w-full py-12 md:py-16 bg-white">
    <div class="container-page flex flex-col gap-8 md:gap-[42px]">

        <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black text-center tracking-tight" data-reveal>
            {{ __('site.skills.title') }}
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-[36px] items-stretch">
            @foreach ($skills as $index => $skill)
                <article
                    class="p-5 bg-white rounded-[16px] flex flex-col items-center gap-6 md:gap-[28px] border border-[#141414]"
                    data-reveal
                    style="--reveal-delay: {{ ($index % 3) * 120 }}ms;">

                    <div class="w-full max-w-[180px] md:max-w-[224px] aspect-square flex items-center justify-center">
                        <img
                            src="{{ $skill['icon'] }}"
                            alt=""
                            width="448" height="448"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-contain"
                        />
                    </div>

                    <div class="w-full flex flex-col gap-3 md:gap-4 text-left">
                        <h3 class="text-lg md:text-[22px] font-medium leading-snug text-black">
                            {{ $skill['title'] }}
                        </h3>
                        <p class="text-sm font-normal leading-normal text-[#141414]/80">
                            {{ $skill['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
