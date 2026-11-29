{{-- resources/views/sections/contact-cta.blade.php --}}
@php
    // Gmail compose instead of mailto, works without a mail app
    $gmail = 'https://mail.google.com/mail/?' . http_build_query([
        'view' => 'cm',
        'fs' => 1,
        'to' => 'rstudamara@gmail.com',
        'su' => __('site.contact.email_subject'),
    ], '', '&', PHP_QUERY_RFC3986);
    $whatsapp = 'https://wa.me/6289506089761';
@endphp

<section id="contact" class="w-full bg-[#141414] rounded-t-[40px] sm:rounded-t-[60px] lg:rounded-t-[74px] text-white flex flex-col items-center justify-between min-h-[480px] lg:min-h-[548px] pt-16 lg:pt-20 scroll-mt-16">
    <div class="container-page my-auto flex flex-col items-center justify-center gap-6 md:gap-8 py-10" data-reveal>
        <div class="flex flex-col items-center gap-3 text-center">
            <h2 class="text-white text-2xl sm:text-3xl lg:text-[32px] font-medium leading-tight tracking-tight">
                {{ __('site.contact.title') }}
            </h2>
            <p class="text-[#B6B6B6] text-base max-w-[480px]">
                {{ __('site.contact.subtitle') }}
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full sm:w-auto">
            <a href="{{ $gmail }}"
               target="_blank"
               rel="noopener noreferrer"
               class="w-full sm:w-auto px-5 py-2.5 bg-white text-[#141414] text-sm font-medium rounded-[8px] hover:bg-gray-100 transition-colors duration-200 text-center">
                {{ __('site.contact.email') }}
            </a>
            <a href="{{ $whatsapp }}"
               target="_blank"
               rel="noopener noreferrer"
               class="w-full sm:w-auto px-5 py-2.5 bg-transparent text-white text-sm font-medium rounded-[8px] border border-white hover:bg-white/10 transition-colors duration-200 text-center">
                {{ __('site.contact.whatsapp') }}
            </a>
        </div>
    </div>

    @include('sections.footer')
</section>
