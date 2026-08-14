{{-- resources/views/sections/challenge-projects.blade.php --}}
@php
    $projects = [
        [
            'title' => 'Challenge Project 1',
            'image' => asset('assets/images/challenge-projects/project-1.png'),
            'alt' => 'Project Thumbnail 1',
        ],
        [
            'title' => 'Challenge Project 2',
            'image' => asset('assets/images/challenge-projects/project-2.png'),
            'alt' => 'Project Thumbnail 2',
        ],
        [
            'title' => 'Challenge Project 3',
            'image' => asset('assets/images/challenge-projects/project-3.png'),
            'alt' => 'Project Thumbnail 3',
        ],
        [
            'title' => 'Challenge Project 4',
            'image' => asset('assets/images/challenge-projects/project-4.png'),
            'alt' => 'Project Thumbnail 4',
        ],
    ];
@endphp

<section class="w-full max-w-[1160px] mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14 flex flex-col items-center gap-[42px]">
    <!-- Title -->
    <h2 class="w-full text-center text-black text-2xl sm:text-3xl lg:text-[32px] font-medium font-sans leading-tight">
        Challenge & Academic Projects
    </h2>

    <!-- Thumbnails Grid -->
    <div class="w-full grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 justify-items-center">
        @foreach ($projects as $project)
            <div class="w-full max-w-[300px] h-[200px] relative overflow-hidden rounded-[8px] shadow-sm hover:shadow-md transition-all duration-300 group">
                <img 
                    src="{{ $project['image'] }}" 
                    alt="{{ $project['alt'] }}" 
                    class="w-full h-full object-cover rounded-[8px] transition-transform duration-300 group-hover:scale-105"
                    loading="lazy"
                >
            </div>
        @endforeach
    </div>
</section>