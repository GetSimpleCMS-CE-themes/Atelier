<?php
/**
 * Atelier theme configuration
 *
 * One theme, three ready profiles: photographer, architect and restaurant.
 * Change "profile" to switch the whole look and the home page content.
 *
 * Every value below can be overridden in SimplePress -> Theme when the plugin
 * is active. Without the plugin the file works on its own.
 *
 * @package Atelier
 */

return [

    /* ---------------------------------------------------------------- basics */

    // Active profile: photographer | architect | restaurant
    'profile'        => 'photographer',

    // auto follows the profile, or force light / dark
    'color_mode'     => 'auto',

    // classic | centered | overlay
    'nav_style'      => 'overlay',

    // default width: default | wide | narrow
    'container'      => 'default',

    // text in the footer bottom line
    'footer_note'    => 'Independent studio. All photographs are placeholders from Pexels.',

    /* -------------------------------------------------------------- contact */

    // Leave empty to use the values of the active profile below.
    'contact' => [
        'email'   => '',
        'phone'   => '',
        'address' => '',
        'hours'   => '',
        'map'     => '', // Google Maps embed URL, optional
    ],

    'social' => [
        ['label' => 'Instagram', 'url' => 'https://instagram.com/'],
        ['label' => 'Behance', 'url' => 'https://behance.net/'],
    ],

    /* -------------------------------------------------------------- strings */

    'strings' => [
        'skip'        => 'Skip to content',
        'menu'        => 'Menu',
        'close'       => 'Close',
        'all'         => 'All',
        'work'        => 'View work',
        'read_more'   => 'Read more',
        'project'     => 'View project',
        'book'        => 'Book now',
        'light'       => 'Light mode',
        'dark'        => 'Dark mode',
        'back_to_top' => 'Back to top',
        'theme_by'    => 'Atelier theme for GetSimple CMS CE',
        'photos_by'   => 'Demo photos from Pexels',
    ],

    /* -------------------------------------------------------------- profiles */

    'profiles' => [

        /* ------------------------------------------------------ photographer */
        'photographer' => [
            'label' => 'Photographer',

            'brand' => [
                'name'    => 'Mara Lange',
                'tagline' => 'Portrait & wedding photography',
            ],

            'nav_cta' => ['label' => 'Book a session', 'url' => '', 'enabled' => true],

            'theme' => ['mode' => 'dark', 'serif' => true],

            'palette' => [
                'light' => [
                    'bg' => '#f7f5f1', 'surface' => '#efece5', 'ink' => '#171614',
                    'muted' => '#6b665e', 'accent' => '#a9812c', 'accent_ink' => '#ffffff',
                    'line' => '#dcd7cc',
                ],
                'dark' => [
                    'bg' => '#121110', 'surface' => '#1b1a17', 'ink' => '#f3efe6',
                    'muted' => '#a29b8f', 'accent' => '#d4af5a', 'accent_ink' => '#161410',
                    'line' => '#2d2b26',
                ],
            ],

            'contact' => [
                'email'   => 'studio@maralange.example',
                'phone'   => '+48 601 000 000',
                'address' => 'Praga District, Warsaw',
                'hours'   => 'Sessions by appointment',
                'map'     => '',
            ],

            'sections' => [

                ['type' => 'hero', 'variant' => 'split',
                    'eyebrow'  => 'Portrait & wedding photography',
                    'title'    => 'Light that feels like you.',
                    'lead'     => 'Quiet portraits and unhurried wedding stories. Shot in Warsaw, or wherever the light is good.',
                    'image'    => 'images/photo-3.jpg',
                    'meta'     => ['Warsaw, Poland', 'Booking 2026'],
                    'buttons'  => [
                        ['label' => 'See the portfolio', 'url' => '#work', 'style' => 'primary'],
                        ['label' => 'Session guide', 'url' => '#packages', 'style' => 'ghost'],
                    ],
                ],

                ['type' => 'gallery',
                    'title' => 'Selected work',
                    'lead'  => 'Eight frames from recent sessions. Filter by category, click to enlarge.',
                    'filters' => ['Portraits', 'Weddings', 'Editorial'],
                    'items' => [
                        ['image' => 'images/photo-1.jpg', 'title' => 'Nadia, spring light', 'meta' => 'Portrait', 'category' => 'Portraits', 'tall' => true],
                        ['image' => 'images/photo-2.jpg', 'title' => 'Anna & Piotr', 'meta' => 'Wedding, Łazienki', 'category' => 'Weddings'],
                        ['image' => 'images/photo-6.jpg', 'title' => 'Smoke and silk', 'meta' => 'Editorial', 'category' => 'Editorial', 'tall' => true],
                        ['image' => 'images/photo-4.jpg', 'title' => 'Just after the vows', 'meta' => 'Wedding, Masuria', 'category' => 'Weddings'],
                        ['image' => 'images/photo-5.jpg', 'title' => 'First dance', 'meta' => 'Wedding, black and white', 'category' => 'Weddings'],
                        ['image' => 'images/photo-3.jpg', 'title' => 'Self portrait', 'meta' => 'Studio', 'category' => 'Portraits'],
                        ['image' => 'images/photo-7.jpg', 'title' => 'The rings', 'meta' => 'Wedding detail', 'category' => 'Weddings'],
                        ['image' => 'images/photo-8.jpg', 'title' => 'Behind the camera', 'meta' => 'Portrait', 'category' => 'Portraits', 'tall' => true],
                    ],
                ],

                ['type' => 'split',
                    'eyebrow' => 'About',
                    'title'   => 'Twelve years of paying attention.',
                    'text'    => "I photograph people the way they actually are: a little nervous, mostly laughing, never stiff. Sessions are slow on purpose. We talk, we walk, and somewhere in between the good frames happen.\n\nWeddings get the same treatment: no shot lists shouted across the room, just room to breathe and a photographer who knows when to step back.",
                    'image'   => 'images/photo-7.jpg',
                    'rows'    => [
                        ['label' => 'Based in', 'value' => 'Warsaw, Poland'],
                        ['label' => 'Working since', 'value' => '2013'],
                        ['label' => 'Weddings', 'value' => '200+'],
                        ['label' => 'Travel', 'value' => 'Europe and beyond'],
                    ],
                    'link' => ['label' => 'Read the full story', 'url' => '?id=about'],
                ],

                ['type' => 'packages',
                    'title' => 'Sessions and rates',
                    'lead'  => 'Clear prices, no hidden extras. Travel outside Warsaw quoted separately.',
                    'items' => [
                        ['name' => 'Portrait', 'price' => '350 PLN', 'unit' => 'per session',
                            'text' => 'One hour in the studio or outdoors, for one or two people.',
                            'features' => ['60 minutes', 'One location', '12 edited frames', 'Online gallery'],
                        ],
                        ['name' => 'Wedding', 'price' => '2 400 PLN', 'unit' => 'per day', 'featured' => true,
                            'text' => 'A full day of coverage, from the morning preparations to the first dance.',
                            'features' => ['10 hours', 'Two photographers', '350+ edited frames', 'Print-ready files', 'Engagement mini session'],
                        ],
                        ['name' => 'Editorial', 'price' => 'On request', 'unit' => 'day rate',
                            'text' => 'Brand, magazine and product work with a small crew.',
                            'features' => ['Full day', 'Lighting assistant', 'Usage licence', 'Retouching'],
                        ],
                    ],
                ],

                ['type' => 'process',
                    'title' => 'How a session works',
                    'lead'  => 'Four steps, no surprises.',
                    'items' => [
                        ['title' => 'Say hello', 'text' => 'A short call or a coffee. We talk about the mood, the place and what you want to do with the photos.'],
                        ['title' => 'Pick a date', 'text' => 'I hold the date with a 30% deposit. The rest is due a week before the session.'],
                        ['title' => 'Shoot day', 'text' => 'Two hours or ten, it depends on the plan. Bring comfortable shoes and no expectations.'],
                        ['title' => 'Delivery', 'text' => 'A private gallery in two weeks, edited by hand. Prints and albums can be ordered from it.'],
                    ],
                ],

                ['type' => 'quotes',
                    'title' => 'Kind words',
                    'items' => [
                        ['quote' => 'We forgot there was a camera. That is the whole review.', 'name' => 'Anna & Piotr', 'role' => 'Wedding, 2025'],
                        ['quote' => 'The portraits look like me on a good day, not like a stock photo.', 'name' => 'Nadia K.', 'role' => 'Portrait session'],
                        ['quote' => 'Calm, quick to answer, and the gallery arrived early. Rare combination.', 'name' => 'Marta W.', 'role' => 'Brand session'],
                    ],
                ],

                ['type' => 'logos',
                    'title' => 'Published in',
                    'items' => ['FORMAT', 'Nord Journal', 'STUDIO', 'Kwartalnik', 'Paper & Light'],
                ],

                ['type' => 'cta',
                    'title' => 'Let us make something quiet.',
                    'text'  => 'Tell me the date and the place. I answer within one working day.',
                    'label' => 'Check availability',
                    'url'   => '',
                    'image' => 'images/photo-4.jpg',
                ],
            ],
        ],

        /* --------------------------------------------------------- architect */
        'architect' => [
            'label' => 'Architect',

            'brand' => [
                'name'    => 'Forma Atelier',
                'tagline' => 'Architecture & interiors',
            ],

            'nav_cta' => ['label' => 'Start a project', 'url' => '', 'enabled' => true],

            'theme' => ['mode' => 'light', 'serif' => true],

            'palette' => [
                'light' => [
                    'bg' => '#f5f3ef', 'surface' => '#ebe7e0', 'ink' => '#141517',
                    'muted' => '#6b6a66', 'accent' => '#b4552d', 'accent_ink' => '#ffffff',
                    'line' => '#dcd6cc',
                ],
                'dark' => [
                    'bg' => '#151515', 'surface' => '#1e1d1b', 'ink' => '#f2f0ec',
                    'muted' => '#a6a49f', 'accent' => '#d97850', 'accent_ink' => '#161410',
                    'line' => '#2f2e2b',
                ],
            ],

            'contact' => [
                'email'   => 'studio@formaatelier.example',
                'phone'   => '+48 12 000 00 00',
                'address' => '4 Workshop Lane, Kraków',
                'hours'   => 'Mon to Fri, 9:00 - 17:00',
                'map'     => '',
            ],

            'sections' => [

                ['type' => 'hero', 'variant' => 'stack',
                    'eyebrow'  => 'Architecture & interiors',
                    'title'    => 'Buildings that hold a quiet line.',
                    'lead'     => 'A small studio for houses, public spaces and the details that make them last. From the first sketch to the last hinge.',
                    'image'    => 'images/arch-2.jpg',
                    'meta'     => ['Kraków, Poland', 'Est. 2009', '48 built projects'],
                    'buttons'  => [
                        ['label' => 'Selected projects', 'url' => '#work', 'style' => 'primary'],
                        ['label' => 'How we work', 'url' => '#process', 'style' => 'ghost'],
                    ],
                ],

                ['type' => 'stats',
                    'items' => [
                        ['value' => '48', 'label' => 'Built projects'],
                        ['value' => '16', 'label' => 'Years of practice'],
                        ['value' => '9', 'label' => 'People in the studio'],
                        ['value' => '6', 'label' => 'Countries'],
                    ],
                ],

                ['type' => 'projects',
                    'title' => 'Selected projects',
                    'lead'  => 'Houses, interiors and one very patient museum.',
                    'items' => [
                        ['title' => 'House on the Slope', 'meta' => 'Residential · Kraków · 2025', 'image' => 'images/arch-7.jpg', 'url' => '?id=services'],
                        ['title' => 'Glass Atrium', 'meta' => 'Public · Wrocław · 2024', 'image' => 'images/arch-4.jpg', 'url' => '?id=services'],
                        ['title' => 'Concrete Courtyard', 'meta' => 'Residential · Warsaw · 2023', 'image' => 'images/arch-1.jpg', 'url' => '?id=services'],
                        ['title' => 'Long Room', 'meta' => 'Interior · Kraków · 2023', 'image' => 'images/arch-8.jpg', 'url' => '?id=services'],
                    ],
                ],

                ['type' => 'split',
                    'eyebrow' => 'Approach',
                    'title'   => 'Few materials, used properly.',
                    'text'    => "We start with the site, not with a style. Where the sun lands in winter, how the wind comes through the garden, who will carry the shopping in. The plan follows those answers.\n\nThree or four materials, detailed honestly, age better than a dozen clever ones. We show our drawings to the people who will build them, early and often.",
                    'image'   => 'images/arch-5.jpg',
                    'rows'    => [
                        ['label' => 'Scope', 'value' => 'Concept to site supervision'],
                        ['label' => 'Typology', 'value' => 'Houses, interiors, public'],
                        ['label' => 'Team', 'value' => 'Architects, one interior designer'],
                        ['label' => 'Languages', 'value' => 'Polish, English'],
                    ],
                    'link' => ['label' => 'Meet the studio', 'url' => '?id=team'],
                ],

                ['type' => 'process',
                    'title' => 'How we work',
                    'lead'  => 'Four stages, each with a clear deliverable and a fixed fee.',
                    'items' => [
                        ['title' => 'Site and brief', 'text' => 'A walk around the plot, a long conversation, a written brief we both sign.'],
                        ['title' => 'Concept', 'text' => 'Two massing options, one model, one honest cost estimate.'],
                        ['title' => 'Detail', 'text' => 'Construction drawings, material samples, tenders and the boring parts that save money.'],
                        ['title' => 'On site', 'text' => 'Weekly visits until the handover. We answer the phone when the builder calls.'],
                    ],
                ],

                ['type' => 'quotes',
                    'title' => 'Clients',
                    'items' => [
                        ['quote' => 'They saved us from a glass wall we did not need, and the house is better for it.', 'name' => 'Ewa & Tomasz', 'role' => 'House on the Slope'],
                        ['quote' => 'Every drawing arrived when promised. The builder still talks about it.', 'name' => 'Marek Zawadzki', 'role' => 'General contractor'],
                    ],
                ],

                ['type' => 'logos',
                    'title' => 'Recognition',
                    'items' => ['Concrete Award 2024', 'Public Space Prize', 'Brick & Beam 2022', 'Interior Annual'],
                ],

                ['type' => 'cta',
                    'title' => 'Have a plot, or a plan?',
                    'text'  => 'Send the address and a few sentences about what you need. We reply with honest first thoughts.',
                    'label' => 'Talk about a project',
                    'url'   => '',
                    'image' => 'images/arch-3.jpg',
                ],
            ],
        ],

        /* -------------------------------------------------------- restaurant */
        'restaurant' => [
            'label' => 'Restaurant',

            'brand' => [
                'name'    => 'Ember & Rye',
                'tagline' => 'Seasonal kitchen · Warsaw',
            ],

            'nav_cta' => ['label' => 'Book a table', 'url' => '#reserve', 'enabled' => true],

            'theme' => ['mode' => 'light', 'serif' => true],

            'palette' => [
                'light' => [
                    'bg' => '#faf5ec', 'surface' => '#f1e8d6', 'ink' => '#241b14',
                    'muted' => '#7a6a58', 'accent' => '#8a2f24', 'accent_ink' => '#ffffff',
                    'line' => '#e2d6c2',
                ],
                'dark' => [
                    'bg' => '#16110d', 'surface' => '#211913', 'ink' => '#f5ece0',
                    'muted' => '#b09c86', 'accent' => '#d96a4f', 'accent_ink' => '#1b120d',
                    'line' => '#332619',
                ],
            ],

            'contact' => [
                'email'   => 'hello@emberandrye.example',
                'phone'   => '+48 22 000 00 00',
                'address' => '18 Market Square, Warsaw',
                'hours'   => 'Tue to Sun, 12:00 - 22:00',
                'map'     => '',
            ],

            'sections' => [

                ['type' => 'hero', 'variant' => 'plate',
                    'eyebrow'  => 'Seasonal kitchen · Warsaw',
                    'title'    => 'Cooked over fire, served at the long table.',
                    'lead'     => 'A short menu that changes with the market. Bread in the morning, embers in the evening.',
                    'image'    => 'images/food-1.jpg',
                    'meta'     => ['Market Square, Warsaw', 'Walk-ins at the bar'],
                    'buttons'  => [
                        ['label' => 'Book a table', 'url' => '#reserve', 'style' => 'primary'],
                        ['label' => 'See the menu', 'url' => '#menu', 'style' => 'ghost'],
                    ],
                    'badge' => 'Today: 12:00 - 22:00',
                ],

                ['type' => 'menu',
                    'title' => 'The menu',
                    'lead'  => 'Small plates to share, a few large ones for the table. Changes every Tuesday.',
                    'note'  => 'Tasting menu, five courses: 260 PLN. Vegetarian version always available. Please tell us about allergies.',
                    'groups' => [
                        ['name' => 'To start', 'items' => [
                            ['name' => 'Sourdough, smoked butter', 'price' => '18 zł', 'text' => 'Baked here twice a day.', 'tag' => 'V'],
                            ['name' => 'Beef tartare, rye, horseradish', 'price' => '52 zł', 'text' => 'Hand cut, mixed to order.'],
                            ['name' => 'Roasted beetroot, goat curd', 'price' => '38 zł', 'text' => 'Walnuts, honey, thyme.', 'tag' => 'V'],
                            ['name' => 'Oysters, shallot vinegar', 'price' => '16 zł', 'text' => 'Per piece, ask for today’s coast.'],
                        ]],
                        ['name' => 'From the fire', 'items' => [
                            ['name' => 'Dry aged ribeye', 'price' => '138 zł', 'text' => '800 g for two, bone marrow butter.'],
                            ['name' => 'Whole sea bass', 'price' => '96 zł', 'text' => 'Salt crust, lemon, fennel.'],
                            ['name' => 'Ember leeks, hazelnut', 'price' => '44 zł', 'text' => 'Charred and dressed while warm.', 'tag' => 'V'],
                            ['name' => 'Duck breast, sour cherry', 'price' => '84 zł', 'text' => 'Aged fourteen days, served pink.'],
                        ]],
                        ['name' => 'To finish', 'items' => [
                            ['name' => 'Burnt honey custard', 'price' => '28 zł', 'text' => 'Sea salt, rye crumble.', 'tag' => 'V'],
                            ['name' => 'Chocolate, smoked cream', 'price' => '32 zł', 'text' => 'Dark 70%, cocoa nib.', 'tag' => 'V'],
                            ['name' => 'Polish cheese board', 'price' => '46 zł', 'text' => 'Three cheeses, preserves, walnuts.', 'tag' => 'V'],
                        ]],
                    ],
                ],

                ['type' => 'split',
                    'eyebrow' => 'The kitchen',
                    'title'   => 'A menu that follows the market.',
                    'text'    => "We buy small and cook what arrives. On Monday that might be young beetroot from a farm an hour south of Warsaw; by Friday it is gone.\n\nThe fire does most of the work. Everything else is salt, time and a little butter. The room seats forty, the kitchen has six, and the menu fits on one page on purpose.",
                    'image'   => 'images/food-5.jpg',
                    'rows'    => [
                        ['label' => 'Head chef', 'value' => 'Jan Kowal'],
                        ['label' => 'Kitchen', 'value' => 'Open fire, no gas'],
                        ['label' => 'Seats', 'value' => '40 inside, 12 on the terrace'],
                        ['label' => 'Suppliers', 'value' => 'Six farms, two fishermen'],
                    ],
                    'link' => ['label' => 'Read our story', 'url' => '?id=about'],
                ],

                ['type' => 'gallery',
                    'title' => 'The room',
                    'lead'  => 'Warm light, long tables, a bar for one.',
                    'filters' => ['Room', 'Plates'],
                    'items' => [
                        ['image' => 'images/food-3.jpg', 'title' => 'The entrance', 'meta' => 'Evening service', 'category' => 'Room'],
                        ['image' => 'images/food-4.jpg', 'title' => 'First plates', 'meta' => 'Lunch', 'category' => 'Plates', 'tall' => true],
                        ['image' => 'images/food-2.jpg', 'title' => 'The long table', 'meta' => 'Back room', 'category' => 'Room'],
                        ['image' => 'images/food-6.jpg', 'title' => 'Ribeye, bone marrow', 'meta' => 'From the fire', 'category' => 'Plates'],
                        ['image' => 'images/food-7.jpg', 'title' => 'Market vegetables', 'meta' => 'Tuesday menu', 'category' => 'Plates', 'tall' => true],
                        ['image' => 'images/food-8.jpg', 'title' => 'Before service', 'meta' => 'Six o’clock', 'category' => 'Room'],
                    ],
                ],

                ['type' => 'hours',
                    'title' => 'Find us',
                    'address' => '18 Market Square, Warsaw',
                    'phone' => '+48 22 000 00 00',
                    'email' => 'hello@emberandrye.example',
                    'rows' => [
                        ['label' => 'Monday', 'value' => 'Closed'],
                        ['label' => 'Tuesday - Thursday', 'value' => '12:00 - 22:00'],
                        ['label' => 'Friday - Saturday', 'value' => '12:00 - 23:00'],
                        ['label' => 'Sunday', 'value' => '12:00 - 21:00'],
                    ],
                    'note' => 'Tables of six or more, please call. The terrace is open in summer, weather permitting.',
                    'image' => 'images/food-2.jpg',
                    'anchor' => 'reserve',
                    'cta' => ['label' => 'Call to reserve', 'url' => 'tel:+48220000000'],
                ],

                ['type' => 'quotes',
                    'title' => 'Guests',
                    'items' => [
                        ['quote' => 'The kind of place you plan the week around. Order the leeks.', 'name' => 'Gazeta Weekend', 'role' => 'Review, 2025'],
                        ['quote' => 'We came for one course and stayed three hours.', 'name' => 'Ola and Michał', 'role' => 'Anniversary dinner'],
                        ['quote' => 'Best bread in the city, and I will argue about it.', 'name' => 'Piotr N.', 'role' => 'Regular since 2022'],
                    ],
                ],

                ['type' => 'logos',
                    'title' => 'Mentioned in',
                    'items' => ['Kuchnia', 'Weekend', 'Food & Form', 'City Guide', 'Slow Table'],
                ],

                ['type' => 'cta',
                    'title' => 'A table is waiting.',
                    'text'  => 'Book online, or call between 10:00 and 22:00. Walk-ins welcome at the bar.',
                    'label' => 'Book a table',
                    'url'   => '#reserve',
                    'image' => 'images/food-1.jpg',
                ],
            ],
        ],
    ],
];
