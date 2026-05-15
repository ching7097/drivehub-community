<?php

declare(strict_types=1);

/**
 * Scalable SEO + internal linking: brand silos and topic silos.
 * vehicle_aliases: values matched against posts.vehicle_brand (case-insensitive).
 * title_tokens: extra OR matches on LOWER(title) for untagged threads (bounded list).
 *
 * @return array{brands: array<string, array<string, mixed>>, topics: array<string, array<string, mixed>>}
 */
return [
    'brands' => [
        'bmw' => [
            'label' => 'BMW',
            'seo_title' => 'BMW 커뮤니티 — HOT·토론·정비·시세',
            'seo_description' => 'BMW owner threads: M, 5 Series, iX, service quotes, dashcam clips, and long-term ownership notes in one hub.',
            'intro' => 'BMW-tagged posts and title hits (5 Series, iX, M…) surface HOT-first and cross-link imported, domestic, and EV boards for SEO depth.',
            'vehicle_aliases' => ['bmw', 'BMW', 'Bmw', '비엠', '비엠더블유'],
            'title_tokens' => ['bmw', '비엠', '5시리즈', '3시리즈', 'm3', 'm4', 'm5', 'ix', 'i4', 'x5', 'x3'],
        ],
        'mercedes-benz' => [
            'label' => 'Mercedes-Benz',
            'seo_title' => '메르세데스·벤츠 커뮤니티 — HOT 스레드 허브',
            'seo_description' => 'E/S class, AMG, EQ, AAS/warranty, and service quote comparisons for Mercedes owners.',
            'intro' => 'Collects Benz-tagged threads via vehicle_brand and title tokens. Cross-links the imported-car board.',
            'vehicle_aliases' => ['mercedes', 'Mercedes', 'benz', 'Benz', 'Mercedes-Benz', '메르세데스', '벤츠', 'Mercedes Benz'],
            'title_tokens' => ['벤츠', 'benz', 'mercedes', 'e클래스', 's클래스', 'amg', 'eqe', 'eqs'],
        ],
        'tesla' => [
            'label' => 'Tesla',
            'seo_title' => '테슬라 커뮤니티 — 충전·전비·Autopilot 노트',
            'seo_description' => 'Supercharger queues, winter range, FSD/insurance, resale—Tesla-specific owner threads, HOT-first.',
            'intro' => 'EV and imported boards intersect heavily here. Extend internal links via charging, deals, and dashcam topics.',
            'vehicle_aliases' => ['tesla', 'Tesla', 'TESLA', '테슬라'],
            'title_tokens' => ['tesla', '테슬라', 'model 3', 'model y', 'model s', 'cyber', '슈퍼차저'],
        ],
        'hyundai' => [
            'label' => 'Hyundai',
            'seo_title' => '현대차 커뮤니티 — 국산·정비·딜',
            'seo_description' => 'Ioniq, Palisade, N Line, warranty/recall, and financing threads for Hyundai owners.',
            'intro' => 'Pairs naturally with domestic, maintenance, and deals boards for crawl paths.',
            'vehicle_aliases' => ['hyundai', 'Hyundai', 'HYUNDAI', '현대', '현대차'],
            'title_tokens' => ['현대', 'hyundai', '아이오닉', 'ionic', '팰리', '투싼', '쏘나타', '그랜저', 'n라인'],
        ],
        'genesis' => [
            'label' => 'Genesis',
            'seo_title' => '제네시스 커뮤니티 — G80·GV70 vs 수입',
            'seo_description' => 'Design, refinement, service, and BMW 5 Series cross-shop threads—curated in one hub.',
            'intro' => 'Premium domestic lane with strong ties to imported and review boards.',
            'vehicle_aliases' => ['genesis', 'Genesis', 'GENESIS', '제네시스'],
            'title_tokens' => ['제네시스', 'genesis', 'g80', 'gv80', 'gv70', 'g90'],
        ],
        'kia' => [
            'label' => 'Kia',
            'seo_title' => '기아 커뮤니티 — EV6·쏘렌토·딜',
            'seo_description' => 'Kia EV, hybrid, deals, used, and maintenance cost threads—HOT sorted.',
            'intro' => 'Shares domestic-lane traffic with Hyundai while keeping brand-specific tokens.',
            'vehicle_aliases' => ['kia', 'Kia', 'KIA', '기아', '기아차'],
            'title_tokens' => ['기아', 'kia', 'ev6', 'ev9', '쏘렌토', '스포티지', 'k8'],
        ],
        'audi' => [
            'label' => 'Audi',
            'seo_title' => '아우디 커뮤니티 — Quattro·정비·중고',
            'seo_description' => 'A4/A6/Q5, S/RS, oil use, service quotes, and realistic ownership costs.',
            'intro' => 'Import board + BMW/Benz comparison keywords show up often in titles.',
            'vehicle_aliases' => ['audi', 'Audi', 'AUDI', '아우디'],
            'title_tokens' => ['audi', '아우디', 'a4', 'a6', 'q5', 'q7', 'rs', '콰트로'],
        ],
        'porsche' => [
            'label' => 'Porsche',
            'seo_title' => '포르쉐 커뮤니티 — 911·타이칸·옵션',
            'seo_description' => '911, Cayenne, Taycan, options, residuals, and service planning threads.',
            'intro' => 'Premium import hub that ties into reviews and maintenance boards.',
            'vehicle_aliases' => ['porsche', 'Porsche', 'PORSCHE', '포르쉐'],
            'title_tokens' => ['porsche', '포르쉐', '911', '카이엔', '타이칸', '718'],
        ],
        'lexus' => [
            'label' => 'Lexus',
            'seo_title' => '렉서스 커뮤니티 — 내구·하이브리드·중고',
            'seo_description' => 'ES, RX, hybrid durability, post-warranty service, and Genesis cross-shops.',
            'intro' => 'Useful cross-links from import and review categories.',
            'vehicle_aliases' => ['lexus', 'Lexus', 'LEXUS', '렉서스'],
            'title_tokens' => ['lexus', '렉서스', 'es', 'rx', 'nx', 'lx'],
        ],
    ],
    'topics' => [
        'dashcam-justice' => [
            'label' => '블박·사고·과실',
            'seo_title' => 'Dashcam & fault threads — curated hub',
            'seo_description' => 'Angles, fault split, insurance, and plate readability—practical road footage discussions.',
            'intro' => 'Accident/dashcam category threads, HOT and recent-activity sorted. Bridge to insurance and used topics.',
            'category_slugs' => ['car-accidents-dashcam'],
        ],
        'ev-charging-wars' => [
            'label' => 'EV · Charging',
            'seo_title' => 'EV fast-charging queues & etiquette — thread hub',
            'seo_description' => 'Efficiency logs, winter range, queue etiquette, Tesla vs domestic EV owner experiences.',
            'intro' => 'Anchor the EV board and radiate internal links to deals and dashcam topics.',
            'category_slugs' => ['electric-vehicles'],
        ],
        'used-scams-deals' => [
            'label' => '중고·사기·딜',
            'seo_title' => '중고차 사기·딜·견적 — 스레드 허브',
            'seo_description' => '급매 문자, 허위 매물, 딜러 vs 개인, 딜/보험까지 한 레인.',
            'intro' => '중고·질문·딜 카테고리를 묶어 검색 의도가 비슷한 트래픽을 모읍니다.',
            'category_slugs' => ['used-cars', 'questions', 'deals-hot-deals'],
        ],
        'insurance-rage' => [
            'label' => '보험·클레임',
            'seo_title' => '자동차 보험·사고처리 허브',
            'seo_description' => 'Adjuster calls, premium changes, liability, and dashcam-linked claims.',
            'intro' => '질문·일반·블박 판에서 보험 키워드가 많이 붙는 영역입니다.',
            'category_slugs' => ['questions', 'general-discussion', 'car-accidents-dashcam'],
        ],
        'maintenance-costs' => [
            'label' => '정비·비용 리포트',
            'seo_title' => '정비 견적·DIY·리콜 — 비용 스레드 허브',
            'seo_description' => '정비 영수증, 부품값, 딜러 vs 전문점, 리뷰와 연결.',
            'intro' => '정비·리뷰 판을 중심으로 장기 SEO에 유리한 “비용” 키워드를 모읍니다.',
            'category_slugs' => ['car-maintenance', 'car-reviews'],
        ],
        'fuel-economy-flex' => [
            'label' => '연비·전비 flex',
            'seo_title' => 'Fuel & EV efficiency — owner measurement hub',
            'seo_description' => 'ICE/hybrid/EV figures, winter heater trade-offs, and realistic MPG/kWh logs.',
            'intro' => 'EV·리뷰·일반 토론에서 연비 관련 제목을 끌어모읍니다.',
            'category_slugs' => ['electric-vehicles', 'car-reviews', 'general-discussion'],
        ],
        'tire-oil-tech' => [
            'label' => '타이어·오일·소모품',
            'seo_title' => '타이어·오일·브레이크 — 정비 토론 허브',
            'seo_description' => 'Size changes, noise, seasonal swaps, and dealer vs indie install notes.',
            'intro' => '정비·딜 판을 묶어 소모품 검색 트래픽을 받습니다.',
            'category_slugs' => ['car-maintenance', 'deals-hot-deals'],
        ],
        'brand-war-zone' => [
            'label' => 'Brand compare',
            'seo_title' => 'Domestic vs import vs EV — comparison hub',
            'seo_description' => 'Cross-shop threads: Genesis vs German trio, Tesla vs Korean EVs—keep it evidence-led.',
            'intro' => '국산·수입·EV 카테고리를 한 허브에서 교차 노출합니다.',
            'category_slugs' => ['domestic-cars', 'imported-cars', 'electric-vehicles'],
        ],
        'luxury-flex' => [
            'label' => '럭셔리·플렉스',
            'seo_title' => '럭셔리·출퇴근 플렉스 — 커뮤니티 허브',
            'seo_description' => 'Luxury dailies, commute garage shots, and lighthearted flex—still car-focused.',
            'intro' => '수입·리뷰·유머를 묶어 체류형 트래픽을 유도합니다.',
            'category_slugs' => ['imported-cars', 'car-reviews', 'humor-memes'],
        ],
        'exhaust-sound-culture' => [
            'label' => '배기·사운드',
            'seo_title' => 'Exhaust & tuning sound — showcase + etiquette',
            'seo_description' => '튜닝, 직주행, 소음 민원, 정비·일반 토론 교차.',
            'intro' => '정비·일반·유머 판을 넓게 묶어 “소리” 키워드를 커버합니다.',
            'category_slugs' => ['car-maintenance', 'general-discussion', 'humor-memes'],
        ],
    ],
];
