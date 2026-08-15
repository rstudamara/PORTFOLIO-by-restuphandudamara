{{-- resources/views/sections/selected-work.blade.php --}}
<section id="selected-work" class="w-full max-w-[1161px] mx-auto px-4 py-12 font-sans scroll-mt-20">
    
    <!-- Section Title -->
    <h2 class="text-black text-3xl md:text-[32px] font-medium leading-none tracking-tight mb-8">
        Selected Work
    </h2>

    <!-- Responsive Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Left Large Card: NARA -->
        <a href="{{ Route::has('projects.nara') ? route('projects.nara') : '#' }}" 
           class="group relative w-full h-[500px] lg:h-[774px] overflow-hidden rounded-xl block transform transition-transform duration-500 hover:-translate-y-1 hover:shadow-2xl">
            <!-- Background Image -->
            <img 
                src="https://placehold.co/600x800/1e293b/FFF?text=NARA" 
                alt="NARA Project" 
                class="w-full h-full object-cover rounded-xl transition-transform duration-700 ease-out group-hover:scale-110"
            />
            
            <!-- Dark Overlay -->
            <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors duration-500 rounded-xl"></div>
            
            <!-- Card Content -->
            <div class="absolute bottom-0 left-0 p-8 text-white z-10 transition-transform duration-500 group-hover:-translate-y-2">
                <h3 class="text-2xl font-bold tracking-wide">NARA</h3>
                <p class="text-sm text-gray-200 mt-2 opacity-90">Featured Case Study</p>
            </div>
        </a>

        <!-- Right Column Stack (ECOVEST & MySkill) -->
        <div class="flex flex-col gap-6 h-full">
            
            <!-- Right Top Card: ECOVEST -->
            <a href="{{ Route::has('projects.ecovest') ? route('projects.ecovest') : '#' }}" 
               class="group relative w-full h-[240px] lg:h-[375px] overflow-hidden rounded-xl block transform transition-transform duration-500 hover:-translate-y-1 hover:shadow-2xl">
                <!-- Background Image -->
                <img 
                    src="{{ asset('assets/images/projects/ecovest.jpg') }}" 
                    alt="ECOVEST Project" 
                    class="w-full h-full object-cover rounded-xl transition-transform duration-700 ease-out group-hover:scale-110"
                />
                
                <!-- Dark Overlay -->
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors duration-500 rounded-xl"></div>
                
                <!-- Card Content -->
                <div class="absolute bottom-0 left-0 p-6 text-white z-10 transition-transform duration-500 group-hover:-translate-y-2">
                    <h3 class="text-xl font-bold tracking-wide">ECOVEST</h3>
                    <p class="text-xs text-gray-200 mt-1 opacity-90">Sustainability Platform</p>
                </div>
            </a>

            <!-- Right Bottom Card: MySkill -->
            <a href="{{ Route::has('projects.myskill') ? route('projects.myskill') : '#' }}" 
               class="group relative w-full h-[240px] lg:h-[375px] overflow-hidden rounded-xl block transform transition-transform duration-500 hover:-translate-y-1 hover:shadow-2xl">
                <!-- Background Image -->
                <img 
                    src="{{ asset('assets/images/projects/myskill.png') }}" 
                    alt="MySkill Project" 
                    class="w-full h-full object-cover rounded-xl transition-transform duration-700 ease-out group-hover:scale-110"
                />
                
                <!-- Dark Overlay -->
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors duration-500 rounded-xl"></div>
                
                <!-- Card Content -->
                <div class="absolute bottom-0 left-0 p-6 text-white z-10 transition-transform duration-500 group-hover:-translate-y-2">
                    <h3 class="text-xl font-bold tracking-wide">MySkill</h3>
                    <p class="text-xs text-gray-200 mt-1 opacity-90">EdTech Platform</p>
                </div>
            </a>

        </div>

    </div>
</section>