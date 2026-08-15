{{-- resources/views/sections/contact-cta.blade.php --}}
<section id="contact" class="w-full bg-[#141414] rounded-t-[40px] sm:rounded-t-[60px] lg:rounded-t-[74px] text-white flex flex-col items-center justify-between min-h-[480px] lg:min-h-[548px] px-6 sm:px-12 lg:px-[140px] pt-16 lg:pt-20 scroll-mt-20">
    <!-- Contact Section Content -->
    <div class="w-full my-auto flex flex-col items-center justify-center gap-[42px] py-10">
        <!-- Title -->
        <h2 class="w-full text-center text-white text-2xl sm:text-3xl lg:text-[32px] font-medium font-sans leading-tight">
            Interested in Working Together?
        </h2>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full sm:w-auto">
            <!-- Email CTA Button -->
            <a href="mailto:your-email@example.com" 
               class="w-full sm:w-auto px-5 py-2.5 bg-white text-[#141414] text-sm font-medium font-sans rounded-[8px] hover:bg-gray-100 transition-colors duration-200 text-center">
                Send an Email
            </a>

            <!-- WhatsApp CTA Button -->
            <a href="https://wa.me/your-number" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="w-full sm:w-auto px-5 py-2.5 bg-transparent text-white text-sm font-medium font-sans rounded-[8px] border border-white hover:bg-white/10 transition-colors duration-200 text-center">
                Chat on WhatsApp
            </a>
        </div>
    </div>

    <!-- Include Footer directly inside the container -->
    @include('sections.footer')
</section>