@php
    // Kamu bisa mengganti nilai $useColor menjadi true jika ingin menampilkan versi berwarna secara cepat!
    $useColor = false; 

    $tools = [
        [
            'name' => 'ChatGPT',
            'desktop_pos' => 'left-[22%] top-[8%]',
            'img_gray' => asset('assets/images/tools/chatgpt-gray.svg'),
            'img_color' => asset('assets/images/tools/chatgpt-color.svg'),
            'class' => 'w-[44px] h-[44px]',
        ],
        [
            'name' => 'Photoshop',
            'desktop_pos' => 'left-[65%] top-[8%]',
            'img_gray' => asset('assets/images/tools/photoshop-gray.svg'),
            'img_color' => asset('assets/images/tools/photoshop-color.svg'),
            'class' => 'w-10 h-10',
        ],
        [
            'name' => 'Figma',
            'desktop_pos' => 'left-[42%] top-[34%]',
            'img_gray' => asset('assets/images/tools/figma-gray.svg'),
            'img_color' => asset('assets/images/tools/figma-color.svg'),
            'class' => 'w-[48px] h-[72px]',
        ],
        [
            'name' => 'Canva',
            'desktop_pos' => 'left-[15%] top-[48%]',
            'img_gray' => asset('assets/images/tools/canva-gray.svg'),
            'img_color' => asset('assets/images/tools/canva-color.svg'),
            'class' => 'h-7 w-auto',
        ],
        [
            'name' => 'Claude',
            'desktop_pos' => 'left-[81%] top-[48%]',
            'img_gray' => asset('assets/images/tools/miro-gray.svg'),
            'img_color' => asset('assets/images/tools/miro-color.svg'),
            'class' => 'w-[42px] h-[42px]',
        ],
        [
            'name' => 'Notion',
            'desktop_pos' => 'left-[50%] top-[66%]',
            'img_gray' => asset('assets/images/tools/notion-gray.svg'),
            'img_color' => asset('assets/images/tools/notion-color.svg'),
            'class' => 'w-[44px] h-[46px]',
        ],
        [
            'name' => 'Illustrator',
            'desktop_pos' => 'left-[27%] top-[89%]',
            'img_gray' => asset('assets/images/tools/illustrator-gray.svg'),
            'img_color' => asset('assets/images/tools/illustrator-color.svg'),
            'class' => 'w-8 h-8',
        ],
        [
            'name' => 'Gemini',
            'desktop_pos' => 'left-[65%] top-[88%]',
            'img_gray' => asset('assets/images/tools/gemini-gray.svg'),
            'img_color' => asset('assets/images/tools/gemini-color.svg'),
            'class' => 'w-[48px] h-[48px]',
        ],
    ];
@endphp

<section id="tools" class="w-full py-16 md:py-24 bg-white overflow-hidden">
    <div class="max-w-[1160px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-12 md:gap-16">

        <!-- Section Title -->
        <h2 class="text-2xl md:text-[32px] font-medium text-black text-center font-sans tracking-tight">
            Tools I Work With
        </h2>

        <!-- Desktop Layout (≥ md): Floating -->
        <div class="hidden md:block relative w-full h-[420px] max-w-[1000px] mx-auto">
            @foreach ($tools as $tool)
                <div class="absolute {{ $tool['desktop_pos'] }} -translate-x-1/2 -translate-y-1/2 group transition-transform duration-300 hover:scale-110">
                    <img 
                        src="{{ $useColor ? $tool['img_color'] : $tool['img_gray'] }}" 
                        alt="{{ $tool['name'] }} Icon"
                        class="{{ $tool['class'] }} object-contain transition-opacity duration-300 group-hover:opacity-100"
                        loading="lazy"
                    />
                </div>
            @endforeach
        </div>

        <!-- Mobile Layout (< md) -->
        <div class="grid md:hidden grid-cols-2 sm:grid-cols-4 gap-8 items-center justify-items-center">
            @foreach ($tools as $tool)
                <div class="flex items-center justify-center p-2 transition-transform duration-300 hover:scale-105">
                    <img 
                        src="{{ $useColor ? $tool['img_color'] : $tool['img_gray'] }}" 
                        alt="{{ $tool['name'] }} Icon"
                        class="max-h-12 max-w-[80px] object-contain"
                        loading="lazy"
                    />
                </div>
            @endforeach
        </div>
    </div>
</section>