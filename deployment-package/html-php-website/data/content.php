<?php
// Data for Scan Tech Group Website

$headerData = [
    'logo' => 'Scan Tech Group',
    'logoShort' => 'STG',
    'navigation' => [
        ['id' => 1, 'label' => 'Home', 'path' => 'index.php'],
        ['id' => 2, 'label' => 'Services', 'path' => 'services.php', 'hasDropdown' => true],
        ['id' => 3, 'label' => 'About Us', 'path' => 'about.php'],
        ['id' => 4, 'label' => 'Contact', 'path' => 'contact.php']
    ]
];

$heroSlides = [
    [
        'id' => 1,
        'title' => 'LOGISTICS',
        'subtitle' => 'End-to-End Supply Chain Solutions',
        'description' => 'Global logistics excellence with advanced transportation and distribution networks',
        'image' => 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?crop=entropy&cs=srgb&fm=jpg&ixid=M3w3NDk1ODF8MHwxfHNlYXJjaHwxfHxsb2dpc3RpY3N8ZW58MHx8fHwxNzcxNTg2NTM5fDA&ixlib=rb-4.1.0&q=85',
        'link' => 'service-detail.php?slug=logistics'
    ],
    [
        'id' => 2,
        'title' => 'AUTOMOTIVE',
        'subtitle' => 'Comprehensive Automotive Solutions',
        'description' => 'Trading, distribution, and mobility-focused innovations for the automotive industry',
        'image' => 'https://images.pexels.com/photos/164634/pexels-photo-164634.jpeg',
        'link' => 'service-detail.php?slug=automotive'
    ],
    [
        'id' => 3,
        'title' => 'INFORMATION TECHNOLOGY',
        'subtitle' => 'Digital Transformation Partners',
        'description' => 'Advanced IT services, software solutions, and system integration for modern businesses',
        'image' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?crop=entropy&cs=srgb&fm=jpg&ixid=M3w4NjA1Mjh8MHwxfHNlYXJjaHwzfHx0ZWNobm9sb2d5fGVufDB8fHx8MTc3MTYwNTcwM3ww&ixlib=rb-4.1.0&q=85',
        'link' => 'service-detail.php?slug=information-technology'
    ],
    [
        'id' => 4,
        'title' => 'COMMERCIAL TRADING',
        'subtitle' => 'Global Trade Excellence',
        'description' => 'Quality products through trusted international networks and strategic partnerships',
        'image' => 'https://images.pexels.com/photos/534216/pexels-photo-534216.jpeg',
        'link' => 'service-detail.php?slug=commercial-trading'
    ],
    [
        'id' => 5,
        'title' => 'MANAGEMENT SERVICES',
        'subtitle' => 'Strategic Business Solutions',
        'description' => 'Professional consultancy, operational management, and corporate advisory services',
        'image' => 'https://images.unsplash.com/39/lIZrwvbeRuuzqOoWJUEn_Photoaday_CSD%20%281%20of%201%29-5.jpg?crop=entropy&cs=srgb&fm=jpg&ixid=M3w4NjAzMzN8MHwxfHNlYXJjaHwzfHxidXNpbmVzc3xlbnwwfHx8fDE3NzE2MTI3ODN8MA&ixlib=rb-4.1.0&q=85',
        'link' => 'service-detail.php?slug=management-services'
    ],
    [
        'id' => 6,
        'title' => 'INFORMATION MEDIA',
        'subtitle' => 'Creative Marketing Solutions',
        'description' => 'Brand visibility, engagement, and digital growth strategies',
        'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?crop=entropy&cs=srgb&fm=jpg&ixid=M3w4NjA1NTZ8MHwxfHNlYXJjaHwzfHxkaWdpdGFsfGVufDB8fHx8MTc3MTYxMjc5OXww&ixlib=rb-4.1.0&q=85',
        'link' => 'service-detail.php?slug=information-media'
    ]
];

$chairmanMessage = [
    'title' => 'Message From Our Leadership',
    'name' => 'Scan Tech Group Leadership',
    'message' => 'Welcome to Scan Tech Group. For more than 40 years, we have written a unique and enduring history as one of the prominent diversified business groups in the UAE. Today, Scan Tech Group has grown to consist of more than 20 companies with businesses spanning across 8 countries and 4 continents. As we look towards the future, we aspire to expand our global footprint and impact even further, delivering excellence in every sector we serve.',
    'readMoreLink' => 'about.php'
];

