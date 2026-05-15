<?php
/** @var list<array<string,mixed>> $liveCommentWar */
$liveCommentWar = $liveCommentWar ?? [];
?>
<section class="home-comment-war" aria-labelledby="comment-war-h">
  <header class="home-comment-war__bar">
    <h2 id="comment-war-h" class="home-comment-war__title"><span class="live-dot live-dot--sm" aria-hidden="true"></span> Live comments</h2>
  </header>
  <div
    class="home-comment-war__scroll"
    id="js-home-comment-war"
    data-poll-url="<?= e(BASE_URL) ?>/home-comments-live.php"
    data-poll-ms="13000"
  >
    <?php view('partials/home_comment_war_lines.php', ['warRows' => $liveCommentWar]); ?>
  </div>
</section>
