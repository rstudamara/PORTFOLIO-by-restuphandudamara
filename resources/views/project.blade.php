{{-- Project detail page --}}
@extends('layouts.app')

@php
    $card = __("site.work.projects.$slug");
    $info = __("site.projects.$slug");
    $meta = ['role', 'timeline', 'team', 'tools'];
@endphp

@section('title', $project['name'] . ' | Restu Damara')

@section('content')
    @include('sections.navbar')

    <main class="container-page py-10 md:py-16 flex flex-col gap-12 md:gap-16">

        {{-- Header --}}
        <header data-reveal>
            <div class="flex flex-col gap-4 max-w-[760px]">
                @isset($card['award'])
                    <span class="self-start rounded-full bg-[#F5F5F5] px-3 py-1 text-xs font-medium text-[#141414]">
                        {{ $card['award'] }}
                    </span>
                @endisset
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-medium text-black tracking-tight">{{ $project['name'] }}</h1>
                <p class="text-base md:text-lg text-[#737373] leading-relaxed">{{ $card['short'] }}</p>
                <p class="text-sm text-[#737373]">{{ $card['meta'] }}</p>
            </div>
        </header>

        {{-- Info singkat --}}
        <dl class="grid grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-5" data-reveal style="--reveal-delay: 120ms;">
            @foreach ($meta as $key)
                @continue(empty($info[$key]))
                <div class="flex flex-col gap-1">
                    <dt class="text-sm text-[#737373]">{{ __("site.project.$key") }}</dt>
                    <dd class="text-base font-medium text-black">{{ $info[$key] }}</dd>
                </div>
            @endforeach
        </dl>

        @if ($project['image'] && ! $project['screens'])
            <img src="{{ asset($project['image']) }}" alt="{{ $project['name'] }} | {{ $card['summary'] }}"
                 class="w-full aspect-[16/9] object-cover {{ $project['position'] ?? 'object-center' }} rounded-xl bg-[#F5F5F5]"
                 fetchpriority="high" data-reveal>
        @endif

        @if (! empty($info['case']))
        {{-- Case study --}}
        <section class="flex flex-col gap-12 md:gap-16" aria-label="{{ __('site.project.overview') }}">
            <p class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight leading-snug max-w-[860px]" data-reveal>
                {{ $info['case']['headline'] }}
            </p>

            @foreach ($info['case']['sections'] as $part)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-12" data-reveal>
                    <h2 class="lg:col-span-5 text-xl md:text-2xl font-medium text-black tracking-tight">{{ $part['title'] }}</h2>
                    <div class="lg:col-span-7 flex flex-col gap-4 text-base md:text-lg leading-relaxed text-[#141414]">
                        @foreach ($part['body'] ?? [] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach

                        @isset($part['list'])
                            <ul class="flex flex-col gap-2 list-disc pl-5 marker:text-[#B6B6B6]">
                                @foreach ($part['list'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @endisset

                        @isset($part['steps'])
                            <ol class="flex flex-col gap-5">
                                @foreach ($part['steps'] as $step)
                                    <li class="flex gap-4">
                                        <span class="shrink-0 w-6 text-[#737373] tabular-nums">{{ sprintf('%02d', $loop->iteration) }}</span>
                                        <div class="flex flex-col gap-1">
                                            <p class="font-medium text-black">{{ $step['lead'] }}</p>
                                            <p class="text-[#737373]">{{ $step['text'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endisset

                        @isset($part['points'])
                            <ul class="flex flex-col gap-5">
                                @foreach ($part['points'] as $point)
                                    <li class="flex flex-col gap-1">
                                        <p class="font-medium text-black">{{ $point['lead'] }}</p>
                                        <p class="text-[#737373]">{{ $point['text'] }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endisset
                    </div>
                </div>
            @endforeach
        </section>
        @else
        {{-- No case study yet --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12" data-reveal>
            <div class="lg:col-span-12">
                @if (! empty($info['overview']))
                    <div class="flex flex-col gap-4 max-w-[760px]">
                        <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight">{{ __('site.project.overview') }}</h2>
                        <p class="text-base md:text-lg leading-relaxed text-[#141414]">{{ $info['overview'] }}</p>
                    </div>
                @else
                    <div class="flex flex-col items-center gap-6 py-14 md:py-20 px-6 text-center rounded-2xl bg-[#F5F5F5]">
                        <img src="{{ asset('assets/images/logo/raxiem-lockup.svg') }}" alt="Raxiem" width="96" height="24" class="h-6 w-auto">
                        <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight max-w-[560px]">
                            {{ __('site.project.soon_title') }}
                        </h2>
                        <p class="text-base text-[#737373] leading-relaxed max-w-[480px]">
                            {{ __('site.project.soon_body') }}
                        </p>
                        <a href="{{ route('home') }}#selected-work"
                           class="px-5 py-2.5 bg-[#141414] text-white text-sm font-medium rounded-[8px] hover:bg-[#2a2a2a] transition-colors duration-200">
                            {{ __('site.project.soon_cta') }}
                        </a>
                    </div>
                @endif
            </div>
            <div class="lg:col-span-5">
                <h2 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight">{{ __('site.project.highlights') }}</h2>
            </div>
            <div class="lg:col-span-7">
                <ul class="flex flex-col">
                    @foreach ($info['highlights'] as $item)
                        <li class="py-2 text-base md:text-lg text-[#141414] leading-relaxed">{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
        @endif

        {{-- Screen previews --}}
        @if ($project['screens'])
        <section class="flex flex-col gap-10 md:gap-14" aria-labelledby="screens-title">
            @php
                $single = count($project['screens']) === 1;
                $heading = 'text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight';
            @endphp
            @unless ($single)
                <h2 id="screens-title" class="{{ $heading }}" data-reveal>{{ __('site.project.screens') }}</h2>
            @endunless

            @foreach ($project['screens'] as $screen)
                @php
                    $label = __('site.screens.' . $screen['label']);
                    $live = $screen['url'] ?? null;
                @endphp
                <figure class="flex flex-col gap-5" data-reveal>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div class="flex flex-col gap-2">
                            @if ($single)
                                <h2 id="screens-title" class="{{ $heading }}">{{ __('site.project.screens') }}</h2>
                            @else
                                <h3 class="text-xl md:text-2xl font-medium text-black tracking-tight">{{ $label }}</h3>
                            @endif
                            @unless ($live)
                                <p class="text-sm text-[#737373]">{{ __('site.project.scroll_hint') }}</p>
                            @endunless
                        </div>
                        <a href="{{ $live ?? asset($screen['image']) }}" target="_blank" rel="noopener noreferrer"
                           class="self-start sm:self-auto shrink-0 text-sm font-medium text-[#141414] underline-offset-4 hover:underline">
                            {{ __('site.project.full_view') }}
                        </a>
                    </div>

                    <div class="rounded-2xl bg-[#F5F5F5] p-2 pt-0">
                        <div class="h-10 px-2 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#D4D4D4]" aria-hidden="true"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-[#D4D4D4]" aria-hidden="true"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-[#D4D4D4]" aria-hidden="true"></span>
                            @if ($live)
                                <span class="ml-3 text-xs text-[#737373] truncate">{{ parse_url($live, PHP_URL_HOST) }}</span>
                            @endif
                        </div>
                        @if ($live)
                            {{-- click to unlock, otherwise the iframe traps the page scroll --}}
                            <div class="relative overflow-hidden rounded-xl" x-data="{ active: false }" @mouseleave="active = false">
                                <iframe src="{{ $live }}" aria-label="{{ $project['name'] }} | {{ $label }}"
                                        loading="lazy" referrerpolicy="no-referrer"
                                        sandbox="allow-scripts allow-same-origin allow-popups allow-forms"
                                        class="block w-full h-[60vh] max-h-[640px] border-0 bg-white"></iframe>
                                <button type="button" x-show="!active" @click="active = true"
                                        x-transition:leave="transition-opacity duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                        class="absolute inset-0 w-full h-full flex flex-col items-center justify-center gap-4 px-6 text-center bg-black/55 backdrop-blur-sm cursor-pointer focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-white">
                                    <span class="text-sm sm:text-base text-white max-w-[320px]">{{ __('site.project.live_hint') }}</span>
                                    <span class="px-5 py-2.5 bg-white text-[#141414] text-sm font-medium rounded-[8px]">{{ __('site.project.live_cta') }}</span>
                                </button>
                            </div>
                        @else
                            {{-- tabindex for keyboard scrolling --}}
                            <div class="max-h-[min(60vh,640px)] overflow-y-auto rounded-xl bg-white focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#141414]"
                                 tabindex="0" role="region" aria-label="{{ $label }}">
                                <img src="{{ asset($screen['image']) }}" alt="{{ $project['name'] }} | {{ $label }}"
                                     loading="lazy" decoding="async" class="w-full h-auto block">
                            </div>
                        @endif
                    </div>
                </figure>
            @endforeach
        </section>
        @endif

        {{-- prev / next follow the bento order and wrap around --}}
        @php
            $slugs = array_keys(config('projects'));
            $i = array_search($slug, $slugs);
            $nav = [
                'prev' => $slugs[($i - 1 + count($slugs)) % count($slugs)],
                'next' => $slugs[($i + 1) % count($slugs)],
            ];
        @endphp
        <nav class="flex items-center justify-between gap-6" aria-label="{{ __('site.project.nav') }}" data-reveal>
            @foreach ($nav as $dir => $target)
                <a href="{{ route('projects.show', $target) }}" rel="{{ $dir }}"
                   aria-label="{{ __("site.project.$dir") }}: {{ config("projects.$target.name") }}"
                   class="text-sm font-medium text-[#141414] underline-offset-4 hover:underline">
                    {{ __("site.project.$dir") }}
                </a>
            @endforeach
        </nav>
    </main>

    @include('sections.contact-cta')
@endsection
