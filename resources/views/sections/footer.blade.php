{{-- resources/views/sections/footer.blade.php --}}
<footer class="container-page py-5 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-0 mt-auto">
    <p class="text-[#B6B6B6] text-sm sm:text-[15px] tracking-[0.15px] text-center sm:text-left">
        © {{ date('Y') }} Restu Phandu Damara. Design by Raxiem Studio. {{ __('site.footer.rights') }}
    </p>

    <div class="flex items-center justify-center gap-6">
        <a href="https://www.linkedin.com/in/restuphandudamara"
           target="_blank"
           rel="noopener noreferrer"
           class="text-[#B6B6B6] text-sm sm:text-[15px] tracking-[0.15px] hover:text-white transition-colors duration-200">
            LinkedIn
        </a>
        <a href="https://www.instagram.com/resstpd"
           target="_blank"
           rel="noopener noreferrer"
           class="text-[#B6B6B6] text-sm sm:text-[15px] tracking-[0.15px] hover:text-white transition-colors duration-200">
            Instagram
        </a>
        <a href="{{ route('behance') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="text-[#B6B6B6] text-sm sm:text-[15px] tracking-[0.15px] hover:text-white transition-colors duration-200">
            Behance
        </a>
    </div>
</footer>
