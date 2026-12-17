<?php

/*
| Site content shared across pages (Home, Services, Contact, Footer).
| Edit here once and every page updates. Keep it short and punchy.
*/

return [

    // Where website requests are emailed
    'inbox' => env('SITE_INBOX', 'info@unihubug.com'),

    // Choices in the booking form. The page's data-topic links must use these exact names.
    'topics' => [
        'Not sure yet',
        'Software Development',
        'IT Consultancy',
        'Hardware & Equipment',
        'Installation & Maintenance',
        'Training & Support',
        'Networks & Wi-Fi',
        'Cybersecurity',
        'Cloud & Backup',
        'ICT products / quote',
        'My Digital Diary',
    ],

    'services' => [
        [
            'id' => 'software-development',
            'title' => 'Software Development',
            'summary' => 'Websites, apps and systems, built around how you work.',
            'items' => ['Business websites', 'Web & mobile apps', 'Inventory & sales systems', 'Upgrades & integrations'],
        ],
        [
            'id' => 'it-consultancy',
            'title' => 'IT Consultancy',
            'summary' => 'Smart planning. Honest advice. No overspending.',
            'items' => ['Technology roadmaps', 'System assessments', 'Procurement advice', 'Digital transformation'],
        ],
        [
            'id' => 'hardware-equipment',
            'title' => 'Hardware & Equipment',
            'summary' => 'Genuine gear and licences, sourced, set up, supported.',
            'items' => ['Computers & laptops', 'Networking', 'Printers & accessories', 'Power backup & licences'],
        ],
        [
            'id' => 'software-installation',
            'title' => 'Installation & Maintenance',
            'summary' => 'Set up right. Kept running.',
            'items' => ['Software setup', 'Office networks', 'Upgrades & fixes', 'Ongoing maintenance'],
        ],
        [
            'id' => 'training-support',
            'title' => 'Training & Support',
            'summary' => 'Confident teams. Fast help when you need it.',
            'items' => ['Staff ICT training', 'New-system onboarding', 'Technical assistance', 'Follow-up support'],
        ],
    ],

];
