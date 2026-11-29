<?php

// Projects for Selected Work and /projects/{slug}. Order here is the order on the page.
// bento = card width, media = card height. Copy lives in lang/*/site.php.
// Nursima: dashboard, POS and inventory only, never the company profile.
// TODO: move Nara-HR into the big slot once it has an image.
return [
    'ecovest' => [
        'name' => 'ECOVEST',
        'image' => 'assets/images/projects/ecovest.webp',
        'live_url' => null,
        'bento' => 'sm:col-span-2 lg:col-span-4',
        'media' => 'lg:h-[440px]',
        'screens' => [],
    ],
    'nara' => [
        'name' => 'Nara-HR',
        'image' => null,
        'live_url' => null,
        'bento' => 'lg:col-span-2',
        'media' => 'lg:h-[440px]',
        'screens' => [],
    ],
    'myskill' => [
        'name' => 'MySkill',
        'image' => 'assets/images/projects/myskill.webp',
        'live_url' => null,
        'bento' => 'lg:col-span-2',
        'media' => 'lg:h-[440px]',
        'screens' => [],
    ],
    'nursima' => [
        'name' => 'Nursima Electric',
        'image' => 'assets/images/projects/nursima-dashboard.webp',
        'position' => 'object-left-top',
        'live_url' => null,
        'bento' => 'lg:col-span-2',
        'media' => 'lg:h-[440px]',
        'screens' => [
            ['label' => 'dashboard', 'image' => 'assets/images/projects/screens/nursima-dashboard.webp'],
            ['label' => 'pos', 'image' => 'assets/images/projects/screens/nursima-pos.webp'],
            ['label' => 'inventory', 'image' => 'assets/images/projects/screens/nursima-persediaan.webp'],
        ],
    ],
    'jejak' => [
        'name' => 'JEJAK',
        'image' => 'assets/images/projects/jejak.webp',
        'live_url' => 'https://jejak-by-raxiemstudio.vercel.app',
        'bento' => 'lg:col-span-2',
        'media' => 'lg:h-[440px]',
        'screens' => [
            // url = live site in an iframe, image = screenshot
            ['label' => 'home', 'url' => 'https://jejak-by-raxiemstudio.vercel.app'],
        ],
    ],
];
