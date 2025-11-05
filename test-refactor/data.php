<?php
// data.php - Static data arrays for sections

$sections = [
    'menu_services' => [
        'id'    => 'menu_services',
        'title' => 'Diensten',
        'items' => [
            ['id'=>'service_1','title'=>'Technische Infrastructuur','slug'=>'technische-infrastructuur','summary'=>'Opzetten en beheren van netwerken, servers en IT-infrastructuur on-premises en in de cloud.','tags'=>['Infrastructure','On-Prem','Cloud'],'icon'=>'🖥️','date'=>'2025-01-01'],
            ['id'=>'service_2','title'=>'Cloud & Virtualisatie','slug'=>'cloud-virtualisatie','summary'=>'Expertise in VMware, Citrix en Microsoft cloud-oplossingen voor optimale flexibiliteit en schaalbaarheid.','tags'=>['Cloud','VMware','Citrix'],'icon'=>'☁️','date'=>'2025-01-02'],
            ['id'=>'service_3','title'=>'Netwerk & Beveiliging','slug'=>'netwerk-beveiliging','summary'=>'Veilige netwerkconfiguraties met focus op bescherming tegen bedreigingen en optimale prestaties.','tags'=>['Network','Security'],'icon'=>'🔒','date'=>'2025-01-03'],
            ['id'=>'service_4','title'=>'IT Ondersteuning','slug'=>'it-ondersteuning','summary'=>'Snelle en betrouwbare ondersteuning voor al uw IT-problemen en technische vraagstukken.','tags'=>['Support','Helpdesk'],'icon'=>'🛠️','date'=>'2025-01-04'],
            ['id'=>'service_5','title'=>'Systeembeheer','slug'=>'systeembeheer','summary'=>'Proactief beheer van uw IT-omgeving voor continue beschikbaarheid en optimale performance.','tags'=>['Systems','Monitoring'],'icon'=>'📊','date'=>'2025-01-05'],
            ['id'=>'service_6','title'=>'IT Advies','slug'=>'it-advies','summary'=>'Strategisch advies om uw IT-infrastructuur toekomstbestendig en efficiënt te maken.','tags'=>['Consulting','Strategy'],'icon'=>'💡','date'=>'2025-01-06'],
        ]
    ],
    'menu_projects' => [
        'id'    => 'menu_projects',
        'title' => 'Projecten & Expertise',
        'items' => [
            ['id'=>'project_1','title'=>'Enterprise Infrastructuur','slug'=>'enterprise-infrastructuur','summary'=>'Implementatie van enterprise-grade netwerk- en serverinfrastructuur voor middelgrote organisaties met focus op schaalbaarheid en betrouwbaarheid.','tags'=>['Enterprise','Network','Server'],'icon'=>'🏢','date'=>'2025-02-01'],
            ['id'=>'project_2','title'=>'Cloud Migraties','slug'=>'cloud-migraties','summary'=>'Begeleiding bij migratie naar Microsoft Azure en AWS, inclusief hybride cloud-oplossingen met VMware vSphere.','tags'=>['Cloud','Migration','Azure','AWS'],'icon'=>'☁️','date'=>'2025-02-02'],
            ['id'=>'project_3','title'=>'Virtualisatie Platforms','slug'=>'virtualisatie-platforms','summary'=>'Implementatie van Citrix XenServer en VMware vSphere omgevingen voor geoptimaliseerde resource-allocatie en disaster recovery.','tags'=>['VMware','Citrix','Virtualization'],'icon'=>'🖥️','date'=>'2025-02-03'],
            ['id'=>'project_4','title'=>'Security & Compliance','slug'=>'security-compliance','summary'=>'Implementatie van beveiligingsoplossingen conform ISO 27001 en AVG-richtlijnen, inclusief netwerksegmentatie en access controls.','tags'=>['Security','Compliance','ISO27001'],'icon'=>'🔒','date'=>'2025-02-04'],
            ['id'=>'project_5','title'=>'Monitoring & Management','slug'=>'monitoring-management','summary'=>'Opzetten van proactieve monitoring systemen met Ivanti en Microsoft SCCM voor optimale systeemprestaties en preventief onderhoud.','tags'=>['Monitoring','Management'],'icon'=>'📊','date'=>'2025-02-05'],
            ['id'=>'project_6','title'=>'Technologie Advies','slug'=>'technologie-advies','summary'=>'Strategische IT-roadmaps en architectuuradvies voor digitale transformatie, met focus op moderne technologieën en best practices.','tags'=>['Consulting','Strategy','Tech'],'icon'=>'💡','date'=>'2025-02-06'],
        ]
    ],
    'menu_blog' => [
        'id'    => 'menu_blog',
        'title' => 'Blog: Inzichten & Trends',
        'items' => [
            [
                'id'      => 'blog_article_1',
                'title'   => 'Netwerk Virtualisatie Trends 2025',
                'slug'    => 'netwerk-virtualisatie-trends-2025',
                'summary' => 'Een diepgaande analyse van SDN en hoe deze technologieën bedrijfsnetwerken transformeren.',
                'content' => 'Een diepgaande analyse van SDN en hoe deze technologieën bedrijfsnetwerken transformeren.',
                'tags'    => ['Network', 'SDN', 'Trends'],
                'date'    => '2025-03-01',
            ],
        ]
    ]
];
