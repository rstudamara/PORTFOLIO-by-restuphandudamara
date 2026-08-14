{{-- resources/views/sections/navbar.blade.php --}}
<header class="w-full bg-white relative z-50">
    <div class="max-w-[1440px] mx-auto h-16 px-6 sm:px-12 lg:px-[140px] flex justify-between items-center">
        
        <!-- 1. Left: Navbar Logo -->
        <div class="flex-1 flex justify-start">
            <a href="#" class="text-[#141414] text-xl font-bold font-['Space_Grotesk'] tracking-tight hover:opacity-80 transition-opacity">
                Raxiem
            </a>
        </div>

        <!-- 2. Center: Nav Links (Desktop Only) -->
        <nav class="hidden md:flex items-center justify-center">
            <ul class="flex items-center space-x-8 lg:space-x-12">
                <li>
                    <a href="#about" class="text-[#141414] text-sm font-normal font-sans hover:text-black/70 transition-colors">
                        About
                    </a>
                </li>
                <li>
                    <a href="#selected-work" class="text-[#141414] text-sm font-normal font-sans hover:text-black/70 transition-colors">
                        Work
                    </a>
                </li>
                <li>
                    <a href="#contact" class="text-[#141414] text-sm font-normal font-sans hover:text-black/70 transition-colors">
                        Contact
                    </a>
                </li>
            </ul>
        </nav>

        <!-- 3. Right: CTA Download CV (Desktop Only) -->
        <div class="hidden md:flex flex-1 justify-end items-center">
            <a href="{{ asset('assets/pdf/resume.pdf') }}" 
               download 
               class="px-5 py-[10px] bg-[#141414] text-white text-sm font-medium font-sans rounded-[8px] hover:bg-[#2a2a2a] transition-colors inline-flex justify-center items-center">
                Download CV
            </a>
        </div>

        <!-- Mobile Menu Hamburger Button -->
        <div class="flex items-center md:hidden" x-data="{ open: false }">
            <button @click="open = !open" type="button" aria-label="Toggle navigation" class="text-[#141414] focus:outline-none p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Mobile Dropdown Navigation -->
            <div x-show="open" 
                 x-cloak
                 @click.away="open = false" 
                 class="absolute top-16 left-0 w-full bg-white shadow-lg border-b border-gray-100 px-6 py-6 flex flex-col gap-4 md:hidden">
                <nav>
                    <ul class="flex flex-col space-y-4">
                        <li>
                            <a href="#about" @click="open = false" class="block text-[#141414] text-base font-normal font-sans">
                                About
                            </a>
                        </li>
                        <li>
                            <a href="#selected-work" @click="open = false" class="block text-[#141414] text-base font-normal font-sans">
                                Work
                            </a>
                        </li>
                        <li>
                            <a href="#contact" @click="open = false" class="block text-[#141414] text-base font-normal font-sans">
                                Contact
                            </a>
                        </li>
                    </ul>
                </nav>
                <a href="{{ asset('assets/pdf/resume.pdf') }}" 
                   download 
                   class="w-full px-5 py-2.5 bg-[#141414] text-white text-sm font-medium font-sans rounded-[8px] text-center">
                    Download CV
                </a>
            </div>
        </div>

    </div>
</header>