$servicesData = [
    [
        'id' => 1,
        'slug' => 'logistics',
        'title' => 'Logistics',
        'shortDescription' => 'End-to-end logistics solutions including supply chain management, transportation, and distribution',
        'fullDescription' => 'Scan Tech Group is strongly established in the Logistics sector, providing comprehensive supply chain management, warehousing, transportation, and global trade support. Our solutions ensure efficiency, reliability, and seamless operations for businesses worldwide.',
        'image' => 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?crop=entropy&cs=srgb&fm=jpg&ixid=M3w3NDk1ODF8MHwxfHNlYXJjaHwxfHxsb2dpc3RpY3N8ZW58MHx8fHwxNzcxNTg2NTM5fDA&ixlib=rb-4.1.0&q=85',
        'features' => [
            'Supply Chain Management',
            'Warehousing Solutions',
            'Transportation & Distribution',
            'Global Trade Support',
            'Customs Clearance',
            'Last-Mile Delivery'
        ],
        'stats' => [
            'experience' => '40+ Years',
            'coverage' => 'Global Network',
            'clients' => '500+ Partners'
        ]
    ],
    [
        'id' => 2,
        'slug' => 'automotive',
        'title' => 'Automotive',
        'shortDescription' => 'Comprehensive automotive solutions from trading and distribution to mobility innovations',
        'fullDescription' => 'Scan Tech Group\'s automotive division provides end-to-end solutions including vehicle trading, distribution, after-sales services, and innovative mobility solutions. We partner with leading automotive brands to deliver quality and reliability.',
        'image' => 'https://images.pexels.com/photos/164634/pexels-photo-164634.jpeg',
        'features' => [
            'Vehicle Trading & Distribution',
            'After-Sales Services',
            'Parts & Accessories',
            'Fleet Management',
            'Mobility Solutions',
            'Automotive Financing'
        ],
        'stats' => [
            'experience' => '15+ Years',
            'brands' => 'Multiple Brands',
            'network' => 'Regional Coverage'
        ]
    ],
    [
        'id' => 3,
        'slug' => 'commercial-trading',
        'title' => 'Commercial Trading',
        'shortDescription' => 'Global sourcing and supply of quality products through trusted international networks',
        'fullDescription' => 'Our commercial trading division connects businesses with quality products from around the world. Through strategic partnerships with international suppliers, we ensure reliable sourcing, competitive pricing, and timely delivery.',
        'image' => 'https://images.pexels.com/photos/534216/pexels-photo-534216.jpeg',
        'features' => [
            'Global Product Sourcing',
            'Import & Export Services',
            'Quality Assurance',
            'Supplier Network Management',
            'Market Intelligence',
            'Trade Financing'
        ],
        'stats' => [
            'experience' => '40+ Years',
            'countries' => '32 Countries',
            'volume' => 'High Volume'
        ]
    ],
    [
        'id' => 4,
        'slug' => 'management-services',
        'title' => 'Management Services',
        'shortDescription' => 'Professional business support including consultancy, operations, and corporate advisory',
        'fullDescription' => 'We provide comprehensive management services to help businesses optimize operations, improve efficiency, and achieve strategic goals. Our expert team delivers tailored solutions across various business functions.',
        'image' => 'https://images.unsplash.com/39/lIZrwvbeRuuzqOoWJUEn_Photoaday_CSD%20%281%20of%201%29-5.jpg?crop=entropy&cs=srgb&fm=jpg&ixid=M3w4NjAzMzN8MHwxfHNlYXJjaHwzfHxidXNpbmVzc3xlbnwwfHx8fDE3NzE2MTI3ODN8MA&ixlib=rb-4.1.0&q=85',
        'features' => [
            'Business Consultancy',
            'Operational Management',
            'Corporate Advisory',
            'Strategic Planning',
            'Process Optimization',
            'Performance Management'
        ],
        'stats' => [
            'experience' => '25+ Years',
            'projects' => '200+ Projects',
            'sectors' => 'Multiple Industries'
        ]
    ],
    [
        'id' => 5,
        'slug' => 'information-media',
        'title' => 'Information Media',
        'shortDescription' => 'Creative media and marketing solutions for brand visibility and digital growth',
        'fullDescription' => 'Our information media division specializes in creating impactful marketing campaigns, digital content, and brand strategies. We help businesses enhance their visibility, engage audiences, and drive growth in the digital age.',
        'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?crop=entropy&cs=srgb&fm=jpg&ixid=M3w4NjA1NTZ8MHwxfHNlYXJjaHwzfHxkaWdpdGFsfGVufDB8fHx8MTc3MTYxMjc5OXww&ixlib=rb-4.1.0&q=85',
        'features' => [
            'Digital Marketing',
            'Content Creation',
            'Brand Strategy',
            'Social Media Management',
            'Creative Design',
            'Campaign Management'
        ],
        'stats' => [
            'experience' => '10+ Years',
            'campaigns' => '500+ Campaigns',
            'reach' => 'Multi-Channel'
        ]
    ],
    [
        'id' => 6,
        'slug' => 'information-technology',
        'title' => 'Information Technology',
        'shortDescription' => 'Advanced IT services including software solutions and digital transformation strategies',
        'fullDescription' => 'Scan Tech Group\'s IT division delivers cutting-edge technology solutions to drive digital transformation. From software development to system integration, we empower businesses with innovative IT infrastructure and solutions.',
        'image' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?crop=entropy&cs=srgb&fm=jpg&ixid=M3w4NjA1Mjh8MHwxfHNlYXJjaHwzfHx0ZWNobm9sb2d5fGVufDB8fHx8MTc3MTYwNTcwM3ww&ixlib=rb-4.1.0&q=85',
        'features' => [
            'Software Development',
            'System Integration',
            'Cloud Solutions',
            'Cybersecurity',
            'IT Consulting',
            'Digital Transformation'
        ],
        'stats' => [
            'experience' => '20+ Years',
            'projects' => '300+ Projects',
            'technologies' => 'Latest Tech'
        ]
    ]
];

