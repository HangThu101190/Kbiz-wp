# K-Biz — Kế hoạch chuyển đổi giao diện mới sang WordPress

## Thông tin dự án

| Mục | Chi tiết |
|-----|----------|
| WordPress root | `d:\laragon\www\kbiz\` |
| Database | `kbiz-2023` / prefix `wp_` / host `localhost` |
| PHP | 7.4.18 (Laragon) |
| Theme hiện tại | `webizzy` + `webizzy-child` |
| HTML nguồn | `D:\PROJECTS\kbiz_html_bao\` (HTML + Tailwind CSS gốc) |
| Theme đang custom | `D:\Software\Installation\laragon\www\kbiz\wp-content\themes\kbiz-theme\` |

---

## Tổng quan chiến lược

- Tạo **custom theme mới** `kbiz-theme` từ đầu — không chỉnh webizzy-child vì design hoàn toàn khác
- Convert toàn bộ HTML từ `D:\PROJECTS\kbiz_html_bao\` sang PHP templates trong `kbiz-theme`
- Giữ nguyên database, uploads, và các plugins còn hữu ích
- **Không dùng Elementor** để build layout — PHP templates sẽ trung thành với design gốc hơn
- Dùng **ACF Free** để quản lý custom fields cho các post types

---

## Cấu trúc theme mới

```
wp-content/themes/kbiz-theme/
├── style.css
├── functions.php                  (enqueue, CPT, menus, image sizes)
├── header.php                     (← shared.js header → PHP thuần)
├── footer.php                     (← shared.js footer → PHP thuần)
├── index.php
├── front-page.php                 (← index.html)
├── page-about.php                 (← about-us.html)
├── page-contact.php               (← contact.html)
├── page-services.php              (← services.html)
├── page-projects.php              (← projects.html)
├── single-kbiz_service.php        (← services-consulting-1/2/3.html)
├── single-kbiz_case_study.php     (← case-busan/vietnam/supermarket/thinh-vuong.html)
├── archive-kbiz_case_study.php
├── template-parts/
│   ├── hero-video.php
│   ├── cta-section.php
│   ├── read-more-layout.php       (← read-more-page.js → PHP loop)
│   └── sliders/
│       ├── case-studies.php
│       ├── projects-banner.php
│       ├── testimonials.php
│       └── team-members.php
└── assets/
    ├── css/
    │   └── main.css
    ├── js/
    │   ├── main.js                (← shared.js, bỏ phần inject HTML)
    │   └── sliders.js             (carousel/lightbox logic)
    └── images/                    (copy từ kbiz_html_bao/public/images/)
