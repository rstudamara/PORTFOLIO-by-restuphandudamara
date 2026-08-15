{{-- resources/views/pages/about.blade.php --}}
@extends('layouts.app')

@section('content')
    {{-- Navbar --}}
    @include('sections.navbar')

    {{-- Section Coming Soon --}}
    <main class="w-full min-h-[60vh] flex flex-col items-center justify-center px-6 py-20 text-center">
        <!-- Badge Status -->
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-gray-100 text-[#737373] text-xs font-medium font-sans rounded-full mb-6">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            Under Construction
        </span>

        <!-- Judul -->
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-['Geist'] text-[#141414] tracking-tight mb-4">
            About Page Coming Soon
        </h1>

        <!-- Deskripsi -->
        <p class="text-base sm:text-lg text-[#737373] font-sans max-w-md leading-relaxed mb-8">
            Halaman ini sedang dalam tahap pengembangan. Segera kembali lagi untuk melihat profil lengkap saya!
        </p>

        <!-- Tombol Balik Beranda -->
        <a href="{{ route('home') }}" 
           class="px-5 py-2.5 bg-[#141414] text-white text-sm font-medium font-sans rounded-[8px] hover:bg-[#2a2a2a] hover:shadow-md transition-all duration-300">
            Kembali ke Beranda
        </a>
    </main>

    {{-- Contact CTA & Footer --}}
    @include('sections.contact-cta')
@endsection