<?php require __DIR__ . '/layout_header.php'; ?>

<div class="max-w-md mx-auto bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant p-8 space-y-6">
  <div class="flex gap-2 border-b border-light-outline-variant pb-4">
    <a href="index.php?act=login" class="flex-1 text-center py-2 rounded-lg text-sm font-semibold <?= ($authMode ?? 'login') === 'login' ? 'bg-light-primary text-white' : 'bg-light-surface-container text-light-on-surface-variant' ?>">
      Đăng nhập
    </a>
    <a href="index.php?act=register" class="flex-1 text-center py-2 rounded-lg text-sm font-semibold <?= ($authMode ?? 'login') === 'register' ? 'bg-light-primary text-white' : 'bg-light-surface-container text-light-on-surface-variant' ?>">
      Đăng ký
    </a>
  </div>

  <?php if (($authMode ?? 'login') === 'login'): ?>
    <div class="space-y-4">
      <h1 class="font-display text-2xl font-bold">Đăng nhập Sóng Âm</h1>
      <form action="index.php?act=login" method="post" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Email</label>
          <input type="email" name="email" value="<?= e($loginEmail ?? '') ?>" required
            class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
        </div>
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Mật khẩu</label>
          <input type="password" name="password" required
            class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">
          Đăng nhập
        </button>
      </form>
    </div>
  <?php else: ?>
    <div class="space-y-4">
      <h1 class="font-display text-2xl font-bold">Tạo tài khoản mới</h1>
      <form action="index.php?act=register" method="post" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Tên hiển thị</label>
          <input type="text" name="username" required minlength="2"
            class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
        </div>
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Email</label>
          <input type="email" name="email" required
            class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
        </div>
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Mật khẩu (&ge; 6 ký tự)</label>
          <input type="password" name="password" required minlength="6"
            class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
        </div>
        <div>
          <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Xác nhận mật khẩu</label>
          <input type="password" name="password_confirm" required minlength="6"
            class="w-full rounded-lg border-light-outline-variant bg-light-surface-container-low text-sm focus:border-light-primary focus:ring-0">
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container transition">
          Đăng ký tài khoản
        </button>
      </form>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/layout_footer.php'; ?>
