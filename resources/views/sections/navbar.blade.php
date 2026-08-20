{{-- resources/views/sections/navbar.blade.php --}}
{{-- Header spacer --}}
<div class="h-16 w-full">
    <header x-data="navbarScroll()" 
            x-init="initScroll()"
            :class="{
                '-translate-y-full': hidden,
                'translate-y-0': !hidden,
                'shadow-[0_4px_20px_rgba(0,0,0,0.05)]': scrolled,
                'shadow-none border-b-0': !scrolled
            }"
            id="main-navbar"
            class="w-full bg-white fixed top-0 left-0 z-50 border-none outline-none transition-transform duration-300 ease-out navbar-entrance">
        <div class="max-w-[1440px] mx-auto h-16 px-6 sm:px-12 lg:px-[140px] flex justify-between items-center">
            
            <!-- Logo -->
            <div class="flex-1 flex justify-start">
                <a href="{{ route('home') }}" class="text-[#141414] text-xl font-bold font-['Geist'] tracking-tight">
                    Raxiem
                </a>
            </div>

            <!-- Nav Desktop -->
            <nav class="hidden lg:flex items-center justify-center">
                <ul class="flex items-center space-x-8 lg:space-x-12">
                    <li>
                        <a href="{{ route('about') }}" 
                           class="text-sm font-medium font-sans transition-colors duration-200 {{ request()->routeIs('about') ? 'text-[#141414]' : 'text-[#737373] hover:text-[#141414]' }}">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->is('/') ? '#selected-work' : route('home') . '#selected-work' }}" 
                           :class="activeSection === 'selected-work' ? 'text-[#141414]' : 'text-[#737373] hover:text-[#141414]'"
                           class="text-sm font-medium font-sans transition-colors duration-200">
                            Work
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->is('/') ? '#contact' : route('home') . '#contact' }}" 
                           :class="activeSection === 'contact' ? 'text-[#141414]' : 'text-[#737373] hover:text-[#141414]'"
                           class="text-sm font-medium font-sans transition-colors duration-200">
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- CTA Desktop -->
            <div class="hidden lg:flex flex-1 justify-end items-center">
                <a href="{{ asset('assets/pdf/resume.pdf') }}" 
                   target="_blank"
                   rel="noopener noreferrer"
                   class="px-5 py-[10px] bg-[#141414] text-white text-sm font-medium font-sans rounded-[8px] hover:bg-[#2a2a2a] hover:shadow-md transition-all duration-300 inline-flex justify-center items-center">
                    Download CV
                </a>
            </div>

            <!-- Toggle Mobile -->
            <div class="flex items-center lg:hidden">
                <button @click="open = !open" 
                        id="mobile-menu-btn"
                        type="button" 
                        aria-label="Toggle navigation" 
                        class="text-[#141414] focus:outline-none p-2 rounded-md hover:bg-gray-100 transition-colors">
                    <svg x-show="!open" id="icon-hamburger" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="open" x-cloak id="icon-close" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

        </div>

        <!-- Mobile Menu -->
        <div x-show="open" 
             x-cloak
             id="mobile-dropdown"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 -translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-3"
             @click.away="open = false" 
             class="lg:hidden absolute top-16 left-0 w-full bg-white shadow-xl border-b border-gray-100 px-6 py-6 flex flex-col gap-5 z-50">
            <nav>
                <ul class="flex flex-col space-y-4">
                    <li>
                        <a href="{{ route('about') }}" 
                           @click="open = false" 
                           class="mobile-nav-link block text-base font-medium font-sans transition-colors {{ request()->routeIs('about') ? 'text-[#141414]' : 'text-[#737373] hover:text-[#141414]' }}">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->is('/') ? '#selected-work' : route('home') . '#selected-work' }}" 
                           @click="open = false" 
                           :class="activeSection === 'selected-work' ? 'text-[#141414]' : 'text-[#737373] hover:text-[#141414]'"
                           class="mobile-nav-link block text-base font-medium font-sans transition-colors">
                            Work
                        </a>
                    </li>
                    <li>
                        <a href="{{ request()->is('/') ? '#contact' : route('home') . '#contact' }}" 
                           @click="open = false" 
                           :class="activeSection === 'contact' ? 'text-[#141414]' : 'text-[#737373] hover:text-[#141414]'"
                           class="mobile-nav-link block text-base font-medium font-sans transition-colors">
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>

            <a href="{{ asset('assets/pdf/resume.pdf') }}" 
               target="_blank"
               rel="noopener noreferrer"
               @click="open = false"
               class="w-full px-5 py-2.5 bg-[#141414] text-white text-sm font-medium font-sans rounded-[8px] text-center transition-opacity hover:opacity-90">
                Download CV
            </a>
        </div>
    </header>
</div>

{{-- Navbar Page Load Animation --}}
<style>
    @keyframes navbarSlideDown {
        from {
            opacity: 0;
            transform: translateY(-100%);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .navbar-entrance {
        animation: navbarSlideDown 1600ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
        will-change: transform, opacity;
    }

    @media (prefers-reduced-motion: reduce) {
        .navbar-entrance {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>

{{-- Navbar Scroll & Observer --}}
<script>
    function navbarScroll() {
        return {
            open: false,
            hidden: false,
            scrolled: false,
            lastScrollTop: 0,
            activeSection: '',
            initScroll() {
                window.addEventListener('scroll', () => {
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                    this.scrolled = scrollTop > 10;

                    if (this.open || scrollTop < 0) return;

                    if (scrollTop > this.lastScrollTop && scrollTop > 80) {
                        this.hidden = true;
                    } else if (scrollTop < this.lastScrollTop) {
                        this.hidden = false;
                    }

                    this.lastScrollTop = scrollTop;
                });

                if (window.location.pathname === '/' || window.location.pathname === '') {
                    const observerOptions = {
                        root: null,
                        rootMargin: '-20% 0px -40% 0px',
                        threshold: 0.2
                    };

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                this.activeSection = entry.target.id;
                            }
                        });
                    }, observerOptions);

                    const workSec = document.getElementById('selected-work');
                    const contactSec = document.getElementById('contact');

                    if (workSec) observer.observe(workSec);
                    if (contactSec) observer.observe(contactSec);
                }
            }
        }
    }
</script>