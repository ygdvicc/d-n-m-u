<?php require __DIR__ . '/layout_header.php'; ?>

<section class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="font-display text-4xl font-bold">Ca sĩ &amp; Nghệ sĩ Việt Nam</h1>
      <p class="text-sm text-light-on-surface-variant mt-1">Hồ sơ nghệ sĩ và các tác phẩm đang góp mặt trên bảng xếp hạng Sóng Âm.</p>
    </div>
    <form action="index.php" method="get" class="flex gap-2">
      <input type="hidden" name="act" value="artists">
      <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Tìm tên ca sĩ..."
        class="rounded-lg border-light-outline-variant bg-light-surface-container-lowest text-sm focus:border-light-primary focus:ring-0">
      <button type="submit" class="px-4 py-2 rounded-lg bg-light-primary text-white text-sm font-semibold">Tìm</button>
    </form>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <?php if (empty($artists)): ?>
      <div class="col-span-full p-8 text-center bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant text-light-on-surface-variant">
        Không tìm thấy ca sĩ phù hợp.
      </div>
    <?php endif; ?>
    <?php foreach ($artists as $artist): ?>
      <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant overflow-hidden hover:border-light-primary/50 transition flex flex-col">
        <div class="aspect-square bg-light-surface-container">
          <img src="<?= coverUrl($artist['avatar'] ?? null, 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=600&q=80') ?>"
               alt="<?= e($artist['name']) ?>" class="w-full h-full object-cover">
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
          <div>
            <h2 class="font-display text-xl font-bold">
              <a href="index.php?act=artist-detail&id=<?= (int)$artist['id'] ?>" class="hover:text-light-primary"><?= e($artist['name']) ?></a>
            </h2>
            <?php if (!empty($artist['extra_info'])): ?>
              <p class="text-xs text-light-secondary font-semibold mt-0.5"><?= e($artist['extra_info']) ?></p>
            <?php endif; ?>
            <p class="text-xs text-light-on-surface-variant mt-2 line-clamp-2"><?= e($artist['bio'] ?? '') ?></p>
          </div>
          <div class="pt-2 border-t border-light-outline-variant/60 flex items-center justify-between text-xs">
            <span class="font-mono-num text-light-on-surface-variant"><?= (int)$artist['song_count'] ?> bài hát</span>
            <a href="index.php?act=artist-detail&id=<?= (int)$artist['id'] ?>" class="font-semibold text-light-primary hover:underline">Xem hồ sơ &rarr;</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
