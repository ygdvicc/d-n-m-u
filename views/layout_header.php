<?php
$flash = getFlash();
$user = currentUser();
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Sóng Âm — Âm nhạc Việt Nam') ?></title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'light-primary': '#2A4900',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#3F6212',
            'light-on-primary-container': '#B2DD7F',
            'light-secondary': '#AC3400',
            'light-on-secondary': '#FFFFFF',
            'light-background': '#FAFAF5',
            'light-surface': '#FAFAF5',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F4F4EF',
            'light-surface-container': '#EEEEE9',
            'light-surface-container-high': '#E8E8E3',
            'light-on-surface': '#1A1C19',
            'light-surface-variant': '#E0E5D2',
            'light-on-surface-variant': '#43493B',
            'light-outline': '#74796A',
            'light-outline-variant': '#C4C9B7',
          },
          fontFamily: {
            'display': ['"Playfair Display"', 'serif'],
            'headline': ['"Playfair Display"', 'serif'],
            'body': ['"Raleway"', 'sans-serif'],
            'mono': ['"Red Hat Mono"', 'monospace'],
          }
        }
      }
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Raleway:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Raleway', sans-serif; background-color: #FAFAF5; color: #1A1C19; }
    .font-mono-num { font-family: 'Red Hat Mono', monospace; font-variant-numeric: tabular-nums; }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-light-background text-light-on-surface">
  <header class="sticky top-0 z-40 bg-light-surface-container-lowest/95 border-b border-light-outline-variant">
    <div class="max-w-[1280px] mx-auto px-6 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-8">
        <a href="index.php" class="flex items-center gap-2.5 group">
          <span class="w-9 h-9 rounded-lg bg-light-primary text-white flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]">graphic_eq</span>
          </span>
          <div>
            <span class="font-display font-bold text-xl tracking-tight text-light-primary">Sóng Âm</span>
            <span class="hidden sm:inline-block ml-1.5 text-[11px] font-mono-num uppercase tracking-wider px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary">V-Music Charts</span>
          </div>
        </a>

        <nav class="hidden md:flex items-center gap-1 text-sm font-semibold">
          <a href="index.php" class="px-3 py-2 rounded-lg transition <?= $activeNav === 'home' ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container' ?>">Trang chủ</a>
          <a href="index.php?act=charts" class="px-3 py-2 rounded-lg transition <?= $activeNav === 'charts' ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container' ?>">Bảng xếp hạng</a>
          <a href="index.php?act=artists" class="px-3 py-2 rounded-lg transition <?= $activeNav === 'artists' ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container' ?>">Ca sĩ</a>
          <a href="index.php?act=search" class="px-3 py-2 rounded-lg transition <?= $activeNav === 'search' ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container' ?>">Tìm kiếm</a>
        </nav>
      </div>

      <div class="flex items-center gap-3">
        <form action="index.php" method="get" class="hidden lg:flex items-center">
          <input type="hidden" name="act" value="search">
          <div class="relative">
            <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Tìm bài hát, ca sĩ..."
              class="w-56 pl-9 pr-3 py-1.5 text-sm rounded-full bg-light-surface-container-low border border-light-outline-variant focus:border-light-primary focus:ring-0">
            <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
          </div>
        </form>

        <?php if ($user): ?>
          <?php if ($user['role'] === 'admin'): ?>
            <a href="index.php?act=admin" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-light-secondary text-white hover:opacity-90 transition">Quản trị</a>
          <?php endif; ?>
          <span class="text-sm font-semibold text-light-on-surface-variant hidden sm:inline">Xin chào, <strong class="text-light-primary"><?= e($user['username']) ?></strong></span>
          <a href="index.php?act=logout" class="px-3 py-1.5 rounded-lg text-sm font-semibold border border-light-outline-variant hover:bg-light-surface-container transition">Đăng xuất</a>
        <?php else: ?>
          <a href="index.php?act=login" class="px-3.5 py-1.5 rounded-lg text-sm font-semibold border border-light-outline-variant hover:bg-light-surface-container transition">Đăng nhập</a>
          <a href="index.php?act=register" class="px-3.5 py-1.5 rounded-lg text-sm font-semibold bg-light-primary text-white hover:bg-light-primary-container transition">Đăng ký</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <?php if ($flash): ?>
    <div class="max-w-[1280px] w-full mx-auto px-6 pt-4">
      <div class="px-4 py-3 rounded-lg border text-sm font-medium flex items-center justify-between <?= $flash['type'] === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-light-surface-variant border-light-primary/30 text-light-primary' ?>">
        <span><?= e($flash['message']) ?></span>
      </div>
    </div>
  <?php endif; ?>

  <main class="flex-1 max-w-[1280px] w-full mx-auto px-6 py-8">
