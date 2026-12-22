# POSBANK Home (Replica) — `template-posbank-home.php`

Bản dựng lại **giao diện + chức năng trang chủ `https://posbank.com/`** trong child theme `hello-elementor-child` (Hello Elementor), tự chứa toàn bộ CSS / JS / font / hình ảnh trong `assets/posbank/`.

## 1. Cách dùng

Cách A — xem ngay không cần cấu hình gì thêm:

```
http://posbank-vn.local/?posbank_home=1
```

Cách B — dùng làm trang chủ thật:

1. WP Admin → **Pages → Add New** (ví dụ tiêu đề `Home`).
2. Ở mục **Page Attributes → Template**, chọn **POSBANK Home (Replica)**.
3. **Publish**, rồi vào **Settings → Reading** chọn trang đó làm *Homepage*.
   (Hoặc gán trực tiếp trong cài đặt trang chủ của LocalWP / Elementor.)

> Lưu ý: template này xuất ra **HTML độc lập** (không gọi `get_header()` / `wp_head()` / Elementor) để giữ đúng pixel như posbank.com; vì vậy nó không bị CSS của theme cha hay Elementor ảnh hưởng.

## 2. Cấu trúc file

```
hello-elementor-child/
├── functions.php                 # filter template_include cho ?posbank_home=1
├── template-posbank-home.php     # toàn bộ HTML trang chủ + 3 popup (Copyright / Privacy / Video)
├── style.css                     # (giữ nguyên của child theme)
└── assets/posbank/
    ├── css/
    │   ├── swiper.css            # Swiper (gốc: swiper.css của posbank.com)
    │   ├── base.css              # CSS chính (gộp từ <style> inline của trang chủ posbank.com)
    │   ├── common.css            # CSS dùng chung của posbank.com (đã trỏ @import về file local)
    │   ├── custom.css
    │   ├── fullpage.css          # fullPage.js 4.0.17 (cdnjs)
    │   ├── jquery-ui.css, fontawesome.min.css, bootstrap-icons.css, pretendard.css
    ├── js/
    │   ├── ui.js                 # bundle jQuery 3.4.1 + jQuery UI + AOS (giống site gốc)
    │   ├── swiper.js             # Swiper (bản posbank.com đang dùng)
    │   ├── common.js             # xử lý menu/accordion/tab... của posbank.com
    │   ├── custom.js
    │   ├── fullpage.js           # fullPage.js 4.0.17
    │   └── home.js               # code riêng trang chủ: slider banner (video/ảnh theo thiết bị),
    │                             # slider sản phẩm, sticky header, fullpage scroll, popup, newsletter
    ├── fonts/                    # Pretendard, OpenSans, Inter, Poppins, element-icons, fontawesome, fontello...
    ├── favicon/
    ├── assets/image/...          # icon/ảnh dùng trong HTML + nền section Company + icon header/footer
    └── uploads/...               # ảnh sản phẩm, banner KDS, 4 ảnh tin tức, 2 video banner (.mp4)
```

## 3. Chức năng đã dựng lại (giống posbank.com)

- **Header**: topbar (Login / ENG), logo, GNB có dropdown hover (Products / Company / Support / Marketing / Contact), nút hamburger mở **mobile menu** + submenu (Next/Back/Close), chọn ngôn ngữ, Log-in.
- **Banner chính (Swiper)**: 3 slide (`POSBANK` video, `MAZIC K` video, `KDS` ảnh), autoplay 5s, phân trang dạng thanh, tự chọn media theo thiết bị (`data-pc` / `data-tablet` / `data-mobile`), lazy mount/unmount video như bản gốc.
- **Sản phẩm (Swiper)**: 5 sản phẩm (FORGED, KDS, Mazic Prime, EDGE, PAI), nút prev/next, icon + mô tả, nút View More.
- **Company**: tiêu đề + 4 thẻ số liệu (#1, #120+, #283K, #50M) trên nền ảnh toà nhà.
- **Newsroom**: 4 tin tức (NRF 2027, GITEX Global 2026, RSPA 2026, COMPUTEX 2026) + nút View More / Read More.
- **Footer**: 8 cột link, Newsletter (validate email + thông báo), logo, địa chỉ, mạng xã hội, mở popup **Copyright** / **Privacy Policy**.
- **Điều hướng chấm nổi chữ nhật** (MAIN / PRODUCTS / COMPANY / NEWS) + **fullPage.js** cuộn từng màn ở desktop `>= 1200px`; dưới 1200px tự tắt fullPage để cuộn tự nhiên (tablet / mobile).
- **Popup video** (`#pop-video`) giữ nguyên markup.

## 4. Responsive

- Desktop / laptop `>= 1200px`: bố cục đầy đủ + fullpage scroll + thanh điều hướng nổi.
- Tablet (`~768–1199px`, vd 820×1180): header rút gọn còn logo + hamburger, banner/text scale theo ảnh tablet.
- Mobile (`<= 767px`, vd 390×844): ảnh banner mobile riêng, menu overlay, chữ co theo breakpoint.
- Đã kiểm thử bằng trình duyệt headless ở 1440×900, 820×1180, 390×844: không tràn ngang, giống bản gốc từng pixel (đối chiếu trực tiếp với posbank.com).

## 5. Khác biệt có chủ đích so với posbank.com

- Bỏ các script analytics (GA4, GTM, LinkedIn, AceCounter, Naver) để không gửi dữ liệu ra ngoài khi test local.
- Popup quảng cáo (M3 Mobile...) tải từ API `/json/popup.php` không có ở local → không hiển thị (không ảnh hưởng giao diện tĩnh).
- Nút **Subscribe** local chỉ validate email rồi báo "Subscribed." (không gọi `/json/user.php`); ô **Search** chuyển sang `https://posbank.com/etc/search.php?q=...`.
- Các link nội bộ (sang trang sản phẩm, tin tức, công ty...) được trỏ về `https://posbank.com/...` để bấm không bị 404 trên local; khi cần chuyển thành trang nội bộ của posbank.com.vn thì sửa trực tiếp `href` trong `template-posbank-home.php`.
- Font Klavika của banner vẫn tải từ Typekit (`kitId: auj7vku`) như bản gốc — cần internet; nếu không có mạng sẽ fallback font hệ thống.
- `<meta name="viewport">` dùng `width=device-width, initial-scale=1.0` (cho phép pinch-zoom) thay vì khoá zoom như bản gốc.
- CSS `base.css` vẫn còn rule nền của các trang chi tiết sản phẩm (không dùng tới ở trang chủ) nên các ảnh nền đó không được tải; không gây lỗi hiển thị. Có thể xoá bớt các rule không dùng để gọn hơn.
