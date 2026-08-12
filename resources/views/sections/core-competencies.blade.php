@php
    $skills = [
        [
            'title' => 'UI Design',
            'description' => 'Designing clean, modern interfaces that are intuitive to use.',
            'icon' => asset('assets/images/core-competencies/ui-design.png'),
            'active' => true,
        ],
        [
            'title' => 'UX Research',
            'description' => 'Conducting lightweight research to understand user needs and uncover real problems.',
            'icon' => asset('assets/images/core-competencies/ux-research.png'),
            'active' => false,
        ],
        [
            'title' => 'Wireframing',
            'description' => 'Structuring page flow and layout before moving into visual design.',
            'icon' => asset('assets/images/core-competencies/wireframing.png'),
            'active' => false,
        ],
        [
            'title' => 'Prototyping',
            'description' => 'Building interactive prototypes to validate ideas and user flow.',
            'icon' => asset('assets/images/core-competencies/prototyping.png'),
            'active' => false,
        ],
        [
            'title' => 'Design System',
            'description' => 'Building consistent, scalable component systems.',
            'icon' => asset('assets/images/core-competencies/design-system.png'),
            'active' => false,
        ],

        [
            'title' => "Responsive Design",
            'description' => "Adapting designs seamlessly across desktop, tablet, and mobile.",
            'icon' => asset('assets/images/core-competencies/responsive-design.png'),
            'active' => false,
        ]
    ];
@endphp

<section id="core-competencies" class="w-full py-12 md:py-16 bg-white">
    <div class="max-w-[1160px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-[42px]">

        <!-- Section Title -->
        <h2 class="text-2xl md:text-[32px] font-medium text-black text-center font-sans tracking-tight">
            Core Competencies
        </h2>

        <!-- Skills Grid Container -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-[36px] items-stretch">
            @foreach ($skills as $skill)
                <article 
                    class="p-5 bg-white rounded-[16px] flex flex-col items-center gap-[28px] transition-all duration-300 {{ $skill['active'] ? 'border border-[#141414] shadow-[0px_2px_5px_rgba(0,0,0,0.10),0px_9px_9px_rgba(0,0,0,0.09),0px_20px_12px_rgba(0,0,0,0.05),0px_36px_14px_rgba(0,0,0,0.01)]' : 'border border-[#B6B6B6] hover:border-[#141414]/50' }}">
                    <!-- Skill Icon -->
                    <div class="w-full max-w-[224px] aspect-square flex items-center justify-center">
                        <img 
                            src="{{ $skill['icon'] }}" 
                            alt="{{ $skill['title'] }} Icon" 
                            class="w-full h-full object-contain"
                            loading="lazy"
                        />
                    </div>

                    <!-- Skill Content -->
                    <div class="w-full flex flex-col gap-[16px] text-left">
                        <h3 class="text-lg md:text-[22px] font-medium leading-snug {{ $skill['active'] ? 'text-black' : 'text-[#B6B6B6]' }}">
                            {{ $skill['title'] }}
                        </h3>
                        <p class="text-xs md:text-[14px] font-normal leading-normal {{ $skill['active'] ? 'text-black' : 'text-[#B6B6B6]' }}">
                            {{ $skill['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>