```

---

## Custom Post Types

| CPT | Slug | Nguồn HTML | ACF Fields |
|-----|------|------------|------------|
| Services | `kbiz_service` | services-consulting-1/2/3.html | `thumbnail`, `intro`, `sections` (repeater: title, body, image, caption) |
| Case Studies | `kbiz_case_study` | case-*.html | `hero_image`, `category_label`, `sections` (repeater) |
| Team Members | `kbiz_team` | index.html, about-us.html | `photo`, `avatar`, `role`, `bio` |
| Testimonials | `kbiz_testimonial` | index.html | `quote`, `author`, `company` |
| Projects | `kbiz_project` | projects.html, index.html | `image`, `subtitle` |

---

## Plugins: giữ / thêm / tắt

| Plugin | Hành động | Lý do |
|--------|-----------|-------|
| `contact-form-7` | Giữ | Thay thế form localStorage |
| `contact-form-cfdb7` | Giữ | Lưu messages vào DB |
| `classic-editor` | Giữ | Tránh Gutenberg phức tạp |
| `all-in-one-seo-pack` | Giữ | SEO |
| `google-analytics-for-wordpress` | Giữ | Analytics |
| `image-optimization` | Giữ | Tối ưu ảnh |
| `breadcrumb-navxt` | Giữ | Breadcrumb nếu cần |
| `elementor` + `elementor-pro` | Deactivate | Không dùng trong theme mới |
| `revslider` | Deactivate | Tự build slider bằng JS |
| `preyantechnosys-webizzy-extras` | Deactivate | Chỉ dùng cho webizzy |
| `one-click-demo-import` | Xóa | Không cần |
| `uichemy` | Xóa | Không cần |
| **ACF Free** | Cài mới | Custom fields cho CPTs |

---

## Mapping HTML → WordPress

| File HTML (kbiz_html_bao/) | WordPress |
|---------------------------|-----------|
| `index.html` | `front-page.php` + trang Home |
| `about-us.html` | `page-about.php` + trang About Us |
| `contact.html` | `page-contact.php` + CF7 form |
| `services.html` | `page-services.php` + trang Services |
| `projects.html` | `page-projects.php` + trang Projects |
| `services-consulting-1.html` | CPT `kbiz_service` — bài viết #1 |
| `services-consulting-2.html` | CPT `kbiz_service` — bài viết #2 |
| `services-consulting-3.html` | CPT `kbiz_service` — bài viết #3 |
| `case-busan.html` | CPT `kbiz_case_study` — bài viết #1 |
| `case-vietnam.html` | CPT `kbiz_case_study` — bài viết #2 |
| `case-supermarket.html` | CPT `kbiz_case_study` — bài viết #3 |
| `case-thinh-vuong.html` | CPT `kbiz_case_study` — bài viết #4 |
| `admins/*.html` | WordPress Admin (có sẵn) |
| `window.READ_MORE_CONFIG` | ACF Repeater field → PHP loop |
| Form + localStorage | Contact Form 7 + CFDB7 |

---

## Chi tiết các Phase

### Phase 1 — Khởi tạo theme skeleton
**Thời gian: 0.5 ngày**

- [x] Tạo thư mục `wp-content/themes/kbiz-theme/`
- [x] Tạo `style.css` với theme header
- [x] Tạo `functions.php` cơ bản:
  - Enqueue Tailwind CDN + main.js + sliders.js
  - Đăng ký 5 CPTs
  - Đăng ký WP Nav Menu `primary`
  - Thêm theme support (title-tag, post-thumbnails, html5)
- [x] Copy `kbiz_html_bao/public/images/` → `kbiz-theme/assets/images/`
- [x] Copy `kbiz_html_bao/public/js/` → `kbiz-theme/assets/js/` (refactor sau)
- [x] Copy `kbiz_html_bao/public/videos/` → `wp-content/uploads/kbiz-videos/`
- [x] Kích hoạt `kbiz-theme`, kiểm tra không có lỗi PHP

---

### Phase 2 — Header & Footer
**Thời gian: 0.5 ngày**

- [x] Tạo `header.php`:
  - Logo link về homepage (`home_url('/')`)
  - `wp_nav_menu()` cho menu primary
  - Dropdown Services dùng Walker hoặc CSS thuần
  - Mobile hamburger toggle
- [x] Tạo `footer.php`:
  - Company info, contact details
  - `wp_footer()`
- [x] Refactor `main.js`: bỏ phần inject HTML, giữ sticky scroll + mobile menu + animations
- [ ] Đăng ký menu trong WP Admin → Appearance → Menus

---

### Phase 3 — Các trang chính
**Thời gian: 2 ngày**

- [x] `front-page.php` ← `index.html`
  - Hero section (static image + gradient)
  - Services cards (3 cards, link đến CPT services)
  - Case Studies slider — `WP_Query` CPT `kbiz_case_study`
  - Projects banner slider — `WP_Query` CPT `kbiz_project`
  - Testimonials carousel — `WP_Query` CPT `kbiz_testimonial`
  - Team/Experts slider — `WP_Query` CPT `kbiz_team`
  - CTA section
- [x] `page-about.php` ← `about-us.html`
  - Hero video section
  - Mission & Vision
  - Photo gallery lightbox (ảnh hardcode hoặc ACF gallery field)
  - Key Differentiators (4 cards)
  - Team grid — `WP_Query` CPT `kbiz_team`
  - CTA section
- [x] `page-services.php` ← `services.html`
  - Hero video
  - Service pillars grid
  - Services cards — `WP_Query` CPT `kbiz_service`
  - CTA section
- [x] `page-projects.php` ← `projects.html`
  - Hero video
  - Projects masonry grid — `WP_Query` CPT `kbiz_project`
  - Case Studies listing — `WP_Query` CPT `kbiz_case_study`
  - Lightbox modal
  - CTA section
- [x] `page-contact.php` ← `contact.html`
  - Contact info (email, phone, address)
  - CF7 shortcode `[contact-form-7 id="..." title="Contact"]`
  - Country phone selector (giữ nguyên JS logic, bỏ localStorage)

---

### Phase 4 — Single templates (CPT detail pages)
**Thời gian: 1.5 ngày**

- [x] `single-kbiz_service.php` ← `services-consulting-*.html`
  - Dùng `template-parts/read-more-layout.php`
  - Loop qua ACF Repeater `sections`
  - Alternating image/text layout như HTML gốc
  - Back link về `/services/`
  - CTA section
- [x] `single-kbiz_case_study.php` ← `case-*.html`
  - Dùng cùng `template-parts/read-more-layout.php`
  - Category label, headline, intro
  - Loop sections với textOnly flag support
  - Back link về `/projects/`
  - CTA section
- [x] `template-parts/read-more-layout.php`
  - PHP thay thế hoàn toàn `read-more-page.js`
  - Nhận data từ ACF fields thay vì `window.READ_MORE_CONFIG`

---

### Phase 5 — Cài ACF & nhập nội dung
**Thời gian: 1 ngày**

- [ ] Cài plugin **Advanced Custom Fields (ACF) Free**
- [ ] Tạo field groups trong ACF:
  - `kbiz_service`: thumbnail, intro, sections (Repeater: title, body, image, caption)
  - `kbiz_case_study`: hero_image, category_label, intro, sections (Repeater)
  - `kbiz_team`: photo, avatar, role, bio
  - `kbiz_testimonial`: quote, author, company
  - `kbiz_project`: image, subtitle
- [ ] Nhập nội dung:
  - 3 bài Services
  - 4 bài Case Studies
  - 6 Team Members
  - 4 Testimonials
  - 10 Projects
- [ ] Upload ảnh vào WP Media Library
- [ ] Tạo 5 Pages: Home, About Us, Contact, Services, Projects
- [ ] Gán Page Template tương ứng cho từng page
- [ ] Cài đặt WP → Reading: Front page = Home

---

### Phase 6 — JS & Dynamic features
**Thời gian: 0.5 ngày**

- [ ] Refactor `sliders.js` — dùng `wp_localize_script` để truyền data từ PHP
- [ ] Kiểm tra và fix carousels (case studies, projects, testimonials, team)
- [ ] Kiểm tra lightbox (gallery about, projects)
- [ ] Kiểm tra video backgrounds (autoplay, loop, muted)
- [ ] Cấu hình CF7 form + email gửi đi
- [ ] Kiểm tra animations (intersection observer, data-animate)

---

### Phase 7 — QA & Cleanup
**Thời gian: 0.5 ngày**

- [ ] Deactivate/xóa plugins không dùng
- [ ] Test responsive trên mobile/tablet
- [ ] Test toàn bộ navigation links, dropdowns
- [ ] Test form liên hệ (gửi + nhận email)
- [ ] Test lightbox + keyboard navigation
- [ ] Kiểm tra PHP 7.4 compatibility (không dùng named arguments, enums, fibers)
- [ ] Kiểm tra không có lỗi PHP notice/warning
- [ ] Tắt `WP_CACHE` trong local dev nếu cần

---

## Timeline

```
Ngày 1     Phase 1 + 2   Theme skeleton, header, footer
Ngày 2-3   Phase 3       5 trang chính
Ngày 4-5   Phase 4       Service & Case Study singles
Ngày 6     Phase 5       ACF setup + nhập nội dung
Ngày 7     Phase 6 + 7   JS, test, cleanup
```

---

## Ghi chú kỹ thuật

- **Tailwind CSS**: Dùng CDN trong dev (`https://cdn.tailwindcss.com`). Sau khi hoàn thiện có thể compile với `npm run build` để tối ưu production.
- **Video backgrounds**: Đặt video tại `wp-content/uploads/kbiz-videos/`, dùng `content_url()` để lấy URL.
- **Animations**: Giữ nguyên Intersection Observer logic từ `shared.js`.
- **Color palette** (khai báo trong Tailwind config):
  ```js
  primary: '#B800FF'
  primary-dark: '#3D0055'
  secondary: '#005E2C'
  mint: '#B7FCD7'
  bg-mint: '#E8FFF3'
  bg-purple: '#E7AAFF'
  ```
- **PHP 7.4 safe**: Không dùng named arguments (`func(name: value)`), enums, fibers, readonly properties — tất cả là PHP 8.0+ trở lên.
- **WP_CACHE**: `wp-config.php` hiện bật `WP_CACHE = true` với path production. Cần tắt hoặc cập nhật path khi chạy local.
