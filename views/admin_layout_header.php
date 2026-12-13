<?php
$flash = getFlash();
$adminUser = currentUser();
$adminIcons = [
    'songs' => 'library_music',
    'artists' => 'mic_external_on',
    'genres' => 'category',
    'albums' => 'album',
    'reviews' => 'forum',
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Quản trị — Sóng Âm') ?></title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'light-primary': '#2A4900',
            'light-primary-container': '#3F6212',
            'light-secondary': '#AC3400',
            'light-background': '#FAFAF5',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F4F4EF',
            'light-surface-container': '#EEEEE9',
            'light-surface-variant': '#E0E5D2',
            'light-on-surface': '#1A1C19',
            'light-on-surface-variant': '#43493B',
            'light-outline': '#74796A',
            'light-outline-variant': '#C4C9B7',
          },
          fontFamily: {
            display: ['"Roboto"', 'sans-serif'],
            body: ['"Roboto"', 'sans-serif'],
            mono: ['"Roboto"', 'sans-serif'],
          },
        },
      },
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Roboto', sans-serif; background-color: #FAFAF5; color: #1A1C19; }
    .font-mono-num { font-family: 'Roboto', sans-serif; font-variant-numeric: tabular-nums; }
  </style>
</head>
<body class="min-h-screen bg-light-background text-light-on-surface">
  <div class="min-h-screen lg:flex">
    <aside class="border-b border-light-outline-variant bg-white lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:flex lg:w-64 lg:flex-col lg:border-b-0 lg:border-r">
      <div class="flex items-center gap-3 px-5 py-5">
        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-light-primary text-white">
          <span class="material-symbols-outlined">graphic_eq</span>
        </span>
        <div>
          <a href="index.php?act=admin" class="font-display text-lg font-bold text-light-primary">Sóng Âm</a>
          <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-light-on-surface-variant">Admin workspace</p>
        </div>
      </div>

      <nav class="flex gap-2 overflow-x-auto px-4 pb-4 lg:block lg:flex-1 lg:space-y-1 lg:overflow-y-auto lg:px-4 lg:pb-5">
        <p class="hidden px-3 pb-2 pt-3 text-[10px] font-bold uppercase tracking-[0.18em] text-light-outline lg:block">Quản lý nội dung</p>
        <?php foreach ($tabs as $navKey => $navLabel): ?>
          <a href="index.php?act=admin&tab=<?= e($navKey) ?><?= $trash ? '&trash=1' : '' ?>"
             class="flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition <?= $tab === $navKey && !$trash ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' ?>">
            <span class="material-symbols-outlined text-[20px]"><?= e($adminIcons[$navKey] ?? 'circle') ?></span>
            <span><?= e($navLabel) ?></span>
          </a>
        <?php endforeach; ?>
        <a href="index.php?act=admin&tab=<?= e($tab) ?>&trash=1"
           class="flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition <?= $trash ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' ?>">
          <span class="material-symbols-outlined text-[20px]">delete</span>
          <span>Thùng rác</span>
        </a>
      </nav>

      <div class="hidden space-y-3 border-t border-light-outline-variant p-4 lg:block">
        <div class="flex items-center gap-3 rounded-lg bg-light-surface-container-low p-3">
          <span class="material-symbols-outlined text-light-primary">verified_user</span>
          <div class="min-w-0">
            <p class="truncate text-sm font-bold"><?= e($adminUser['username'] ?? 'Quản trị viên') ?></p>
            <p class="truncate text-xs text-light-on-surface-variant">Quản trị viên</p>
          </div>
        </div>
        <a href="index.php" class="flex items-center justify-center gap-2 rounded-lg border border-light-outline-variant bg-white px-3 py-2.5 text-sm font-semibold text-light-primary transition hover:bg-light-surface-container-low">
          <span class="material-symbols-outlined text-[18px]">home</span>
          Về trang chủ
        </a>
      </div>
    </aside>

    <div class="flex min-h-screen min-w-0 flex-1 flex-col lg:pl-64">
      <header class="sticky top-0 z-20 border-b border-light-outline-variant bg-white/95 backdrop-blur">
        <div class="flex min-h-16 flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-light-secondary">Sóng Âm / Admin</p>
            <p class="text-sm font-semibold text-light-on-surface-variant">Quản lý hệ thống</p>
          </div>
          <div class="flex items-center gap-2">
            <span class="hidden text-sm font-semibold text-light-on-surface-variant sm:inline"><?= e($adminUser['username'] ?? 'Admin') ?></span>
            <a href="index.php" class="inline-flex items-center gap-1.5 rounded-lg bg-light-primary px-3 py-2 text-xs font-bold text-white transition hover:bg-light-primary-container">
              <span class="material-symbols-outlined text-[17px]">open_in_new</span>
              Trang chủ
            </a>
            <a href="index.php?act=logout" class="inline-flex items-center gap-1.5 rounded-lg border border-light-outline-variant px-3 py-2 text-xs font-bold text-light-on-surface-variant transition hover:bg-light-surface-container-low">
              <span class="material-symbols-outlined text-[17px]">logout</span>
              <span class="hidden sm:inline">Đăng xuất</span>
            </a>
          </div>
        </div>
      </header>

      <?php if ($flash): ?>
        <div class="w-full px-4 pt-4 sm:px-6 lg:px-8">
          <div class="flex items-center justify-between rounded-lg border px-4 py-3 text-sm font-medium <?= $flash['type'] === 'error' ? 'border-red-200 bg-red-50 text-red-800' : 'border-light-primary/30 bg-light-surface-variant text-light-primary' ?>">
            <span><?= e($flash['message']) ?></span>
          </div>
        </div>
      <?php endif; ?>

      <main class="mx-auto w-full max-w-[1440px] flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
