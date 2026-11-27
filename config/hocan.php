<?php

return [
    'contact' => [
        'email' => env('HOCAN_CONTACT_EMAIL', 'info@hocan.org'),
    ],

    // The admin panel lives at this address. Changing ADMIN_PATH in .env moves
    // it, which removes the easiest guess an attacker can make.
    'admin_path' => env('ADMIN_PATH', 'admin'),

    'projects' => [
        [
            'slug' => 'child-protection-program',
            'title' => 'HOCAN Child Protection Program',
            'summary' => 'Advocacy, community sensitization, legal support, and child safeguarding systems.',
            'body' => 'The Child Protection Program places the safety, dignity, and well-being of every child at the core of HOCAN\'s mission. It educates communities on child protection laws and child rights, supports community outreach through forums and school-based activities, and collaborates with legal institutions, social services, and government agencies so children receive holistic support.',
            'items' => ['Advocacy and community sensitization', 'Public awareness campaigns', 'Court representation and legal aid', 'Policy engagement', 'Referral networks'],
        ],
        [
            'slug' => 'parenting-education-community-outreach',
            'title' => 'Parenting, Education & Community Outreach',
            'summary' => 'Workshops, parenting support, child protection education, and community training.',
            'body' => 'HOCAN empowers children, families, and communities through parenting, education, and outreach programs that create safer environments and stronger support networks.',
            'items' => ['Positive parenting workshops', 'Parenting support groups', 'Parental child protection interventions', 'Children policies and laws', 'Community education and training'],
        ],
        [
            'slug' => 'women-empowerment-program',
            'title' => 'Women Empowerment Program',
            'summary' => 'A professional women empowerment program for socio-economic resilience in Kenya.',
            'body' => 'The Women Empowerment Program addresses the unique challenges faced by women in Kenya and supports their socio-economic status through a comprehensive approach.',
            'items' => ['Capacity building workshops', 'Microfinance and livelihood support', 'Psychosocial support services', 'Legal aid and advocacy', 'Health and wellness programs'],
        ],
        [
            'slug' => 'education-support-for-sgbv-vac-victims',
            'title' => 'Education Support for SGBV/VAC Survivors',
            'summary' => 'Helping survivors return to school, heal, and build a stronger future.',
            'body' => 'HOCAN believes education is a basic human right and a powerful tool for healing, empowerment, and long-term transformation. This program provides access to quality education for children and adolescents who have survived SGBV and Violence Against Children.',
            'items' => ['Restore educational opportunities', 'Provide holistic support', 'Promote safe learning environments', 'Foster long-term success'],
        ],
        [
            'slug' => 'sgbv-vac-awareness-prevention',
            'title' => 'HOCAN SGBV Rescue Centre',
            'summary' => 'A safe space and referral pathway for victims and survivors of SGBV/VAC.',
            'body' => 'HOCAN\'s Sexual and Gender Based Violence and Violence Against Children shelter provides a safe space and referral where victims and survivors are rescued and rehabilitated.',
            'items' => ['Awareness campaigns', 'Rescue operations', 'Shelter and rehabilitation services', 'Legal support', 'Mediation and reintegration', 'Compliance with local and international standards'],
        ],
        [
            'slug' => 'refugee-migrant-support',
            'title' => 'Refugee & Migrant Support',
            'summary' => 'Care and advocacy for displaced girls, children, women, and families.',
            'body' => 'HOCAN supports refugees, asylum seekers, displaced persons, and abused children under refugee care by providing protection, essential services, and opportunities that promote dignity, resilience, inclusion, and self-reliance.',
            'items' => ['Protection referrals', 'Family support', 'Community integration', 'Basic needs coordination'],
        ],
        // [
        //     'slug' => 'the-hocan-research-center',
        //     'title' => 'The HOCAN Research Center',
        //     'summary' => 'Research on SGBV, educational literacy, impact, and community change in Nakuru County.',
        //     'body' => 'The HOCAN Research Center is a dedicated initiative aimed at understanding the intricate facets of Sexual and Gender-Based Violence and educational literacy in Nakuru County.',
        //     'items' => ['SGBV prevalence and incidence', 'Root causes', 'Impact assessment', 'Educational literacy', 'Impact of SGBV on education', 'Community engagement'],
        // ],
       [
    'slug' => 'peacebuilding',
    'title' => 'Peacebuilding Program',
    'summary' => 'HOCAN promotes peaceful, safe, and inclusive communities by preventing violence, protecting children\'s rights, strengthening social cohesion, and fostering national and county government partnerships through dialogue, mediation, civic education, conflict resolution, and community engagement.',
    'body' => 'HOCAN promotes peaceful, safe, and inclusive communities by preventing violence, protecting children\'s rights, strengthening social cohesion, and fostering national and county government partnerships through dialogue, mediation, civic education, conflict resolution, and community engagement.',
    'items' => ['Dialogue and mediation', 'Civic education', 'Conflict resolution', 'Community engagement', 'Protection of children\'s rights', 'Government partnerships'],
],
],
];
