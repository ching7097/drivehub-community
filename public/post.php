<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$post = $id > 0 ? Post::find($id) : null;

if (!$post || $post['status'] !== 'published') {
    http_response_code(404);
    exit('Not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $me = current_user();
    if (!$me || User::isBanned($me)) {
        flash_set('error', 'Sign in to participate.');
        redirect(post_url($id, (string) $post['slug']));
    }
    if ($action === 'vote_post') {
        $v = (int) ($_POST['value'] ?? 0);
        Post::vote((int) $me['id'], $id, $v);
        redirect(post_url($id, (string) $post['slug']));
    }
    if ($action === 'vote_comment') {
        $cid = (int) ($_POST['comment_id'] ?? 0);
        $v = (int) ($_POST['value'] ?? 0);
        Comment::vote((int) $me['id'], $cid, $v);
        redirect(post_url($id, (string) $post['slug']) . '#c' . $cid);
    }
    if ($action === 'comment') {
        $body = trim((string) ($_POST['content'] ?? ''));
        $parent = (int) ($_POST['parent_id'] ?? 0) ?: null;
        $anon = !empty($_POST['anonymous']);
        if (strlen($body) < 2) {
            flash_set('error', 'Comment too short.');
        } else {
            try {
                Comment::create($id, (int) $me['id'], $parent, $body, $anon);
                flash_set('success', 'Comment posted.');
            } catch (Throwable $e) {
                flash_set('error', 'Could not post comment.');
            }
        }
        redirect(post_url($id, (string) $post['slug']) . '#comments');
    }
    if ($action === 'report') {
        $target = (string) ($_POST['target_type'] ?? '');
        $tid = (int) ($_POST['target_id'] ?? 0);
        $reason = trim((string) ($_POST['reason'] ?? ''));
        if (!in_array($target, ['post', 'comment', 'user'], true) || $tid < 1 || $reason === '') {
            flash_set('error', 'Invalid report.');
        } else {
            Report::create((int) $me['id'], $target, $tid, $reason, trim((string) ($_POST['detail'] ?? '')));
            flash_set('success', 'Thanks — moderators notified.');
        }
        redirect(post_url($id, (string) $post['slug']));
    }
}

Post::recordView($id);
$post = Post::find($id); // refresh counts

$relatedPosts = Post::listRelatedForPost(
    $id,
    (int) $post['category_id'],
    !empty($post['vehicle_brand']) ? (string) $post['vehicle_brand'] : null,
    10
);

$brandHubSlug = null;
$vbNorm = strtolower(trim((string) ($post['vehicle_brand'] ?? '')));
if ($vbNorm !== '') {
    foreach (media_hubs_config()['brands'] as $bslug => $bc) {
        foreach ($bc['vehicle_aliases'] ?? [] as $al) {
            if ($vbNorm === strtolower(trim((string) $al))) {
                $brandHubSlug = (string) $bslug;
                break 2;
            }
        }
    }
}

$sort = (string) ($_GET['sort'] ?? 'popular');
if (!in_array($sort, ['popular', 'newest', 'oldest'], true)) {
    $sort = 'popular';
}
$comments = Comment::forPost($id, $sort);

$voteRow = null;
$u = current_user();
if ($u) {
    $st = db()->prepare('SELECT vote FROM post_votes WHERE user_id = ? AND post_id = ?');
    $st->execute([(int) $u['id'], $id]);
    $voteRow = $st->fetch();
}

$pulsePost = community_pulse_for_post($post);
$loreLines = array_merge(community_lore_pick(3), community_lore_pick(2, 'legends'));
$postEdited = post_was_edited($post);

$galleryPosts = Post::hydrateAuthorNicknames(
    Post::listGalleryForPostContext(
        $id,
        (int) $post['category_id'],
        !empty($post['vehicle_brand']) ? (string) $post['vehicle_brand'] : null,
        26
    )
);
$bestComments = Comment::bestForPost($id, 6);
$authorUid = (int) ($post['user_id'] ?? 0);
$authorOtherPosts = Post::hydrateAuthorNicknames(Post::listByAuthorExcluding($authorUid, $id, 5));
$authorOtherComments = Comment::recentByUserElsewhere($authorUid, $id, 7);
$reportStats = Report::countsByStatus();
$communityNotice = (string) (SiteSetting::get('community_operated_notice', '') ?? '');
$communityEvents = (string) (SiteSetting::get('community_operated_events', '') ?? '');

$seo = SeoService::forPost($post);
$activeNav = '';
$sideHot = Post::listTrending(8);
require APP_ROOT . '/resources/views/layouts/header.php';
view('post/show.php', [
    'post' => $post,
    'comments' => $comments,
    'sort' => $sort,
    'userVote' => $voteRow ? (int) $voteRow['vote'] : 0,
    'relatedPosts' => $relatedPosts,
    'brandHubSlug' => $brandHubSlug,
    'pulsePost' => $pulsePost,
    'loreLines' => $loreLines,
    'postEdited' => $postEdited,
    'galleryPosts' => $galleryPosts,
    'bestComments' => $bestComments,
    'authorOtherPosts' => $authorOtherPosts,
    'authorOtherComments' => $authorOtherComments,
    'reportStats' => $reportStats,
    'communityNotice' => $communityNotice,
    'communityEvents' => $communityEvents,
]);
require APP_ROOT . '/resources/views/layouts/footer.php';
