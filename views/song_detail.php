<?php require __DIR__ . '/layout_header.php'; ?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
  <!-- Chi tiết bài hát -->
  <section class="lg:col-span-7 space-y-6">
    <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-6 space-y-5">
      <div class="flex flex-col sm:flex-row gap-6">
        <img src="<?= coverUrl($song['cover_image'] ?? null) ?>" alt="<?= e($song['title']) ?>" class="w-44 h-44 rounded-xl object-cover shrink-0 bg-light-surface-container">
        <div class="space-y-3 flex-1">
          <div class="flex flex-wrap items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-light-surface-variant text-light-primary"><?= e($song['genre_name']) ?></span>
            <?php if (!empty($song['album_title'])): ?>
              <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-light-surface-container text-light-on-surface-variant">Album: <?= e($song['album_title']) ?></span>
            <?php endif; ?>
          </div>
          <h1 class="font-display text-3xl font-bold"><?= e($song['title']) ?></h1>
          <p class="text-sm font-semibold text-light-on-surface-variant">
            Ca sĩ: <a href="index.php?act=artist-detail&id=<?= (int)$song['artist_id'] ?>" class="text-light-primary hover:underline"><?= e($song['artist_name']) ?></a>
            <?php if (!empty($song['release_date'])): ?>
              <span class="mx-2">&bull;</span> Ngày phát hành: <span class="font-mono-num"><?= e($song['release_date']) ?></span>
            <?php endif; ?>
          </p>

          <div class="grid grid-cols-3 gap-3 pt-2">
            <div class="p-3 rounded-xl bg-light-surface-container-low text-center">
              <div class="text-[11px] uppercase text-light-on-surface-variant font-semibold">Điểm đánh giá</div>
              <div class="font-mono-num text-xl font-bold text-light-secondary"><?= e($song['avg_rating']) ?>/10</div>
            </div>
            <div class="p-3 rounded-xl bg-light-surface-container-low text-center">
              <div class="text-[11px] uppercase text-light-on-surface-variant font-semibold">Lượt bình chọn</div>
              <div class="font-mono-num text-xl font-bold text-light-primary"><?= (int)$song['vote_count'] ?></div>
            </div>
            <div class="p-3 rounded-xl bg-light-surface-container-low text-center">
              <div class="text-[11px] uppercase text-light-on-surface-variant font-semibold">Số nhận xét</div>
              <div class="font-mono-num text-xl font-bold"><?= (int)$song['review_count'] ?></div>
            </div>
          </div>

          <form action="index.php?act=vote" method="post" class="pt-2">
            <input type="hidden" name="song_id" value="<?= (int)$song['id'] ?>">
            <input type="hidden" name="redirect" value="song-detail&id=<?= (int)$song['id'] ?>">
            <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-semibold transition <?= $votedToday ? 'bg-light-secondary text-white' : 'bg-light-primary text-white hover:bg-light-primary-container' ?>">
              <?= $votedToday ? 'Đã bình chọn hôm nay (Bấm để hủy)' : 'Bình chọn bài hát hôm nay' ?>
            </button>
          </form>
        </div>
      </div>

      <?php if (!empty($song['description'])): ?>
        <div class="border-t border-light-outline-variant pt-4">
          <h2 class="font-display text-lg font-bold mb-2">Giới thiệu</h2>
          <p class="text-sm leading-relaxed text-light-on-surface-variant"><?= nl2br(e($song['description'])) ?></p>
        </div>
      <?php endif; ?>

      <?php if (!empty($song['lyrics'])): ?>
        <div class="border-t border-light-outline-variant pt-4">
          <h2 class="font-display text-lg font-bold mb-2">Lời bài hát</h2>
          <div class="p-4 rounded-xl bg-light-surface-container-low text-sm leading-relaxed whitespace-pre-line font-body">
            <?= e($song['lyrics']) ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Đánh giá bài hát (1-10) -->
  <aside class="lg:col-span-5 space-y-6">
    <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-6 space-y-4">
      <h2 class="font-display text-2xl font-bold">
        <?= $userReview ? 'Cập nhật đánh giá của bạn' : 'Đánh giá bài hát' ?>
      </h2>

      <?php if (isLoggedIn()): ?>
        <form action="index.php?act=review-save" method="post" class="space-y-4">
          <input type="hidden" name="song_id" value="<?= (int)$song['id'] ?>">
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Điểm số (1 – 10)</label>
            <select name="rating" required class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm font-mono-num focus:border-light-primary focus:ring-0">
              <?php for ($i = 10; $i >= 1; $i--): ?>
                <option value="<?= $i ?>" <?= ((int)($userReview['rating'] ?? 9) === $i) ? 'selected' : '' ?>><?= $i ?> / 10</option>
              <?php endfor; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Nhận xét của bạn</label>
            <textarea name="comment" rows="3" required minlength="3" placeholder="Chia sẻ cảm nhận về giai điệu, ca từ, bản phối..."
              class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0"><?= e($userReview['comment'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="w-full py-2.5 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">
            <?= $userReview ? 'Cập nhật đánh giá' : 'Gửi đánh giá' ?>
          </button>
        </form>
      <?php else: ?>
        <div class="p-4 rounded-xl bg-light-surface-container-low text-sm text-light-on-surface-variant space-y-3">
          <p>Bạn cần đăng nhập để gửi đánh giá (thang điểm 1–10) và bình chọn cho bài hát.</p>
          <a href="index.php?act=login" class="inline-block px-4 py-2 rounded-lg bg-light-primary text-white text-xs font-semibold">Đăng nhập ngay</a>
        </div>
      <?php endif; ?>
    </div>

    <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-6 space-y-4">
      <h3 class="font-display text-xl font-bold">Nhận xét từ cộng đồng (<?= count($reviews) ?>)</h3>
      <?php if (empty($reviews)): ?>
        <p class="text-sm text-light-on-surface-variant">Chưa có đánh giá nào cho bài hát này.</p>
      <?php endif; ?>
      <div class="divide-y divide-light-outline-variant/60">
        <?php foreach ($reviews as $rev): ?>
          <div class="py-3.5 space-y-1">
            <div class="flex items-center justify-between">
              <span class="font-semibold text-sm"><?= e($rev['username']) ?></span>
              <span class="font-mono-num text-xs font-bold px-2 py-0.5 rounded-full bg-light-surface-variant text-light-secondary">
                <?= (int)$rev['rating'] ?>/10
              </span>
            </div>
            <p class="text-sm text-light-on-surface-variant leading-relaxed"><?= nl2br(e($rev['comment'])) ?></p>
            <span class="text-[11px] font-mono-num text-light-outline"><?= e($rev['created_at']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </aside>
</div>

<?php require __DIR__ . '/layout_footer.php'; ?>
