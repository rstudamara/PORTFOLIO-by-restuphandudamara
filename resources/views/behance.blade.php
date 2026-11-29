@extends('layouts.app')

@section('title', __('site.behance.title') . ' | Restu Damara')

@section('content')
    <main class="container-page min-h-screen flex flex-col items-center justify-center gap-6 py-20 text-center">
        <a href="{{ route('home') }}">
            <img src="{{ asset('assets/images/logo/raxiem-lockup.svg') }}" alt="Raxiem" width="96" height="24" class="h-6 w-auto">
        </a>

        <h1 class="text-2xl sm:text-3xl md:text-[32px] font-medium text-black tracking-tight max-w-[560px]">
            {{ __('site.behance.title') }}
        </h1>

        <p class="text-base text-[#737373] leading-relaxed max-w-[480px]">
            {{ __('site.behance.body') }}
        </p>

        <a href="{{ route('home') }}"
           class="px-5 py-2.5 bg-[#141414] text-white text-sm font-medium rounded-[8px] hover:bg-[#2a2a2a] transition-colors duration-200">
            {{ __('site.behance.back') }}
        </a>
    </main>
@endsection