$statsData = [
    ['id' => 1, 'value' => '5000', 'suffix' => '+', 'label' => 'EMPLOYEES'],
    ['id' => 2, 'value' => '6', 'suffix' => '', 'label' => 'SECTORS'],
    ['id' => 3, 'value' => '8', 'suffix' => '', 'label' => 'COUNTRIES'],
    ['id' => 4, 'value' => '20', 'suffix' => '+', 'label' => 'COMPANIES']
];

$aboutData = [
    'hero' => [
        'title' => 'About Scan Tech Group',
        'subtitle' => 'Building Excellence Since 1980',
        'description' => 'A legacy of trust, innovation, and strategic growth spanning over four decades',
        'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?crop=entropy&cs=srgb&fm=jpg&ixid=M3w4NjA2MDV8MHwxfHNlYXJjaHwxfHxidXNpbmVzcyUyMGJ1aWxkaW5nfGVufDB8fHx8MTc3MTYxMjc0MXww&ixlib=rb-4.1.0&q=85'
    ],
    'whoWeAre' => [
        'title' => 'Who We Are',
        'content' => 'Scan Tech Group is one of the UAE\'s prominent diversified business groups, built on a legacy of trust, innovation, and strategic growth. A family-owned enterprise with over four decades of experience, we have evolved into a global organization with operations spanning multiple industries and international markets.'
    ],
    'ourJourney' => [
        'title' => 'Our Journey',
        'content' => 'Our success is driven by foresight, adaptability, and strong leadership. From our humble beginnings in 1980 to becoming a diversified conglomerate, we have consistently pursued growth opportunities across sectors and geographies.'
    ],
    'leadership' => [
        'title' => 'Our Leadership & Team',
        'content' => 'Led by experienced industry professionals with deep expertise in strategic planning, mergers & acquisitions, operations, and financial management, supported by a dedicated multinational workforce of nearly 5,000 professionals.'
    ],
    'vision' => [
        'title' => 'Our Vision',
        'content' => 'To be a globally recognized diversified business group delivering excellence, innovation, and long-term value across all sectors we operate in.'
    ],
    'mission' => [
        'title' => 'Our Mission',
        'content' => 'To create sustainable growth through strategic partnerships, operational excellence, and customer-focused solutions.'
    ],
    'values' => [
        ['id' => 1, 'title' => 'Integrity', 'description' => 'We conduct business with the highest ethical standards'],
        ['id' => 2, 'title' => 'Innovation', 'description' => 'We embrace change and seek better ways to serve'],
        ['id' => 3, 'title' => 'Commitment', 'description' => 'We are dedicated to delivering on our promises'],
        ['id' => 4, 'title' => 'Collaboration', 'description' => 'We believe in the power of partnerships'],
        ['id' => 5, 'title' => 'Excellence', 'description' => 'We pursue the highest standards in everything']
    ]
];

$contactData = [
    'title' => 'Get in Touch',
    'subtitle' => 'Let\'s discuss how we can help your business grow',
    'headquarters' => [
        'title' => 'Headquarters',
        'location' => 'Dubai, UAE',
        'address' => 'Business Bay, Dubai, United Arab Emirates'
    ],
    'phone' => '+971 4 XXX XXXX',
    'email' => 'info@scantechgroup.com',
    'workingHours' => 'Sunday - Thursday: 9:00 AM - 6:00 PM'
];

function getServiceBySlug($slug) {
    global $servicesData;
    foreach ($servicesData as $service) {
        if ($service['slug'] === $slug) {
            return $service;
        }
    }
    return null;
}
?>
