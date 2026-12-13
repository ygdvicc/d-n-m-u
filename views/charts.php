<?php require __DIR__ . '/layout_header.php'; ?>

<section class="space-y-6">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
      <span class="text-xs font-mono-num uppercase tracking-wider px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-semibold">Sóng Âm Charts</span>
      <h1 class="font-display text-4xl font-bold mt-2">Bảng xếp hạng Âm nhạc Việt Nam</h1>
      <p class="text-sm text-light-on-surface-variant mt-1">
        Điểm xếp hạng = (Điểm đánh giá TB &times; 10) + (Lượt bình chọn &times; 2). Tách biệt rõ lượt bình chọn, điểm đánh giá và điểm xếp hạng.
      </p>
    </div>

    <div class="flex flex-wrap gap-2">
      <?php
      $periods = ['today' => 'Hôm nay', 'week' => 'Tuần này', 'month' => 'Tháng này', 'all' => 'Tổng'];
      foreach ($periods as $pKey => $pLabel):
        $active = ($period === $pKey);
      ?>
        <a href="index.php?act=charts&period=<?= $pKey ?>&genre_id=<?= $genreId ?>&q=<?= urlencode($keyword) ?>"
           class="px-3.5 py-2 rounded-full text-xs font-semibold transition <?= $active ? 'bg-light-primary text-white' : 'bg-light-surface-container-lowest border border-light-outline-variant hover:bg-light-surface-container' ?>">
          <?= $pLabel ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Bộ lọc thể loại & từ khóa -->
  <form action="index.php" method="get" class="bg-light-surface-container-lowest p-4 rounded-xl border border-light-outline-variant flex flex-wrap items-center gap-3">
    <input type="hidden" name="act" value="charts">
    <input type="hidden" name="period" value="<?= e($period) ?>">
    <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Lọc theo tên bài hát hoặc ca sĩ..."
      class="flex-1 min-w-[200px] rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
    <select name="genre_id" class="rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
      <option value="0">Tất cả thể loại</option>
      <?php foreach ($genres as $g): ?>
        <option value="<?= (int)$g['id'] ?>" <?= $genreId === (int)$g['id'] ? 'selected' : '' ?>><?= e($g['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">Lọc BXH</button>
  </form>

  <!-- Bảng xếp hạng -->
  <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-light-outline-variant bg-light-surface-container-low text-xs font-semibold uppercase tracking-wider text-light-on-surface-variant">
            <th class="py-3.5 px-4 w-16 text-center">#</th>
            <th class="py-3.5 px-4">Bài hát</th>
            <th class="py-3.5 px-4">Thể loại</th>
            <th class="py-3.5 px-4 text-right">Điểm ĐG (1–10)</th>
            <th class="py-3.5 px-4 text-right">Bình chọn</th>
            <th class="py-3.5 px-4 text-right">Điểm XH</th>
            <th class="py-3.5 px-4 text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/60 text-sm">
          <?php if (empty($charts)): ?>
            <tr><td colspan="7" class="py-10 text-center text-light-on-surface-variant">Không có bài hát phù hợp.</td></tr>
          <?php endif; ?>
          <?php foreach ($charts as $idx => $item): ?>
            <tr class="hover:bg-light-surface-container-low/60 transition">
              <td class="py-3.5 px-4 text-center font-mono-num font-bold text-lg <?= $idx < 3 ? 'text-light-secondary' : 'text-light-outline' ?>">
                <?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?>
              </td>
              <td class="py-3.5 px-4">
                <div class="flex items-center gap-3">
                  <img src="<?= coverUrl($item['cover_image'] ?? null) ?>" alt="<?= e($item['title']) ?>" class="w-12 h-12 rounded-lg object-cover shrink-0">
                  <div>
                    <a href="index.php?act=song-detail&id=<?= (int)$item['id'] ?>" class="font-display font-semibold text-base hover:text-light-primary block">
                      <?= e($item['title']) ?>
                    </a>
                    <a href="index.php?act=artist-detail&id=<?= (int)$item['artist_id'] ?>" class="text-xs text-light-on-surface-variant hover:underline">
                      <?= e($item['artist_name']) ?>
                    </a>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-light-surface-variant text-light-primary"><?= e($item['genre_name']) ?></span>
              </td>
              <td class="py-3.5 px-4 text-right font-mono-num font-semibold text-light-secondary">
                <?= e($item['avg_rating']) ?>/10 <span class="text-[11px] text-light-outline">(<?= (int)$item['review_count'] ?>)</span>
              </td>
              <td class="py-3.5 px-4 text-right font-mono-num font-semibold">
                <?= (int)$item['vote_count'] ?>
              </td>
              <td class="py-3.5 px-4 text-right font-mono-num font-bold text-light-primary">
                <?= number_format((float)$item['ranking_score'], 1) ?>
              </td>
              <td class="py-3.5 px-4 text-right">
                <form action="index.php?act=vote" method="post" class="inline">
                  <input type="hidden" name="song_id" value="<?= (int)$item['id'] ?>">
                  <input type="hidden" name="redirect" value="charts&amp;period=<?= e($period) ?>&amp;genre_id=<?= (int)$genreId ?>&amp;q=<?= urlencode($keyword) ?>&amp;page=<?= (int)$page ?>">
                  <?php $hasVoted = isset($votedSongIds[(int)$item['id']]); ?>
                  <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition <?= $hasVoted ? 'bg-light-secondary text-white' : 'border border-light-primary text-light-primary hover:bg-light-primary hover:text-white' ?>">
                    <?= $hasVoted ? 'Đã bình chọn (Bấm để hủy)' : 'Bình chọn' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav class="flex flex-wrap items-center justify-center gap-2" aria-label="Phân trang bảng xếp hạng">
      <?php
      $pageStart = max(1, $page - 2);
      $pageEnd = min($totalPages, $page + 2);
      $pageQuery = ['act' => 'charts', 'period' => $period, 'genre_id' => $genreId, 'q' => $keyword];
      ?>
      <?php if ($page > 1): ?>
        <a href="index.php?<?= e(http_build_query($pageQuery + ['page' => $page - 1])) ?>"
           class="px-3 py-2 rounded-lg border border-light-outline-variant text-sm hover:bg-light-surface-container">Trước</a>
      <?php endif; ?>
      <?php for ($pageNumber = $pageStart; $pageNumber <= $pageEnd; $pageNumber++): ?>
        <a href="index.php?<?= e(http_build_query($pageQuery + ['page' => $pageNumber])) ?>"
           class="px-3 py-2 rounded-lg text-sm font-semibold <?= $pageNumber === $page ? 'bg-light-primary text-white' : 'border border-light-outline-variant hover:bg-light-surface-container' ?>"
           <?= $pageNumber === $page ? 'aria-current="page"' : '' ?>>
          <?= $pageNumber ?>
        </a>
      <?php endfor; ?>
      <?php if ($page < $totalPages): ?>
        <a href="index.php?<?= e(http_build_query($pageQuery + ['page' => $page + 1])) ?>"
           class="px-3 py-2 rounded-lg border border-light-outline-variant text-sm hover:bg-light-surface-container">Tiếp</a>
      <?php endif; ?>
      <span class="ml-1 text-sm text-light-on-surface-variant">Trang <?= (int)$page ?>/<?= (int)$totalPages ?></span>
    </nav>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
