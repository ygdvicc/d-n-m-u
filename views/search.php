<?php require __DIR__ . '/layout_header.php'; ?>

<section class="space-y-6">
  <div>
    <h1 class="font-display text-4xl font-bold">Tìm kiếm bài hát</h1>
    <p class="text-sm text-light-on-surface-variant mt-1">Tìm theo tên bài hát, tên ca sĩ hoặc lọc theo thể loại âm nhạc.</p>
  </div>

  <form action="index.php" method="get" class="bg-light-surface-container-lowest p-5 rounded-2xl border border-light-outline-variant flex flex-wrap gap-3">
    <input type="hidden" name="act" value="search">
    <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Nhập tên bài hát, ca sĩ, thể loại..."
      class="flex-1 min-w-[220px] rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
    <select name="genre_id" class="rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
      <option value="0">Tất cả thể loại</option>
      <?php foreach ($genres as $g): ?>
        <option value="<?= (int)$g['id'] ?>" <?= $genreId === (int)$g['id'] ? 'selected' : '' ?>><?= e($g['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="px-5 py-2 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">Tìm kiếm</button>
  </form>

  <div class="text-xs font-mono-num text-light-on-surface-variant">
    Tìm thấy <strong><?= (int)$total ?></strong> bài hát (Trang <?= (int)$page ?>/<?= (int)$totalPages ?>)
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php if (empty($songs)): ?>
      <div class="col-span-full p-8 bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant text-center text-light-on-surface-variant">
        Không có kết quả nào khớp với từ khóa của bạn.
      </div>
    <?php endif; ?>
    <?php foreach ($songs as $song): ?>
      <article class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-4 flex gap-4 hover:border-light-primary/50 transition">
        <img src="<?= coverUrl($song['cover_image'] ?? null) ?>" alt="<?= e($song['title']) ?>" class="w-20 h-20 rounded-lg object-cover shrink-0">
        <div class="min-w-0 flex-1 space-y-1">
          <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary"><?= e($song['genre_name']) ?></span>
          <h2 class="font-display font-semibold text-base truncate">
            <a href="index.php?act=song-detail&id=<?= (int)$song['id'] ?>" class="hover:text-light-primary"><?= e($song['title']) ?></a>
          </h2>
          <p class="text-xs text-light-on-surface-variant truncate"><?= e($song['artist_name']) ?></p>
          <div class="flex gap-3 text-xs font-mono-num pt-1">
            <span class="text-light-secondary font-semibold"><?= e($song['avg_rating']) ?>/10</span>
            <span><?= (int)$song['vote_count'] ?> vote</span>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if ($totalPages > 1): ?>
    <div class="flex justify-center gap-2 pt-4">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="index.php?act=search&q=<?= urlencode($keyword) ?>&genre_id=<?= $genreId ?>&page=<?= $p ?>"
           class="px-3.5 py-1.5 rounded-lg text-xs font-mono-num font-semibold <?= $p === $page ? 'bg-light-primary text-white' : 'bg-light-surface-container-lowest border border-light-outline-variant' ?>">
          <?= $p ?>
        </a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
