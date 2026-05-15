<?php

declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $t = $_POST['_csrf'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['_csrf'] ?? '', $t)) {
        http_response_code(419);
        exit('Invalid session token.');
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash_set(string $key, string $message): void
{
    $_SESSION['_flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }
    $m = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return is_string($m) ? $m : null;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return User::find((int) $_SESSION['user_id']);
}

function require_login(): void
{
    if (!current_user()) {
        flash_set('error', 'Please sign in to continue.');
        redirect(BASE_URL . '/login.php');
    }
}

function require_admin(): void
{
    $u = current_user();
    if (!$u || empty($u['is_admin'])) {
        http_response_code(403);
        exit('Forbidden');
    }
}

/**
 * SEO-safe slug from title.
 */
function slugify(string $text): string
{
    $text = trim(mb_strtolower($text, 'UTF-8'));
    $text = preg_replace('/[^a-z0-9\x{AC00}-\x{D7A3}\s-]+/u', '', $text) ?? '';
    $text = preg_replace('/[\s_]+/', '-', $text) ?? '';
    $text = trim((string) $text, '-');
    if ($text === '') {
        return 'post';
    }
    if (strlen($text) > 120) {
        $text = substr($text, 0, 120);
    }
    return $text;
}

function post_url(int $id, string $slug): string
{
    return BASE_URL . '/post.php?id=' . $id . '&slug=' . rawurlencode($slug);
}

function relative_time(?string $datetime): string
{
    if (!$datetime) {
        return '';
    }
    $t = strtotime($datetime);
    if ($t === false) {
        return '';
    }
    $diff = time() - $t;
    if ($diff < 45) {
        return '방금';
    }
    if ($diff < 3600) {
        return (string) max(1, (int) floor($diff / 60)) . '분 전';
    }
    if ($diff < 86400) {
        return (string) max(1, (int) floor($diff / 3600)) . '시간 전';
    }
    if ($diff < 604800) {
        return (string) max(1, (int) floor($diff / 86400)) . '일 전';
    }
    return date('n/j', $t);
}

function category_url(string $slug): string
{
    return BASE_URL . '/forum.php?c=' . rawurlencode($slug);
}

function view(string $relativePath, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $full = APP_ROOT . '/resources/views/' . $relativePath;
    if (!is_file($full)) {
        http_response_code(500);
        exit('Missing view.');
    }
    require $full;
}

/**
 * Image URL for &lt;img&gt;: supports absolute http(s) image_path (demo CDN) or local uploads path.
 */
function post_image_src(?string $imagePath): ?string
{
    if ($imagePath === null || $imagePath === '') {
        return null;
    }
    $p = trim($imagePath);
    if (preg_match('#^https?://#i', $p) === 1) {
        return $p;
    }
    return BASE_URL . '/' . ltrim($p, '/');
}

/**
 * Visual energy key for homepage thread thumbnails (CSS maps this — no trademark logos).
 */
function post_thumb_energy(array $p): string
{
    $slug = (string) ($p['category_slug'] ?? '');
    if ($slug === 'car-accidents-dashcam') {
        return 'dashcam';
    }
    if ($slug === 'humor-memes') {
        return 'meme';
    }
    if ($slug === 'electric-vehicles') {
        return 'ev';
    }
    if ($slug === 'used-cars') {
        return 'used';
    }
    if ($slug === 'deals-hot-deals' || $slug === 'questions') {
        return 'deal';
    }
    if ($slug === 'car-maintenance') {
        return 'wrench';
    }
    if ($slug === 'car-reviews') {
        return 'review';
    }
    $b = mb_strtolower((string) ($p['vehicle_brand'] ?? ''), 'UTF-8');
    if (str_contains($b, '현대')) {
        return 'hyundai';
    }
    if (str_contains($b, '기아')) {
        return 'kia';
    }
    if (str_contains($b, '제네시스')) {
        return 'genesis';
    }
    if (str_contains($b, '테슬라') || str_contains($b, 'tesla')) {
        return 'tesla';
    }
    if (str_contains($b, 'bmw')) {
        return 'bmw';
    }
    if (str_contains($b, '벤츠') || str_contains($b, 'mercedes')) {
        return 'benz';
    }
    if (str_contains($b, '아우디') || str_contains($b, 'audi')) {
        return 'audi';
    }
    return 'torque';
}

/**
 * Homepage river/masonry: always returns an image URL (fallback demo art by post id).
 */
function post_river_thumb_url(array $p): string
{
    $s = post_image_src(isset($p['image_path']) ? (string) $p['image_path'] : null);
    if (is_string($s) && $s !== '') {
        return $s;
    }
    return automotive_stock_thumb(post_thumb_energy($p));
}

/**
 * Curated stock imagery by automotive lane (no logos; generic car culture).
 */
function automotive_stock_thumb(string $kind): string
{
    static $map = [
        'bmw' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=720&q=80&auto=format&fit=crop',
        'benz' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=720&q=80&auto=format&fit=crop',
        'audi' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=720&q=80&auto=format&fit=crop',
        'tesla' => 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=720&q=80&auto=format&fit=crop',
        'genesis' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=720&q=80&auto=format&fit=crop',
        'hyundai' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=720&q=80&auto=format&fit=crop',
        'kia' => 'https://images.unsplash.com/photo-1606016154311-eed14a1a1f70?w=720&q=80&auto=format&fit=crop',
        'dashcam' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=720&q=80&auto=format&fit=crop',
        'ev' => 'https://images.unsplash.com/photo-1593941707882-a5bba14938c7?w=720&q=80&auto=format&fit=crop',
        'used' => 'https://images.unsplash.com/photo-1489827904765-d5cacb8b9bae?w=720&q=80&auto=format&fit=crop',
        'deal' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=720&q=80&auto=format&fit=crop',
        'wrench' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=720&q=80&auto=format&fit=crop',
        'review' => 'https://images.unsplash.com/photo-1503376780353-7e6692761b02?w=720&q=80&auto=format&fit=crop',
        'meme' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=720&q=80&auto=format&fit=crop',
        'torque' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=720&q=80&auto=format&fit=crop',
    ];

    return $map[$kind] ?? $map['torque'];
}

/**
 * Always returns a displayable image URL for feed cards / grids.
 */
function post_display_thumb_url(array $p): string
{
    $raw = isset($p['image_path']) ? trim((string) $p['image_path']) : '';
    if ($raw !== '' && str_contains(strtolower($raw), 'picsum.photos')) {
        return automotive_stock_thumb(post_thumb_energy($p));
    }
    $s = post_image_src($raw !== '' ? $raw : null);
    if (is_string($s) && $s !== '') {
        return $s;
    }

    return automotive_stock_thumb(post_thumb_energy($p));
}

/**
 * Coerce any model return value to a list (never null).
 *
 * @return list<array<string,mixed>>
 */
function home_feed_array(mixed $rows): array
{
    return is_array($rows) ? $rows : [];
}

/**
 * Dense community context for auth pages (HOT threads, thumbs, live lines, boards).
 *
 * @return array{
 *   hot: list<array<string,mixed>>,
 *   thumbs: list<array<string,mixed>>,
 *   live: list<array<string,mixed>>,
 *   war: list<array<string,mixed>>,
 *   evFight: list<array<string,mixed>>,
 *   boards: list<array<string,mixed>>,
 *   pulseOnline: int,
 *   memberCount: int
 * }
 */
function auth_landing_snapshot(): array
{
    $hot = home_feed_array(Post::listFastMoving(22));
    if (count($hot) < 14) {
        $hot = home_feed_fill($hot, Post::listTrending(30), 22);
    }
    if ($hot === []) {
        $hot = home_demo_fallback_post_rows(24);
    }

    $thumbs = home_feed_array(Post::listPublishedWithImages(20));
    if ($thumbs === []) {
        $thumbs = home_feed_fill([], $hot, 18);
    }

    $live = Comment::recentSiteWide(14);
    if ($live === []) {
        $live = Comment::livePulse(14, $hot);
    }

    $war = Comment::popularSiteWide(10);
    if ($war === []) {
        $war = home_demo_fallback_comments(10);
    }

    $evFight = home_feed_array(
        Post::listHotInCategorySlugs(['electric-vehicles', 'imported-cars', 'car-accidents-dashcam'], 12)
    );
    if ($evFight === []) {
        $evFight = array_slice($hot, 0, 10);
    }

    $boards = Category::all();
    usort($boards, static function ($a, $b): int {
        return (int) ($b['post_count'] ?? 0) <=> (int) ($a['post_count'] ?? 0);
    });
    $boards = array_slice($boards, 0, 10);

    $members = User::countAll();
    $pulse = (int) max(140, min(9200, $members * 3 + 380 + (crc32(date('Y-m-d H')) % 260)));

    return [
        'hot' => $hot,
        'thumbs' => $thumbs,
        'live' => $live,
        'war' => $war,
        'evFight' => $evFight,
        'boards' => $boards,
        'pulseOnline' => $pulse,
        'memberCount' => $members,
    ];
}

/**
 * Synthetic post rows so the homepage never renders empty when the DB has no published threads.
 *
 * @return list<array<string,mixed>>
 */
function home_demo_fallback_post_rows(int $count = 32): array
{
    $count = max(8, min(64, $count));
    $titles = [
        'Tesla winter range diary — real owners, real numbers',
        'BMW parking scrape — dashcam + body shop quote breakdown',
        'G80 curb rash repair — wheel refinish before/after',
        'Used car walkthrough — how we caught mismatched VIN trim',
        'Dashcam clip changed the adjuster’s read — timeline inside',
        'EV charging queue etiquette — what actually works',
        'Mercedes AAS repair — invoice line items explained',
        'Genesis G80 vs 5 Series — long-term ownership costs (civil)',
        '중고차 “급매” 문자 패턴 — 이거면 바로 차단',
        '블박 각도 때문에 과실 판단이 바뀐 사례 모음',
        '테슬라 슈퍼차저 대기 — 현장 사진과 체감 시간',
        '보험사 통화 녹취 공유 — 핵심 문장만 정리',
        '딜러 “정상” vs 독립 “점검 필요” — 판정 비교 체크리스트',
        '전비 겨울 인증샷 — 히터 세팅별 체감',
        'BMW vs 제네시스 주차장 스크래치 — 사진과 수리 견적',
        '렉카 비용 영수증 — 항목별 질문 포인트',
    ];
    $boards = ['자동차 유머', '블박·사고', '중고차', 'EV·충전', '수입차', '국산차', '정비·튜닝'];
    $now = time();
    $out = [];
    for ($i = 0; $i < $count; $i++) {
        $title = $titles[$i % count($titles)];
        if ($i >= count($titles)) {
            $title .= ' · #' . ($i + 1);
        }
        $slug = 'demo-home-' . $i . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        $cc = 22 + ($i * 17) % 180;
        $vc = 900 + ($i * 131) % 92000;
        $out[] = [
            'id' => -1000 - $i,
            'slug' => $slug,
            'title' => $title,
            'href' => BASE_URL . '/forum.php',
            'category_name' => $boards[$i % count($boards)],
            'category_slug' => 'general-discussion',
            'comment_count' => $cc,
            'view_count' => $vc,
            'like_count' => 12 + ($i * 7) % 400,
            'dislike_count' => ($i * 3) % 90,
            'hot_score' => 120.0 - ($i * 1.7),
            'last_activity_at' => date('Y-m-d H:i:s', $now - ($i * 180) - random_int(0, 4000)),
            'created_at' => date('Y-m-d H:i:s', $now - ($i * 4000) - random_int(0, 80000)),
            'image_path' => null,
        ];
    }

    return $out;
}

/**
 * Synthetic comment chips for the homepage “war strip” when the DB has no comments.
 *
 * @return list<array<string,mixed>>
 */
function home_demo_fallback_comments(int $count = 16): array
{
    $count = max(6, min(32, $count));
    $now = date('Y-m-d H:i:s');
    $bodies = [
        '블박 각도만 보면 과실이 바뀌는 케이스가 꽤 있더라고요.',
        '겨울 전비는 히터 세팅까지 같이 적어주면 비교가 쉬워요.',
        '딜러 말만 믿지 말고 독립 점검 한 곳은 꼭 가보세요.',
        '보험 통화에서 이 문장 나오면 녹취 구간만 따서 공유 부탁.',
        '중고 급매 문자 이 패턴이면 일단 차단 리스트에 넣었어요.',
        '급속 대기열은 예약앱·현장 순번 둘 다 경험담이 도움됩니다.',
        '휠 리퍼비 견적이 생각보다 편차가 커서 영수증 비교 중이에요.',
        '주차장 스크래치 클립 — 과실보다 수리비 산정이 핵심이네요.',
    ];
    $threads = [
        'Tesla winter battery disaster [demo]',
        'Dashcam insurance reversal [demo]',
        'Used car scam receipts [demo]',
        'EV charger rage clip [demo]',
    ];
    $out = [];
    for ($i = 0; $i < $count; $i++) {
        $out[] = [
            'id' => -3000 - $i,
            'content' => $bodies[$i % count($bodies)],
            'created_at' => $now,
            'is_anonymous' => ($i % 4 === 0) ? 1 : 0,
            'author_nickname' => 'DriveHub' . (($i % 9) + 1),
            'post_id' => 0,
            'post_slug' => '',
            'post_title' => $threads[$i % count($threads)],
            'like_count' => ($i * 5) % 120,
            'dislike_count' => ($i * 2) % 40,
            'href_override' => BASE_URL . '/forum.php',
        ];
    }

    return $out;
}

/**
 * Keep homepage feeds visually full: pad from $pool with unique ids first, then allow repeats if needed.
 *
 * @param list<array<string,mixed>>|mixed $items
 * @param list<array<string,mixed>>|mixed $pool
 * @return list<array<string,mixed>>
 */
function home_feed_fill(mixed $items, mixed $pool, int $min): array
{
    $items = home_feed_array($items);
    $pool = home_feed_array($pool);
    if ($min < 1 || $pool === []) {
        return $items;
    }
    $seen = [];
    foreach ($items as $row) {
        $seen[(int) ($row['id'] ?? 0)] = true;
    }
    $out = $items;
    foreach ($pool as $row) {
        if (count($out) >= $min) {
            break;
        }
        $id = (int) ($row['id'] ?? 0);
        if ($id > 0 && isset($seen[$id])) {
            continue;
        }
        if ($id > 0) {
            $seen[$id] = true;
        }
        $out[] = $row;
    }
    $i = 0;
    $nPool = count($pool);
    while (count($out) < $min && $nPool > 0) {
        $out[] = $pool[$i % $nPool];
        $i++;
    }
    return $out;
}

/**
 * @param array{name?:string,type?:string,tmp_name?:string,size?:int,error?:int} $file
 */
function save_uploaded_image(array $file, string $subdir): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $size = (int) ($file['size'] ?? 0);
    if ($size < 1 || $size > UPLOAD_MAX_BYTES) {
        return null;
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return null;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    if (!in_array($mime, ALLOWED_IMAGE_MIMES, true)) {
        return null;
    }
    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        default => null,
    };
    if ($ext === null) {
        return null;
    }
    $dir = APP_ROOT . '/uploads/' . trim($subdir, '/');
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return null;
    }
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($tmp, $dest)) {
        return null;
    }
    return 'uploads/' . trim($subdir, '/') . '/' . $name;
}

