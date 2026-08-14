{{-- resources/views/sections/footer.blade.php --}}
<footer class="w-full h-[64px] flex flex-col-reverse sm:flex-row justify-between items-center gap-4 sm:gap-0 mt-auto">
    <!-- Copyright Text -->
    <p class="text-[#B6B6B6] text-sm sm:text-[15px] font-normal font-sans tracking-[0.15px] text-center sm:text-left">
        © {{ date('Y') }}. All rights reserved.
    </p>

    <!-- Social Links -->
    <div class="flex items-center justify-center gap-6">
        <a href="https://linkedin.com/in/your-profile" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="text-[#B6B6B6] text-sm sm:text-[15px] font-normal font-sans tracking-[0.15px] hover:text-white transition-colors duration-200">
            LinkedIn
        </a>
        <a href="https://instagram.com/your-profile" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="text-[#B6B6B6] text-sm sm:text-[15px] font-normal font-sans tracking-[0.15px] hover:text-white transition-colors duration-200">
            Instagram
        </a>
    </div>
</footer>