<?php

/*
| Starting content for the website. The migration copies it into the database once; after that
| it is edited in the dashboard (/admin). The site falls back to this file if the database is
| unavailable, and for any text field added later that has not been saved yet.
|
| Photo paths are relative to public/images.
*/

return [

    'text' => [
        'seo' => [
            'title' => 'Home',
            'description' => 'UniHub Solutions Uganda, software, ICT equipment, installation and training in Kampala. We build it. We supply it. We keep it running.',
        ],
        'hero' => [
            'line_1' => 'Digital access',
            'line_2' => 'for all',
            'button_1' => 'Book a consultation',
            'button_2' => 'Our services',
            'image' => 'web/hero-bg.jpg',
        ],
        'services' => [
            'label' => 'What we do',
            'heading' => 'One partner for all things tech.',
            'audiences' => ['Businesses', 'Schools', 'Organisations', 'Individuals'],
        ],
        'about' => [
            'label' => 'About UniHub',
            'heading' => 'We listen first.',
            'highlight' => 'Then we build.',
            'text' => 'A Kampala team covering the full journey, advice, software, equipment, installation and training.',
            'values' => [
                ['title' => 'Integrity', 'text' => 'Honest advice. Clear expectations.'],
                ['title' => 'Practicality', 'text' => 'Real solutions for real budgets.'],
                ['title' => 'Reliability', 'text' => 'Delivered with care. Supported for the long run.'],
            ],
        ],
        'process' => [
            'label' => 'How we work',
            'heading' => 'Four steps. Zero guesswork.',
            'steps' => [
                ['title' => 'Listen', 'text' => 'We learn how you work.'],
                ['title' => 'Plan', 'text' => 'Honest advice. Clear costs.'],
                ['title' => 'Deliver', 'text' => 'Built and installed with care.'],
                ['title' => 'Support', 'text' => 'We stay after go-live.'],
            ],
        ],
        'diary' => [
            'label' => 'Our product',
            'heading' => 'Less chaos.',
            'highlight' => 'More clarity.',
            'text' => 'My Digital Diary, your money, health, goals and plans in one app.',
            'features' => ['Finance', 'Wellbeing', 'Planning', 'Reminders'],
            'button' => 'Try My Digital Diary',
            'url' => 'https://www.my-digital-diary.com',
            'image' => 'web/digital-diary.jpg',
            'image_alt' => 'A woman using the My Digital Diary app',
        ],
        'products' => [
            'label' => 'Products',
            'heading' => 'Genuine gear.',
            'highlight' => 'Installed right.',
            'button' => 'Request a quote',
        ],
        'faq' => [
            'label' => 'FAQ',
            'heading' => 'You asked.',
            'highlight' => 'We answered.',
        ],
        'contact' => [
            'label' => 'Contact',
            'heading' => 'Got an idea?',
            'highlight' => 'Let’s build it.',
            'phone' => '+256 784 675 790',
            'phone_2' => '+256 704 145 972',
            'whatsapp' => '+256 704 145 972',
            'email' => 'info@unihubug.com',
            'address_1' => 'Plot 90 Kanjokya House',
            'address_2' => 'Kanjokya Street, Kampala',
            'opening_hours' => [
                ['days' => 'Mon – Fri', 'hours' => '8:00am – 6:00pm'],
                ['days' => 'Saturday', 'hours' => '9:00am – 6:00pm'],
                ['days' => 'Sunday', 'hours' => '11:00am – 5:00pm'],
            ],
            'form_heading' => 'Book a consultation',
            'form_text' => 'Pick a time that suits you. We’ll confirm.',
        ],
    ],

    'services' => [
        ['icon' => 'website', 'title' => 'Websites & Web Apps', 'text' => 'Fast, modern and easy to manage.'],
        ['icon' => 'mobile', 'title' => 'Mobile Apps', 'text' => 'Android & iOS apps people enjoy using.'],
        ['icon' => 'database', 'title' => 'Business Systems', 'text' => 'Inventory, sales and invoicing, your way.'],
        ['icon' => 'idea', 'title' => 'IT Consultancy', 'text' => 'Smart advice. No overspending.'],
        ['icon' => 'computer', 'title' => 'Equipment & Licences', 'text' => 'Genuine gear, installed right.'],
        ['icon' => 'training', 'title' => 'Training & Support', 'text' => 'Confident teams. Fast help.'],
        ['icon' => 'network', 'title' => 'Networks & Wi-Fi', 'text' => 'Fast, stable, everywhere.'],
        ['icon' => 'security', 'title' => 'Cybersecurity', 'text' => 'Find the gaps. Close them.'],
        ['icon' => 'cloud', 'title' => 'Cloud & Backup', 'text' => 'Safe, synced, recoverable.'],
    ],

    'products' => [
        ['image' => 'web/computers.jpg', 'title' => 'Computers & Laptops', 'text' => 'For work, school and home.'],
        ['image' => 'web/networking.jpg', 'title' => 'Networking', 'text' => 'Fast, stable connectivity.'],
        ['image' => 'web/printer.jpg', 'title' => 'Printers & Accessories', 'text' => 'Print, scan, keep going.'],
        ['image' => 'web/spare-parts.jpg', 'title' => 'Replacement Parts', 'text' => 'Repair it. Extend its life.'],
        ['image' => 'web/software-licences.jpg', 'title' => 'Software Licences', 'text' => 'Genuine and fully licensed.'],
        ['image' => 'web/power-backup.jpg', 'title' => 'Power & Backup', 'text' => 'Keep working through outages.'],
    ],

    'faqs' => [
        ['question' => 'Not sure what I need. Can you help?', 'answer' => 'Yes! Book a consultation, we’ll listen, then recommend what fits.'],
        ['question' => 'Is your equipment genuine?', 'answer' => 'Always. Genuine hardware and licences, installed by us.'],
        ['question' => 'Do you support after delivery?', 'answer' => 'Yes. Maintenance, fixes and training are part of the job.'],
        ['question' => 'Do you work with schools?', 'answer' => 'Yes, schools, businesses, organisations and individuals.'],
        ['question' => 'How do I get a quote?', 'answer' => 'Message us below, email info@unihubug.com or call +256 784 675 790.'],
        ['question' => 'Where are you?', 'answer' => 'Kanjokya House, Kanjokya Street, Kampala. Open Mon–Fri 8am–6pm, Sat 9am–6pm and Sun 11am–5pm.'],
    ],

];