/**
 * @return array{brands: array<string, array<string, mixed>>, topics: array<string, array<string, mixed>>}
 */
function media_hubs_config(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $path = APP_ROOT . '/config/media_hubs.php';
    $cached = is_file($path) ? require $path : ['brands' => [], 'topics' => []];
    if (!is_array($cached)) {
        $cached = ['brands' => [], 'topics' => []];
    }
    return $cached;
}

function hub_brand_url(string $slug): string
{
    return BASE_URL . '/brand-hub.php?b=' . rawurlencode($slug);
}

function hub_topic_url(string $slug): string
{
    return BASE_URL . '/topic-hub.php?t=' . rawurlencode($slug);
}

function hubs_directory_url(): string
{
    return BASE_URL . '/hubs.php';
}

/**
 * @return array{quips: list<string>, legends: list<string>}
 */
function community_lore_config(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $path = APP_ROOT . '/config/community_lore.php';
    $raw = is_file($path) ? require $path : [];
    if (!is_array($raw)) {
        $raw = [];
    }
    $quips = $raw['quips'] ?? [];
    $legends = $raw['legends'] ?? [];
    $cached = [
        'quips' => is_array($quips) ? array_values(array_filter(array_map('strval', $quips))) : [],
        'legends' => is_array($legends) ? array_values(array_filter(array_map('strval', $legends))) : [],
    ];

    return $cached;
}

