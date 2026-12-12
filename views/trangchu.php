<?php require __DIR__ . '/layout_header.php'; ?>

<?php $heroSong = $topChartsAll[0] ?? ($latestSongs[0] ?? null); ?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
  <!-- Cột trái 7/12: Hero & Bài hát nổi bật -->
  <section class="lg:col-span-7 space-y-6">
    <?php if ($heroSong): ?>
      <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant overflow-hidden shadow-sm">
        <div class="relative aspect-[16/9] bg-light-surface-container">
          <img src="<?= coverUrl($heroSong['cover_image'] ?? null) ?>" alt="<?= e($heroSong['title']) ?>" class="w-full h-full object-cover">
          <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-semibold bg-light-secondary text-white">
            #01 BXH Tổng
          </span>
        </div>
        <div class="p-6 space-y-3">
          <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-light-on-surface-variant">
            <span class="px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary"><?= e($heroSong['genre_name']) ?></span>
            <?php if (!empty($heroSong['release_date'])): ?>
              <span class="font-mono-num"><?= e($heroSong['release_date']) ?></span>
            <?php endif; ?>
            <span class="font-mono-num text-light-secondary">Điểm ĐG: <?= e($heroSong['avg_rating']) ?>/10</span>
            <span class="font-mono-num"><?= e($heroSong['vote_count']) ?> bình chọn</span>
          </div>
          <h1 class="font-display text-3xl font-bold leading-tight">
            <a href="index.php?act=song-detail&id=<?= (int)$heroSong['id'] ?>" class="hover:text-light-primary transition">
              <?= e($heroSong['title']) ?> — <?= e($heroSong['artist_name']) ?>
            </a>
          </h1>
          <p class="text-light-on-surface-variant text-sm leading-relaxed">
            <?= e($heroSong['description'] ?? 'Khám phá thông tin chi tiết, lời bài hát và đánh giá từ cộng đồng Sóng Âm.') ?>
          </p>
          <div class="pt-2 flex flex-wrap gap-3">
            <a href="index.php?act=song-detail&id=<?= (int)$heroSong['id'] ?>" class="px-4 py-2 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">
              Xem chi tiết &amp; Đánh giá
            </a>
            <a href="index.php?act=charts" class="px-4 py-2 rounded-lg border border-light-outline-variant text-sm font-semibold hover:bg-light-surface-container transition">
              Xem toàn bộ BXH
            </a>
          </div>
        </div>
      </article>
    <?php else: ?>
      <div class="p-8 bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant text-center text-light-on-surface-variant">
        Chưa có bài hát nào trong hệ thống.
      </div>
    <?php endif; ?>

    <div class="flex items-center justify-between pt-2">
      <h2 class="font-display text-2xl font-bold">Bài hát mới phát hành</h2>
      <a href="index.php?act=search" class="text-sm font-semibold text-light-primary hover:underline">Khám phá thêm &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <?php foreach ($latestSongs as $song): ?>
        <article class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-4 flex gap-4 hover:border-light-primary/50 transition">
          <img src="<?= coverUrl($song['cover_image'] ?? null) ?>" alt="<?= e($song['title']) ?>" class="w-20 h-20 rounded-lg object-cover shrink-0 bg-light-surface-container">
          <div class="min-w-0 flex-1 space-y-1">
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary"><?= e($song['genre_name']) ?></span>
            <h3 class="font-display font-semibold text-base truncate">
              <a href="index.php?act=song-detail&id=<?= (int)$song['id'] ?>" class="hover:text-light-primary"><?= e($song['title']) ?></a>
            </h3>
            <p class="text-xs text-light-on-surface-variant truncate">
              <a href="index.php?act=artist-detail&id=<?= (int)$song['artist_id'] ?>" class="hover:underline"><?= e($song['artist_name']) ?></a>
            </p>
            <div class="flex items-center gap-3 text-xs font-mono-num pt-1">
              <span class="text-light-secondary font-semibold"><?= e($song['avg_rating']) ?>/10</span>
              <span class="text-light-on-surface-variant"><?= e($song['vote_count']) ?> vote</span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Cột phải 5/12: Bảng xếp hạng Top 10 -->
  <aside class="lg:col-span-5 space-y-4">
    <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-6">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-display text-2xl font-bold">Bảng xếp hạng</h2>
        <a href="index.php?act=charts" class="text-xs font-semibold text-light-primary hover:underline">Đầy đủ &rarr;</a>
      </div>

      <div class="flex gap-2 mb-4 border-b border-light-outline-variant pb-3">
        <button type="button" onclick="switchHomeChart('all')" id="btn-chart-all" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-light-primary text-white">Tổng</button>
        <button type="button" onclick="switchHomeChart('today')" id="btn-chart-today" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-light-surface-container text-light-on-surface-variant">Hôm nay</button>
      </div>

      <div id="home-chart-all" class="divide-y divide-light-outline-variant/60">
        <?php foreach ($topChartsAll as $idx => $item): ?>
          <div class="py-3 flex items-center gap-3">
            <span class="w-7 text-center font-mono-num font-bold text-base <?= $idx < 3 ? 'text-light-secondary' : 'text-light-outline' ?>">
              <?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?>
            </span>
            <img src="<?= coverUrl($item['cover_image'] ?? null) ?>" alt="<?= e($item['title']) ?>" class="w-11 h-11 rounded-lg object-cover shrink-0">
            <div class="min-w-0 flex-1">
              <a href="index.php?act=song-detail&id=<?= (int)$item['id'] ?>" class="font-semibold text-sm block truncate hover:text-light-primary"><?= e($item['title']) ?></a>
              <a href="index.php?act=artist-detail&id=<?= (int)$item['artist_id'] ?>" class="text-xs text-light-on-surface-variant block truncate hover:underline"><?= e($item['artist_name']) ?></a>
            </div>
            <div class="text-right font-mono-num text-xs shrink-0">
              <div class="font-semibold text-light-secondary"><?= e($item['avg_rating']) ?>/10</div>
              <div class="text-light-on-surface-variant"><?= e($item['vote_count']) ?> vote</div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div id="home-chart-today" class="hidden divide-y divide-light-outline-variant/60">
        <?php foreach ($topChartsToday as $idx => $item): ?>
          <div class="py-3 flex items-center gap-3">
            <span class="w-7 text-center font-mono-num font-bold text-base <?= $idx < 3 ? 'text-light-secondary' : 'text-light-outline' ?>">
              <?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?>
            </span>
            <img src="<?= coverUrl($item['cover_image'] ?? null) ?>" alt="<?= e($item['title']) ?>" class="w-11 h-11 rounded-lg object-cover shrink-0">
            <div class="min-w-0 flex-1">
              <a href="index.php?act=song-detail&id=<?= (int)$item['id'] ?>" class="font-semibold text-sm block truncate hover:text-light-primary"><?= e($item['title']) ?></a>
              <a href="index.php?act=artist-detail&id=<?= (int)$item['artist_id'] ?>" class="text-xs text-light-on-surface-variant block truncate hover:underline"><?= e($item['artist_name']) ?></a>
            </div>
            <div class="text-right font-mono-num text-xs shrink-0">
              <div class="font-semibold text-light-secondary"><?= e($item['avg_rating']) ?>/10</div>
              <div class="text-light-on-surface-variant"><?= e($item['vote_count']) ?> vote</div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </aside>
</div>

<script>
function switchHomeChart(tab) {
  const allEl = document.getElementById('home-chart-all');
  const todayEl = document.getElementById('home-chart-today');
  const btnAll = document.getElementById('btn-chart-all');
  const btnToday = document.getElementById('btn-chart-today');
  if (tab === 'today') {
    allEl.classList.add('hidden');
    todayEl.classList.remove('hidden');
    btnToday.className = 'px-3 py-1.5 rounded-full text-xs font-semibold bg-light-primary text-white';
    btnAll.className = 'px-3 py-1.5 rounded-full text-xs font-semibold bg-light-surface-container text-light-on-surface-variant';
  } else {
    todayEl.classList.add('hidden');
    allEl.classList.remove('hidden');
    btnAll.className = 'px-3 py-1.5 rounded-full text-xs font-semibold bg-light-primary text-white';
    btnToday.className = 'px-3 py-1.5 rounded-full text-xs font-semibold bg-light-surface-container text-light-on-surface-variant';
  }
}
</script>

<?php require __DIR__ . '/layout_footer.php'; ?>
