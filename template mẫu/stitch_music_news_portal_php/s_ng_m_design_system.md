---
name: "Sóng Âm"
description: "Hệ thống thiết kế biên tập tin tức và bảng xếp hạng âm nhạc với bảng màu Olive & Sand ấm áp, chữ serif biên tập kết hợp sans hình học hiện đại."
---

## Overview

**Sóng Âm** là nền tảng tạp chí tin tức âm nhạc, bảng xếp hạng (Charts) và bài đánh giá album dành cho người yêu nhạc tại Việt Nam. Giao diện mang tinh thần biên tập tạp chí hiện đại (Modern Editorial): nền giấy ấm nhẹ (`#FAFAF5`), xanh ô-liu rừng sâu (`#2A4900` / `#3F6212`) làm màu chủ đạo cho các hành động chính và điểm nhấn biên tập, kết hợp sắc cam đất (`#AC3400`) cho thẻ xếp hạng, điểm đánh giá và trạng thái nổi bật.

## Colors

Bảng màu được xây dựng trên nền sáng ấm áp, tương phản cao chuẩn WCAG AA, không sử dụng nền đen thuần hay gradient neon.

- **Primary:** Xanh ô-liu rừng (`#2A4900`) cho nút chính, liên kết nổi bật và trạng thái đang phát.
- **Secondary:** Cam đất (`#AC3400`) cho thứ hạng BXH, điểm đánh giá album và huy hiệu xu hướng.
- **Surface:** Hệ thống lớp nền cát ấm phân cấp từ `#FFFFFF` (thẻ nổi) đến `#FAFAF5` (nền trang) và `#EEEEE9` (vùng chứa phụ).

```yaml
colors:
  light:
    primary: "#2A4900"
    on-primary: "#FFFFFF"
    primary-container: "#3F6212"
    on-primary-container: "#B2DD7F"
    secondary: "#AC3400"
    on-secondary: "#FFFFFF"
    secondary-container: "#FD6B36"
    on-secondary-container: "#5D1900"
    tertiary: "#6A265C"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAFAF5"
    on-background: "#1A1C19"
    surface: "#FAFAF5"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F4EF"
    surface-container: "#EEEEE9"
    surface-container-high: "#E8E8E3"
    surface-container-highest: "#E3E3DE"
    on-surface: "#1A1C19"
    surface-variant: "#E0E5D2"
    on-surface-variant: "#43493B"
    outline: "#74796A"
    outline-variant: "#C4C9B7"
  dark:
    primary: "#A9D477"
    on-primary: "#1E3700"
    primary-container: "#3F6212"
    on-primary-container: "#B2DD7F"
    secondary: "#FFB59D"
    on-secondary: "#5D1800"
    secondary-container: "#B43700"
    on-secondary-container: "#FFD8CC"
    tertiary: "#FFADE6"
    on-tertiary: "#56144A"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121411"
    on-background: "#E3E3DE"
    surface: "#121411"
    surface-container-lowest: "#0D0F0C"
    surface-container-low: "#1A1C19"
    surface-container: "#1E201D"
    surface-container-high: "#292A27"
    surface-container-highest: "#333532"
    on-surface: "#E3E3DE"
    surface-variant: "#43493B"
    on-surface-variant: "#C4C9B7"
    outline: "#8D9383"
    outline-variant: "#43493B"
```

## Typography

Kết hợp **Playfair Display** cho tiêu đề bài viết và tên chuyên mục lớn, **Raleway** cho nội dung tin tức và điều hướng, và **Red Hat Mono** cho số thứ hạng BXH, thời lượng bài hát và điểm đánh giá (`tabular-nums`).

```yaml
typography:
  display-lg:
    fontFamily: "Playfair Display"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Playfair Display"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Playfair Display"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Playfair Display"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Raleway"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Raleway"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Raleway"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Raleway"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Raleway"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Raleway"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Raleway"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 11px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.3px
```

## Layout & Spacing

Bố cục desktop sử dụng lưới 12 cột (tối đa `1280px`, lề trang `24px`), chia tỷ lệ bất đối xứng 7/5 giữa dòng tin tức & đánh giá album (trái) và Bảng xếp hạng Top 10 (phải). Thang khoảng cách theo bội số `4px` / `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Sử dụng phân tầng sắc độ bề mặt (Tonal layers: `surface` -> `surface-container-low` -> `surface-container-lowest`) kết hợp đường viền mảnh `outline-variant` (`1px`) và bóng đổ nhẹ tự nhiên cho thẻ nổi bật. Không dùng hiệu ứng kính mờ (`backdrop-blur`) hay bóng đổ nặng.

## Shapes

Ngôn ngữ hình khối **Soft Studio**: bo góc `12px` (`md`) cho thẻ bài viết và thẻ BXH, `16px` (`lg`) cho ảnh bìa chính (hero), `8px` (`DEFAULT`) cho nút bấm và ô nhập liệu, `9999px` (`full`) cho nhãn thể loại và nút phát nhạc.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Chuyển động nhanh, dứt khoát (`120ms` cho trạng thái hover nút/thẻ, `220ms` cho mở hộp thoại/ngăn kéo CRUD). Chỉ animate `transform`, `opacity` và màu sắc.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Giọng văn:** Biên tập sắc sảo, gần gũi, chuyên sâu về âm nhạc Việt Nam và quốc tế.
- **Viết hoa:** Câu thường (Sentence case) cho nút bấm và tiêu đề phụ; giữ nguyên tên riêng nghệ sĩ, album.
- **Nhãn hành động:** Dùng động từ rõ ràng ("Đăng bình luận", "Lưu vào playlist", "Thêm đánh giá", "Chỉnh sửa", "Xóa").
- **Số liệu:** Mọi thứ hạng (`01`, `02`), điểm số (`8.8/10`), thời lượng (`03:42`) dùng font `Red Hat Mono` với `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`