/**
 * @return list<string>
 */
function community_lore_pick(int $n, string $pool = 'quips'): array
{
    $cfg = community_lore_config();
    $lines = $pool === 'legends' ? ($cfg['legends'] ?? []) : ($cfg['quips'] ?? []);
    if ($lines === []) {
        return [];
    }
    $n = max(1, min(12, $n));
    shuffle($lines);

    return array_slice($lines, 0, $n);
}

/**
 * “People here now” style strip for a thread.
 *
 * @param array<string,mixed> $post
 * @return array{viewers:int, recent_1h:int, spike:string}
 */
function community_pulse_for_post(array $post): array
{
    $pid = (int) ($post['id'] ?? 0);
    $cc = (int) ($post['comment_count'] ?? 0);
    $hs = (float) ($post['hot_score'] ?? 0);
    $recent1h = Comment::countRecentOnPost($pid, 1);
    $sig = abs(crc32((string) $pid . '|' . date('YmdH'))) % 1000;
    $viewers = (int) max(2, min(54, (int) floor($cc / 7) + ($sig % 11) + ($recent1h > 0 ? 7 : 2)));
    $displayRecent = $recent1h;
    if ($recent1h === 0 && $cc > 28) {
        $displayRecent = (int) (abs(crc32((string) $pid . date('H'))) % 5);
    }
    if ($hs >= 95) {
        $spike = 'Trending';
    } elseif ($cc >= 85) {
        $spike = 'Active thread';
    } elseif ($recent1h >= 4) {
        $spike = 'Fresh replies';
    } else {
        $spike = 'Steady interest';
    }

    return ['viewers' => $viewers, 'recent_1h' => $displayRecent, 'spike' => $spike];
}

