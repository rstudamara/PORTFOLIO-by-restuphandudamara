<section id="about" class="w-full py-12 md:py-16 bg-white scroll-mt-16">
    <div class="container-page flex flex-col gap-8 md:gap-10">

        <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight" data-reveal>
            {{ __('site.about.title') }}
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-7 flex flex-col gap-5 text-base md:text-lg leading-relaxed text-[#141414]" data-reveal style="--reveal-delay: 120ms;">
                <p>{{ __('site.about.p1') }}</p>
                <p>{{ __('site.about.p2') }}</p>
            </div>

            <dl class="lg:col-span-5 flex flex-col gap-5" data-reveal style="--reveal-delay: 240ms;">
                @foreach (__('site.about.facts') as $fact)
                    <div class="flex flex-col gap-1">
                        <dt class="text-sm text-[#737373]">{{ $fact['label'] }}</dt>
                        <dd class="text-base font-medium text-black">{{ $fact['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

    </div>
</section>
