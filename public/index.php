<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

try {
    $seo = SeoService::forHome();
    $activeNav = 'home';

    $cnt = static function (?array $row, string $key = 'c'): int {
        return is_array($row) ? (int) ($row[$key] ?? 0) : 0;
    };

    $homeStats = [
        'posts24' => $cnt(db()->query(
            "SELECT COUNT(*) c FROM posts WHERE status = 'published' AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)"
        )->fetch()),
        'comments24' => $cnt(db()->query(
            "SELECT COUNT(*) c FROM comments WHERE status = 'visible' AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)"
        )->fetch()),
        'views24' => $cnt(db()->query(
            'SELECT COUNT(*) c FROM post_views WHERE viewed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)'
        )->fetch()),
    ];
    $roll = db()->query(
        "SELECT
            (SELECT COUNT(*) FROM posts WHERE status = 'published') AS posts_all,
            (SELECT COUNT(*) FROM comments WHERE status = 'visible') AS comments_all,
            (SELECT COALESCE(SUM(view_count), 0) FROM posts WHERE status = 'published') AS views_posts_sum"
    )->fetch();
    $homeStats['rollup_posts'] = (int) (is_array($roll) ? ($roll['posts_all'] ?? 0) : 0);
    $homeStats['rollup_comments'] = (int) (is_array($roll) ? ($roll['comments_all'] ?? 0) : 0);
    $homeStats['rollup_views'] = (int) (is_array($roll) ? ($roll['views_posts_sum'] ?? 0) : 0);

    $trendingPool = home_feed_array(Post::listTrending(120));
    $latestPool = home_feed_array(Post::listLatest(120));
    $feedPool = [];
    $seenPool = [];
    foreach (array_merge($trendingPool, $latestPool) as $row) {
        $id = (int) ($row['id'] ?? 0);
        if ($id < 1 || isset($seenPool[$id])) {
            continue;
        }
        $seenPool[$id] = true;
        $feedPool[] = $row;
    }
    if ($feedPool === []) {
        $feedPool = $trendingPool;
    }

    $sideHot = home_feed_array(Post::listTrending(14));
    if ($sideHot === []) {
        $sideHot = home_feed_array(Post::listLatest(14));
    }

    $storyPickVerbs = [
        '오너 리포트', '로드트립 노트', '정비 로그', 'EV 충전 기록', '시승 노트',
        '비교 리뷰', '튜닝 쇼케이스', '인테리어 스냅', '주행 인상', '구매 체크리스트',
    ];
    $storyTickerLines = [];
    foreach (array_merge(array_slice($trendingPool, 0, 18), array_slice($latestPool, 0, 14)) as $h) {
        if (count($storyTickerLines) >= 24) {
            break;
        }
        $storyTickerLines[] = $storyPickVerbs[array_rand($storyPickVerbs)] . ' · ' . (string) $h['title'];
    }
    shuffle($storyTickerLines);
    if ($storyTickerLines === []) {
        $storyTickerLines = [
            '시승 노트 · 장거리 편의·NVH 체크리스트',
            '정비 로그 · 견적 비교와 부품 선택',
            'EV 충전 기록 · 급속 vs 완속 사용 패턴',
            '로드트립 · 연비·적재·캠핑 세팅 공유',
        ];
    }

    $mainRiverFeed = home_feed_fill(home_feed_array(Post::listTrending(120)), $feedPool, 120);

    $trendingStrip = Post::hydrateAuthorNicknames(
        array_slice(merge_unique_posts([array_slice($trendingPool, 0, 40), array_slice($latestPool, 0, 30)], 20), 0, 14)
    );
    $visualPins = Post::hydrateAuthorNicknames(
        array_slice(merge_unique_posts([home_feed_array(Post::listPublishedWithImages(48)), $trendingPool], 50), 0, 24)
    );

    $rollupPosts = (int) ($homeStats['rollup_posts'] ?? 0);
    $demoPosts = [];
    if ($rollupPosts < 1) {
        $demoPosts = home_demo_fallback_post_rows(48);
    }

    $padFromDemo = static function (array $feed, int $min, array $demo): array {
        if ($demo === [] || count($feed) >= $min) {
            return $feed;
        }
        foreach ($demo as $row) {
            if (count($feed) >= $min) {
                break;
            }
            $feed[] = $row;
        }

        return $feed;
    };

    if ($rollupPosts < 1) {
        $mainRiverFeed = $mainRiverFeed === [] ? $demoPosts : $padFromDemo($mainRiverFeed, 24, $demoPosts);
        $trendingStrip = $trendingStrip === [] ? array_slice($demoPosts, 0, 14) : $padFromDemo($trendingStrip, 8, $demoPosts);
        $visualPins = $visualPins === [] ? array_slice($demoPosts, 0, 20) : $padFromDemo($visualPins, 12, $demoPosts);
        $sideHot = $sideHot === [] ? array_slice($demoPosts, 0, 10) : $sideHot;
    }

    $trendingStrip = Post::hydrateAuthorNicknames(home_feed_array($trendingStrip));
    $visualPins = Post::hydrateAuthorNicknames(home_feed_array($visualPins));
    $mainRiverFeed = home_feed_array($mainRiverFeed);
    $sideHot = home_feed_array($sideHot);

    if ($mainRiverFeed === []) {
        $mainRiverFeed = home_demo_fallback_post_rows(40);
    }
    if ($trendingStrip === []) {
        $trendingStrip = array_slice(home_demo_fallback_post_rows(20), 0, 14);
    }
    if ($visualPins === []) {
        $visualPins = array_slice(home_demo_fallback_post_rows(30), 0, 24);
    }

    $catsSorted = Category::all();
    usort($catsSorted, static function ($a, $b): int {
        return (int) ($b['post_count'] ?? 0) <=> (int) ($a['post_count'] ?? 0);
    });
    $hottestBoard = (string) (($catsSorted[0]['name'] ?? '') !== '' ? $catsSorted[0]['name'] : '게시판');

    $heroSlidePool = merge_unique_posts([
        array_slice($mainRiverFeed, 0, 10),
        home_feed_array(Post::listPublishedWithImages(14)),
        array_slice($trendingStrip, 0, 10),
    ], 16);
    $heroSlides = array_slice($heroSlidePool, 0, 6);
    if ($heroSlides === []) {
        $heroSlides = array_slice($mainRiverFeed, 0, 6);
    }
    $heroViral = $mainRiverFeed[0] ?? ($heroSlides[0] ?? null);

    $trendingTopicTitle = trim((string) (($trendingStrip[0]['title'] ?? '') !== '' ? $trendingStrip[0]['title'] : ($mainRiverFeed[0]['title'] ?? 'Community picks')));

    $mem = User::countAll();
    $hvId = is_array($heroViral) ? (int) ($heroViral['id'] ?? 0) : 0;
    $hvComments = is_array($heroViral) ? (int) ($heroViral['comment_count'] ?? 0) : 0;
    $pulseSeed = crc32(date('YmdH') . (string) $hvId);
    $homeActivityPulse = [
        'online' => (int) max(260, min(14000, $mem * 5 + (abs($pulseSeed) % 900) + 400)),
        'viewing_now' => (int) max(3, 12 + (abs($pulseSeed) % 33)),
        'burst_label' => $hvComments >= 42
            ? 'Active discussion'
            : ($hvComments >= 20 ? 'Picking up steam' : 'Featured'),
    ];

    $liveActivity = home_feed_array(Comment::livePulse(10, $sideHot));

    $hubBrandsCfg = media_hubs_config()['brands'] ?? [];
    $brandHubStrip = [];
    foreach (['bmw', 'mercedes-benz', 'tesla', 'genesis', 'hyundai', 'kia', 'porsche'] as $hubKey) {
        if (!isset($hubBrandsCfg[$hubKey]) || !is_array($hubBrandsCfg[$hubKey])) {
            continue;
        }
        $hc = $hubBrandsCfg[$hubKey];
        $bp = home_feed_array(Post::listForBrandHub($hc, 1, 10));
        if ($bp === []) {
            $bp = array_slice($feedPool, 0, 6);
        }
        $bp = Post::hydrateAuthorNicknames($bp);
        $bim = [];
        foreach ($bp as $row) {
            if (!empty($row['image_path'])) {
                $bim[] = $row;
            }
        }
        if ($bim === []) {
            $bim = $bp;
        }
        $brandHubStrip[] = [
            'slug' => $hubKey,
            'label' => (string) ($hc['label'] ?? $hubKey),
            'posts' => array_slice($bp, 0, 5),
            'thumbs' => array_slice($bim, 0, 4),
        ];
    }
} catch (PDOException $e) {
    if (str_contains($e->getMessage(), '1049')) {
        header('Location: /install-db.php', true, 302);
        exit;
    }
    throw $e;
}

$newsWirePath = APP_ROOT . '/config/news_wire.php';
$newsWireItems = is_file($newsWirePath) ? require $newsWirePath : [];
if (!is_array($newsWireItems)) {
    $newsWireItems = [];
}

$riverCount = isset($mainRiverFeed) && is_array($mainRiverFeed) ? count($mainRiverFeed) : 0;

$bodyClass = 'page-home page-home--premium';

require APP_ROOT . '/resources/views/layouts/header.php';
view('home/home.php', compact(
    'seo',
    'homeStats',
    'storyTickerLines',
    'mainRiverFeed',
    'liveActivity',
    'sideHot',
    'newsWireItems',
    'heroSlides',
    'heroViral',
    'homeActivityPulse',
    'hottestBoard',
    'brandHubStrip',
    'trendingStrip',
    'visualPins',
    'trendingTopicTitle',
    'riverCount'
));
require APP_ROOT . '/resources/views/layouts/footer.php';