/**
 * Board hub “alive” strip.
 *
 * @param array<string,mixed>|null $cat
 * @return array{board_label:string, online_here:int, hot_tag:string}
 */
function community_pulse_for_board(?array $cat): array
{
    $name = is_array($cat) ? (string) ($cat['name'] ?? '전체') : '전국';
    $slug = is_array($cat) ? (string) ($cat['slug'] ?? '') : '';
    $sig = abs(crc32($slug . date('YmdH'))) % 600;
    $tagRoll = abs(crc32($slug . 'hot' . date('G'))) % 1000;
    $hotTags = [
        'Busy lane',
        'Trending up',
        'Fresh uploads',
        'High engagement',
        'Night readers',
        'Spike in views',
        'Editor’s pick',
    ];

    return [
        'board_label' => $name,
        'online_here' => (int) max(12, 140 + $sig),
        'hot_tag' => $hotTags[$tagRoll % count($hotTags)],
    ];
}

/**
 * Global pulse for search / empty states.
 *
 * @return array{online:int, boards:int, spike:string}
 */
function community_pulse_global(): array
{
    $sig = abs(crc32(date('YmdH') . 'dh')) % 800;
    $members = User::countAll();
    $cats = Category::all();
    $spikes = [
        'Traffic up across boards',
        'Trending picks heating up',
        'Fresh owner reports',
        'Night drive readers',
        'New members online',
        'Weekly best refreshing',
    ];

    return [
        'online' => (int) max(180, min(12000, $members * 4 + $sig)),
        'boards' => (int) max(6, count($cats)),
        'spike' => $spikes[abs(crc32(date('Hi'))) % count($spikes)],
    ];
}

/**
 * @param array<string,mixed> $post
 */
function post_was_edited(array $post): bool
{
    $c = strtotime((string) ($post['created_at'] ?? ''));
    $u = strtotime((string) ($post['updated_at'] ?? ''));
    if ($c === false || $u === false) {
        return false;
    }

    return $u > $c + 90;
}

/**
 * @param array<int, list<array<string, mixed>>> $lists
 * @return list<array<string, mixed>>
 */
function merge_unique_posts(array $lists, int $max): array
{
    $max = max(0, $max);
    $seen = [];
    $out = [];
    $i = 0;
    while (count($out) < $max) {
        $progress = false;
        foreach ($lists as $list) {
            $list = home_feed_array($list);
            if (!isset($list[$i])) {
                continue;
            }
            $row = $list[$i];
            $id = (int) ($row['id'] ?? 0);
            if ($id > 0 && !isset($seen[$id])) {
                $seen[$id] = true;
                $out[] = $row;
                $progress = true;
                if (count($out) >= $max) {
                    break 2;
                }
            }
        }
        if (!$progress) {
            break;
        }
        $i++;
    }
    return $out;
}
