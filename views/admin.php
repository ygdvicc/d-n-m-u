<?php
$tabs = ['songs' => 'Bài hát', 'artists' => 'Ca sĩ', 'genres' => 'Thể loại', 'albums' => 'Album', 'reviews' => 'Đánh giá'];
require __DIR__ . '/admin_layout_header.php';
?>

<section class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <span class="text-xs font-mono-num uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-light-secondary text-white font-semibold">Admin Dashboard</span>
      <h1 class="font-display text-3xl font-bold mt-2">Bảng điều khiển Quản trị &amp; Xóa mềm</h1>
    </div>
    <div class="flex gap-2">
      <a href="index.php?act=admin&tab=<?= e($tab) ?>" class="px-3.5 py-2 rounded-lg text-xs font-semibold <?= !$trash ? 'bg-light-primary text-white' : 'border border-light-outline-variant bg-light-surface-container-lowest' ?>">
        Đang hoạt động
      </a>
      <a href="index.php?act=admin&tab=<?= e($tab) ?>&trash=1" class="px-3.5 py-2 rounded-lg text-xs font-semibold <?= $trash ? 'bg-light-secondary text-white' : 'border border-light-outline-variant bg-light-surface-container-lowest' ?>">
        Thùng rác
      </a>
    </div>
  </div>

  <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest px-4 py-3 text-sm text-light-on-surface-variant">
    Xóa mềm có thể khôi phục. Hãy chuyển bài hát vào thùng rác trước khi xóa album hoặc thể loại; nghệ sĩ chỉ xóa được sau khi các bài hát và album liên quan đã vào thùng rác. Vote và đánh giá của bài hát được giữ lại.
  </div>

  <?php if (!$trash): ?>
    <form action="index.php?act=admin-import" method="post" class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-5 space-y-3">
      <input type="hidden" name="csrf_token" value="<?= e($importToken) ?>">
      <div>
        <h2 class="font-display text-lg font-bold">Nhập dữ liệu mẫu từ Deezer</h2>
        <p class="text-xs text-light-on-surface-variant mt-1">Tối đa 10 bài hát mỗi lượt; ảnh bìa và ảnh nghệ sĩ được lưu bằng URL, không tải tệp về máy.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_auto_auto] gap-3">
        <input type="search" name="query" required maxlength="100" placeholder="Từ khóa, ví dụ: Son Tung"
          class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
        <select name="genre_id" required class="rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          <option value="">-- Chọn thể loại --</option>
          <?php foreach ($genres as $genre): ?>
            <option value="<?= (int)$genre['id'] ?>"><?= e($genre['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="number" name="max_results" min="1" max="10" value="10" required aria-label="Số bài hát tối đa"
          class="w-24 rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">
          Tìm và nhập
        </button>
      </div>
    </form>
  <?php endif; ?>

  <!-- KPI -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-light-surface-container-lowest p-4 rounded-xl border border-light-outline-variant">
      <div class="text-xs text-light-on-surface-variant font-semibold">Bài hát</div>
      <div class="font-mono-num text-2xl font-bold text-light-primary mt-1"><?= (int)$counts['songs'] ?></div>
    </div>
    <div class="bg-light-surface-container-lowest p-4 rounded-xl border border-light-outline-variant">
      <div class="text-xs text-light-on-surface-variant font-semibold">Ca sĩ</div>
      <div class="font-mono-num text-2xl font-bold text-light-primary mt-1"><?= (int)$counts['artists'] ?></div>
    </div>
    <div class="bg-light-surface-container-lowest p-4 rounded-xl border border-light-outline-variant">
      <div class="text-xs text-light-on-surface-variant font-semibold">Thể loại</div>
      <div class="font-mono-num text-2xl font-bold text-light-primary mt-1"><?= (int)$counts['genres'] ?></div>
    </div>
    <div class="bg-light-surface-container-lowest p-4 rounded-xl border border-light-outline-variant">
      <div class="text-xs text-light-on-surface-variant font-semibold">Đánh giá</div>
      <div class="font-mono-num text-2xl font-bold text-light-secondary mt-1"><?= (int)$counts['reviews'] ?></div>
    </div>
  </div>

  <!-- Form Thêm / Sửa (chỉ hiện khi không ở Thùng rác và không phải tab reviews) -->
  <?php if (!$trash && $tab !== 'reviews'): ?>
    <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h2 class="font-display text-xl font-bold">
          <?= $editRow ? 'Chỉnh sửa ' . $tabs[$tab] . ' #' . (int)$editRow['id'] : 'Thêm mới ' . $tabs[$tab] ?>
        </h2>
        <?php if ($editRow): ?>
          <a href="index.php?act=admin&tab=<?= e($tab) ?>" class="text-xs font-semibold text-light-secondary hover:underline">Hủy sửa &rarr; Thêm mới</a>
        <?php endif; ?>
      </div>

      <form action="index.php?act=admin-save" method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="hidden" name="tab" value="<?= e($tab) ?>">
        <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">

        <?php if ($tab === 'songs'): ?>
          <div>
            <label class="block text-xs font-semibold mb-1">Tên bài hát *</label>
            <input type="text" name="title" required value="<?= e($editRow['title'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Ca sĩ *</label>
            <select name="artist_id" required class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
              <option value="">-- Chọn ca sĩ --</option>
              <?php foreach ($artists as $a): ?>
                <option value="<?= (int)$a['id'] ?>" <?= ((int)($editRow['artist_id'] ?? 0) === (int)$a['id']) ? 'selected' : '' ?>><?= e($a['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Thể loại *</label>
            <select name="genre_id" required class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
              <option value="">-- Chọn thể loại --</option>
              <?php foreach ($genres as $g): ?>
                <option value="<?= (int)$g['id'] ?>" <?= ((int)($editRow['genre_id'] ?? 0) === (int)$g['id']) ? 'selected' : '' ?>><?= e($g['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Album</label>
            <select name="album_id" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
              <option value="0">-- Không thuộc album --</option>
              <?php foreach ($albums as $al): ?>
                <option value="<?= (int)$al['id'] ?>" <?= ((int)($editRow['album_id'] ?? 0) === (int)$al['id']) ? 'selected' : '' ?>><?= e($al['title']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Ngày phát hành</label>
            <input type="date" name="release_date" value="<?= e($editRow['release_date'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Trạng thái hiển thị</label>
            <select name="status" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
              <option value="1" <?= ((int)($editRow['status'] ?? 1) === 1) ? 'selected' : '' ?>>Hiển thị</option>
              <option value="0" <?= (isset($editRow['status']) && (int)$editRow['status'] === 0) ? 'selected' : '' ?>>Ẩn tạm</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Upload ảnh bìa</label>
            <input type="file" name="cover_file" accept="image/*" class="w-full text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Hoặc URL ảnh bìa</label>
            <input type="text" name="cover_image_url" value="<?= e($editRow['cover_image'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-semibold mb-1">Mô tả</label>
            <textarea name="description" rows="2" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm"><?= e($editRow['description'] ?? '') ?></textarea>
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-semibold mb-1">Lời bài hát</label>
            <textarea name="lyrics" rows="3" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm"><?= e($editRow['lyrics'] ?? '') ?></textarea>
          </div>

        <?php elseif ($tab === 'artists'): ?>
          <div>
            <label class="block text-xs font-semibold mb-1">Tên ca sĩ *</label>
            <input type="text" name="name" required value="<?= e($editRow['name'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Ngày sinh</label>
            <input type="date" name="birth_date" value="<?= e($editRow['birth_date'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Thông tin liên quan</label>
            <input type="text" name="extra_info" value="<?= e($editRow['extra_info'] ?? '') ?>" placeholder="VD: Hà Nội • Indie / Folk" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Trạng thái</label>
            <select name="status" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
              <option value="1" <?= ((int)($editRow['status'] ?? 1) === 1) ? 'selected' : '' ?>>Hiển thị</option>
              <option value="0" <?= (isset($editRow['status']) && (int)$editRow['status'] === 0) ? 'selected' : '' ?>>Ẩn tạm</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Upload ảnh đại diện</label>
            <input type="file" name="avatar_file" accept="image/*" class="w-full text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Hoặc URL ảnh đại diện</label>
            <input type="text" name="avatar_url" value="<?= e($editRow['avatar'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-semibold mb-1">Tiểu sử</label>
            <textarea name="bio" rows="3" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm"><?= e($editRow['bio'] ?? '') ?></textarea>
          </div>

        <?php elseif ($tab === 'genres'): ?>
          <div>
            <label class="block text-xs font-semibold mb-1">Tên thể loại *</label>
            <input type="text" name="name" required value="<?= e($editRow['name'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Slug</label>
            <input type="text" name="slug" value="<?= e($editRow['slug'] ?? '') ?>" placeholder="tu-dong-neu-de-trong" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <input type="hidden" name="status" value="1">

        <?php elseif ($tab === 'albums'): ?>
          <div>
            <label class="block text-xs font-semibold mb-1">Tên Album *</label>
            <input type="text" name="title" required value="<?= e($editRow['title'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Ca sĩ *</label>
            <select name="artist_id" required class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
              <?php foreach ($artists as $a): ?>
                <option value="<?= (int)$a['id'] ?>" <?= ((int)($editRow['artist_id'] ?? 0) === (int)$a['id']) ? 'selected' : '' ?>><?= e($a['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold mb-1">Ngày phát hành</label>
            <input type="date" name="release_date" value="<?= e($editRow['release_date'] ?? '') ?>" class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm">
          </div>
          <input type="hidden" name="status" value="1">
        <?php endif; ?>

        <div class="md:col-span-2">
          <button type="submit" class="px-5 py-2.5 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">
            <?= $editRow ? 'Lưu thay đổi' : 'Thêm mới' ?>
          </button>
        </div>
      </form>
    </div>
  <?php endif; ?>

  <!-- Bảng danh sách -->
  <div class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="border-b border-light-outline-variant bg-light-surface-container-low text-xs font-semibold uppercase text-light-on-surface-variant">
            <th class="py-3 px-4 w-16">ID</th>
            <th class="py-3 px-4">Thông tin chính</th>
            <th class="py-3 px-4">Chi tiết</th>
            <th class="py-3 px-4">Trạng thái</th>
            <th class="py-3 px-4 text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/60">
          <?php if (empty($rows)): ?>
            <tr><td colspan="5" class="py-8 text-center text-light-on-surface-variant">Không có dữ liệu.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td class="py-3 px-4 font-mono-num">#<?= (int)$row['id'] ?></td>
              <td class="py-3 px-4 font-semibold">
                <?php if ($tab === 'songs'): ?>
                  <?= e($row['title']) ?>
                <?php elseif ($tab === 'artists' || $tab === 'genres'): ?>
                  <?= e($row['name']) ?>
                <?php elseif ($tab === 'albums'): ?>
                  <?= e($row['title']) ?>
                <?php else: ?>
                  <?= e($row['song_title'] ?? '') ?> — <?= e($row['username'] ?? '') ?>
                <?php endif; ?>
              </td>
              <td class="py-3 px-4 text-xs text-light-on-surface-variant">
                <?php if ($tab === 'songs'): ?>
                  <?= e($row['artist_name'] ?? '') ?> &bull; <?= e($row['genre_name'] ?? '') ?>
                <?php elseif ($tab === 'artists'): ?>
                  <?= e($row['extra_info'] ?? '') ?>
                <?php elseif ($tab === 'genres'): ?>
                  <?= e($row['slug'] ?? '') ?>
                <?php elseif ($tab === 'albums'): ?>
                  <?= e($row['artist_name'] ?? '') ?>
                <?php else: ?>
                  <strong class="text-light-secondary font-mono-num"><?= (int)$row['rating'] ?>/10</strong>: <?= e($row['comment'] ?? '') ?>
                <?php endif; ?>
              </td>
              <td class="py-3 px-4 text-xs">
                <?php if ($trash): ?>
                  <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-semibold">Đã xóa mềm</span>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded-full <?= ((int)$row['status'] === 1) ? 'bg-light-surface-variant text-light-primary' : 'bg-light-surface-container text-light-outline' ?> font-semibold">
                    <?= ((int)$row['status'] === 1) ? 'Hiển thị' : 'Ẩn' ?>
                  </span>
                <?php endif; ?>
              </td>
              <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                <?php if (!$trash): ?>
                  <?php if ($tab !== 'reviews'): ?>
                    <a href="index.php?act=admin&tab=<?= e($tab) ?>&edit=<?= (int)$row['id'] ?>" class="text-xs font-semibold text-light-primary hover:underline">Sửa</a>
                  <?php endif; ?>
                  <form action="index.php?act=admin-soft-delete" method="post" class="inline" onsubmit="return confirm('Xác nhận xóa mềm bản ghi này?');">
                    <input type="hidden" name="tab" value="<?= e($tab) ?>">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Xóa mềm</button>
                  </form>
                <?php else: ?>
                  <form action="index.php?act=admin-restore" method="post" class="inline">
                    <input type="hidden" name="tab" value="<?= e($tab) ?>">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <button type="submit" class="text-xs font-semibold text-light-primary hover:underline">Khôi phục</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/admin_layout_footer.php'; ?>
