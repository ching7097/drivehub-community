<?php
/** @var array $post */
/** @var array $comments */
/** @var string $sort */
/** @var int $userVote */
/** @var list<array<string,mixed>> $relatedPosts */
/** @var string|null $brandHubSlug */
$relatedPosts = $relatedPosts ?? [];
$brandHubSlug = $brandHubSlug ?? null;
$pulsePost = $pulsePost ?? ['viewers' => 0, 'recent_1h' => 0, 'spike' => ''];
$loreLines = $loreLines ?? [];
$postEdited = !empty($postEdited);
$hubCfgAll = media_hubs_config();
$u = current_user();
$galleryPosts = $galleryPosts ?? [];
$bestComments = $bestComments ?? [];
$authorOtherPosts = $authorOtherPosts ?? [];
$authorOtherComments = $authorOtherComments ?? [];
$reportStats = $reportStats ?? ['open' => 0, 'reviewed' => 0, 'dismissed' => 0];
$communityNotice = $communityNotice ?? '';
$communityEvents = $communityEvents ?? '';
?>
<div class="layout-grid layout-grid--operated layout-grid--thread-mega">
  <div class="content content--thread">
    <?php if ($msg = flash_get('success')) : ?><p class="flash ok"><?= e($msg) ?></p><?php endif; ?>
    <?php if ($msg = flash_get('error')) : ?><p class="flash err"><?= e($msg) ?></p><?php endif; ?>

    <?php view('partials/community_pulse_strip.php', ['variant' => 'post', 'pulse' => $pulsePost]); ?>
    <?php view('partials/community_lore_rail.php', ['lines' => array_slice($loreLines, 0, 4)]); ?>

    <?php view('partials/post_operated_traces.php', [
        'reportStats' => $reportStats,
        'communityNotice' => $communityNotice,
        'communityEvents' => $communityEvents,
    ]); ?>

    <?php view('partials/post_brand_fandom_strip.php'); ?>

    <article class="post-article post-article--operated" itemscope itemtype="https://schema.org/DiscussionForumPosting">
      <header class="post-header">
        <p class="crumbs crumbs--tight">
          <a href="<?= e(BASE_URL) ?>/index.php">홈</a>
          <span class="crumbs__sep">/</span>
          <a href="<?= e(BASE_URL) ?>/forum.php">게시판</a>
          <span class="crumbs__sep">/</span>
          <a href="<?= e(category_url((string) $post['category_slug'])) ?>"><?= e($post['category_name']) ?></a>
          <?php if ($brandHubSlug) : ?>
            <span class="crumbs__sep">/</span>
            <a href="<?= e(hub_brand_url($brandHubSlug)) ?>"><?= e((string) (($hubCfgAll['brands'][$brandHubSlug]['label'] ?? null) ?: 'Brand')) ?></a>
          <?php endif; ?>
        </p>
        <h1 class="post-h1" itemprop="headline"><?= e($post['title']) ?></h1>
        <p class="meta post-meta post-meta--kr">
          <span><?= !empty($post['is_anonymous']) ? '익명' : e((string) $post['author_nickname']) ?></span>
          · 평판 <?= (int) ($post['author_reputation'] ?? 0) ?>
          · <?= e(relative_time((string) $post['created_at'])) ?>
          <?php if ($postEdited) : ?>
            · <span class="post-edited-flag">편집됨</span>
          <?php endif; ?>
          · 조회 <?= number_format((int) $post['view_count']) ?>
          <?php if (!empty($post['vehicle_brand'])) : ?>
            · <strong><?= e((string) $post['vehicle_brand']) ?></strong>
          <?php endif; ?>
        </p>
        <?php view('partials/post_author_card.php', ['post' => $post]); ?>
      </header>

      <?php
        $imgSrc = post_image_src(isset($post['image_path']) ? (string) $post['image_path'] : null);
        $heroThumb = $imgSrc ?: post_display_thumb_url($post);
      ?>
      <figure class="post-figure post-figure--hero">
        <img src="<?= e($heroThumb) ?>" alt="" loading="eager" decoding="async" width="960" height="540">
      </figure>

      <div class="post-body post-body--rich" itemprop="articleBody">
        <?= nl2br(e((string) $post['content'])) ?>
      </div>
    </article>

    <?php view('partials/post_visual_bomb.php', ['post' => $post, 'galleryPosts' => $galleryPosts]); ?>

    <div class="post-actions-bar post-actions-bar--thread">
      <div class="vote-cluster" aria-label="추천·비추천">
        <?php if ($u) : ?>
          <form method="post" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="vote_post">
            <input type="hidden" name="value" value="1">
            <button type="submit" class="vote up <?= $userVote === 1 ? 'active' : '' ?>" title="추천">▲ 추천 <?= (int) $post['like_count'] ?></button>
          </form>
          <form method="post" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="vote_post">
            <input type="hidden" name="value" value="-1">
            <button type="submit" class="vote down <?= $userVote === -1 ? 'active' : '' ?>" title="비추천">▼ 비추 <?= (int) $post['dislike_count'] ?></button>
          </form>
        <?php else : ?>
          <span class="vote passive">▲ <?= (int) $post['like_count'] ?></span>
          <span class="vote passive">▼ <?= (int) $post['dislike_count'] ?></span>
          <a href="<?= e(BASE_URL) ?>/login.php">로그인 후 추천</a>
        <?php endif; ?>
      </div>
      <div class="meta post-hotmeter-inline">HOT <?= e((string) round((float) $post['hot_score'], 1)) ?></div>
      <?php if ($u) : ?>
        <form method="post" class="report-mini report-mini--kr">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="report">
          <input type="hidden" name="target_type" value="post">
          <input type="hidden" name="target_id" value="<?= (int) $post['id'] ?>">
          <select name="reason" required>
            <option value="">신고 사유…</option>
            <option value="spam">스팸/광고</option>
            <option value="harassment">욕설·괴롭힘</option>
            <option value="misinformation">허위·낚시</option>
            <option value="copyright">저작권</option>
            <option value="other">기타</option>
          </select>
          <button type="submit">신고</button>
        </form>
      <?php endif; ?>
    </div>

    <?php view('partials/post_density_author_best.php', [
        'post' => $post,
        'bestComments' => $bestComments,
        'authorOtherPosts' => $authorOtherPosts,
        'authorOtherComments' => $authorOtherComments,
    ]); ?>

    <?php if ($relatedPosts !== []) : ?>
      <section class="related-rail related-rail--dense" aria-labelledby="related-h">
        <h2 id="related-h" class="related-rail__h2">붙어 도는 스레드</h2>
        <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
          <?php foreach ($relatedPosts as $rp) : ?>
            <?php view('partials/home_thread_row.php', ['p' => $rp, 'pill' => '연관', 'rank' => null, 'heatMode' => 'tight', 'hideBoard' => false]); ?>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <?php view('partials/ad_slot.php', ['slot' => 'infeed']); ?>

    <section
      class="panel comments-panel comments-panel--operated"
      id="comments"
      data-post-live
      data-post-id="<?= (int) $post['id'] ?>"
      data-live-url="<?= e(BASE_URL) ?>/post-live-meta.php"
      data-initial-cc="<?= (int) ($post['comment_count'] ?? 0) ?>"
    >
      <div class="section-head section-head--tabs section-head--live">
        <h2>Discussion</h2>
        <div class="post-live-strip" data-live-pulse>
          <span class="post-live-strip__i">댓글 <strong data-live-cc><?= (int) ($post['comment_count'] ?? 0) ?></strong></span>
          <span class="post-live-strip__i">최근 1h <strong data-live-1h><?= (int) ($pulsePost['recent_1h'] ?? 0) ?></strong></span>
          <span class="post-live-strip__tag">실시간 갱신</span>
        </div>
        <div class="sort-tabs sort-tabs--sticky">
          <?php
            $baseSort = post_url((int) $post['id'], (string) $post['slug']);
          ?>
          <a href="<?= e($baseSort . '&sort=popular#comments') ?>" class="<?= $sort === 'popular' ? 'active' : '' ?>">추천순</a>
          <a href="<?= e($baseSort . '&sort=newest#comments') ?>" class="<?= $sort === 'newest' ? 'active' : '' ?>">최신</a>
          <a href="<?= e($baseSort . '&sort=oldest#comments') ?>" class="<?= $sort === 'oldest' ? 'active' : '' ?>">등록순</a>
        </div>
      </div>

      <?php if ($u) : ?>
        <form method="post" class="comment-compose" id="reply-0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="comment">
          <input type="hidden" name="parent_id" value="">
          <label class="sr-only" for="body-top">댓글</label>
          <textarea id="body-top" name="content" rows="4" required placeholder="Share maintenance notes, photos, or buying advice."></textarea>
          <label class="check"><input type="checkbox" name="anonymous" value="1"> 익명</label>
          <button type="submit">등록</button>
        </form>
      <?php else : ?>
        <p><a href="<?= e(BASE_URL) ?>/login.php">로그인</a> 후 토론 참여.</p>
      <?php endif; ?>

      <ul class="comment-tree">
        <?php foreach ($comments as $c) : ?>
          <?php view('partials/comment_item.php', ['c' => $c, 'post' => $post, 'depth' => 0]); ?>
        <?php endforeach; ?>
      </ul>
    </section>

    <script src="<?= e(BASE_URL) ?>/assets/js/post-thread-live.js" defer></script>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
