<?php require __DIR__ . '/layout_header.php'; ?>

<section class="space-y-8">
  <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-6 flex flex-col sm:flex-row items-start gap-6">
    <img src="<?= coverUrl($artist['avatar'] ?? null, 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=600&q=80') ?>"
         alt="<?= e($artist['name']) ?>" class="w-36 h-36 rounded-2xl object-cover shrink-0 bg-light-surface-container">
    <div class="space-y-2">
      <span class="text-xs font-mono-num uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-semibold">Hồ sơ Ca sĩ</span>
      <h1 class="font-display text-4xl font-bold"><?= e($artist['name']) ?></h1>
      <div class="flex flex-wrap gap-3 text-xs text-light-on-surface-variant font-semibold">
        <?php if (!empty($artist['extra_info'])): ?>
          <span class="text-light-secondary"><?= e($artist['extra_info']) ?></span>
        <?php endif; ?>
        <?php if (!empty($artist['birth_date'])): ?>
          <span class="font-mono-num">Ngày sinh: <?= e($artist['birth_date']) ?></span>
        <?php endif; ?>
      </div>
      <p class="text-sm text-light-on-surface-variant leading-relaxed pt-1"><?= nl2br(e($artist['bio'] ?? 'Chưa có tiểu sử.')) ?></p>
    </div>
  </div>

  <div class="space-y-4">
    <h2 class="font-display text-2xl font-bold">Bài hát của <?= e($artist['name']) ?> (<?= count($songs) ?>)</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <?php if (empty($songs)): ?>
        <p class="text-sm text-light-on-surface-variant">Ca sĩ này chưa có bài hát nào.</p>
      <?php endif; ?>
      <?php foreach ($songs as $song): ?>
        <article class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-4 flex items-center gap-4">
          <img src="<?= coverUrl($song['cover_image'] ?? null) ?>" alt="<?= e($song['title']) ?>" class="w-16 h-16 rounded-lg object-cover shrink-0">
          <div class="min-w-0 flex-1">
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary"><?= e($song['genre_name']) ?></span>
            <h3 class="font-display font-semibold text-base truncate mt-1">
              <a href="index.php?act=song-detail&id=<?= (int)$song['id'] ?>" class="hover:text-light-primary"><?= e($song['title']) ?></a>
            </h3>
            <div class="text-xs font-mono-num text-light-on-surface-variant mt-1 flex gap-3">
              <span class="text-light-secondary font-semibold"><?= e($song['avg_rating']) ?>/10</span>
              <span><?= (int)$song['vote_count'] ?> bình chọn</span>
            </div>
          </div>
          <a href="index.php?act=song-detail&id=<?= (int)$song['id'] ?>" class="px-3 py-1.5 rounded-lg border border-light-outline-variant text-xs font-semibold hover:bg-light-surface-container">Chi tiết</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
