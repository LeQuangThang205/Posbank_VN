# POSBANK Việt Nam — WordPress Child Theme (`hello-elementor-child`)

Custom WordPress Child Theme (phát triển trên nền **Hello Elementor**) cho website phân phối thiết bị phần cứng B2B của **POSBANK Việt Nam (Multimex)** (`posbank.com.vn`), đồng bộ nhận diện hãng POSBANK Hàn Quốc và tối ưu quy trình quản trị, tìm kiếm thiết bị, tài liệu kỹ thuật cùng tiếp nhận yêu cầu B2B tại Việt Nam.

> **Trạng thái:** Sẵn sàng kiểm thử UAT & triển khai thực tế (Go-Live) — v1.0.21 (`POSBANK_VN_SETUP_VERSION = 1.0.14`).

---

## Tech Stack

- **CMS / Nền tảng:** WordPress (Child Theme `hello-elementor-child`, kế thừa `hello-elementor`)
- **Quản trị dữ liệu:** Advanced Custom Fields (ACF Free) — có lớp fallback tương thích ngược với meta cũ `_pbvn_*`
- **Form & Email:** Fluent Forms (Free) + FluentSMTP (kết hợp Form PHP nội bộ bảo mật cho luồng upload file)
- **Frontend:** PHP template module hóa, Vanilla JS (không phụ thuộc jQuery cho các luồng mới), CSS responsive tiền tố `.pbvn-*`
- **Triển khai & Đóng gói:** LocalWP (môi trường phát triển), All-in-One WP Migration (đóng gói chuyển server)

---

## Kiến trúc mã nguồn

Toàn bộ logic nghiệp vụ được tách riêng vào thư mục `inc/` theo nguyên tắc đơn nhiệm, dùng thống nhất tiền tố hàm `posbank_vn_*`, tiền tố CPT/Taxonomy `posbank_*` và tiền tố CSS `.pbvn-*`.

```text
hello-elementor-child/
├── functions.php                       # Bootstrap theme, enqueue có điều kiện, redirect 301, hằng phiên bản
├── style.css                           # Khai báo Child Theme WordPress
├── front-page.php                      # Điều hướng trang chủ
├── template-posbank-home.php           # Trang chủ động (Hero Slider, Sản phẩm, Giải pháp, Số liệu, Tin tức)
├── search.php                          # Tìm kiếm toàn site trên 5 CPT + khớp mã model
├── 404.php                             # Trang lỗi 404
├── archive-posbank_product.php         # Danh sách /san-pham/ + bộ lọc AJAX 4 tiêu chí
├── taxonomy-posbank_product_cat.php    # Danh mục sản phẩm (tự chọn sẵn bộ lọc hiện tại)
├── single-posbank_product.php          # Chi tiết sản phẩm chuẩn POSBANK (hiển thị dọc đầy đủ)
├── archive-posbank_case_study.php      # Danh sách Dự án tiêu biểu (/du-an/)
├── taxonomy-posbank_case_industry.php  # Lọc dự án theo 4 ngành hàng
├── single-posbank_case_study.php       # Chi tiết dự án + thiết bị POSBANK đã triển khai
├── archive-posbank_news.php            # Tin tức & Sự kiện
├── taxonomy-posbank_news_cat.php       # Lọc tin tức theo danh mục
├── single-posbank_news.php             # Chi tiết tin tức & sự kiện
├── page-*.php                          # Các trang tĩnh/nghiệp vụ (giới thiệu, chứng nhận, lĩnh vực,
│                                       #   phân phối VN, IoT, OEM/ODM, MDM, hỗ trợ, tải về, FAQ,
│                                       #   liên hệ, báo giá, kỹ thuật, chính sách bảo mật)
├── inc/
│   ├── cpt.php                         # Đăng ký CPT & Taxonomy
│   ├── acf-fields.php                  # Khai báo field groups ACF Free (6 nhóm thông số, metrics, CPU...)
│   ├── meta.php                        # Meta box tương thích ngược & hiển thị chi tiết posbank_lead
│   ├── catalog-data.php                # Đọc 30 dòng máy (46 model thật) từ posbank-official-products.json
│   ├── setup.php                       # Auto-seed idempotent trang, sản phẩm, tải về, FAQ, dự án
│   ├── site-settings.php               # Trang cấu hình POSBANK VN (Settings API: 2 tab)
│   ├── helpers.php                     # Helper URL trung tâm, dữ liệu 63 tỉnh/TP, parser thông số, map URL
│   ├── home-sections.php               # Render các khối động trang chủ (Hero, Giải pháp, Số liệu)
│   ├── layout.php                      # Mega Menu 8 nhóm, Mobile Menu, Footer, Popup, Floating Actions
│   ├── product-render.php              # Query & render dùng chung (SSR + AJAX) cho sản phẩm & tài liệu
│   ├── support-render.php              # Query & render dùng chung cho Trung tâm tải về & FAQ
│   ├── case-study-render.php           # Query & render thẻ Dự án tiêu biểu & dự án liên quan
│   ├── ajax-handlers.php               # AJAX endpoints có nonce & sanitize đầy đủ
│   ├── leads.php                       # Xử lý Form kỹ thuật, upload bảo mật, rate limit & xuất CSV
│   ├── fluent-forms-integration.php    # Tự khởi tạo Form Báo giá Fluent Forms + 2 email notification
│   ├── duplicate-post.php              # Chức năng nhân bản nhanh sản phẩm/nội dung trong WP Admin
│   ├── seo-schema.php                  # Meta/OG (nhường Rank Math/Yoast) & 4 Schema JSON-LD
│   └── security-perf.php               # Tắt XML-RPC, Security Headers, chặn REST /users, decoding async
├── assets/posbank/
│   ├── css/posbank-vn.css              # Stylesheet chính & responsive (<= 1024px, 768px, 480px)
│   └── js/
│       ├── admin-settings.js           # Tương tác trang cấu hình WP Admin
│       ├── pbvn-frontend.js            # Search overlay, Event popup, tab bản đồ 3 chi nhánh, Newsletter AJAX, prefill ?model=, kiểm tra file <= 5MB
│       ├── home.js                     # Tích hợp fullPage & slider trang chủ
│       ├── product-filter.js           # Lọc sản phẩm AJAX + đồng bộ URL history.replaceState()
│       ├── product-single.js           # Gallery switcher, Lightbox Zoom, Sticky Section Nav
│       ├── download-filter.js          # Lọc phụ thuộc 3 cấp (debounce 350ms, chống race-condition)
│       ├── faq-accordion.js            # Accordion ARIA + tìm nhanh hỗ trợ tiếng Việt không dấu
│       └── posbank-vn.js               # Tiện ích UI chung
└── HUONG-DAN-QUAN-TRI.md               # Tài liệu bàn giao quản trị & Go-Live cho Multimex
```

---

## Mô hình dữ liệu

- **5 Custom Post Types nội dung chính:** `posbank_product`, `posbank_news`, `posbank_case_study`, `posbank_download`, `posbank_faq`
- **1 CPT lưu trữ yêu cầu:** `posbank_lead` (lưu yêu cầu hỗ trợ kỹ thuật kèm mã tiếp nhận, đăng ký bản tin và fallback báo giá)
- **8 Taxonomies:** `posbank_product_cat` (12 nhóm sản phẩm), `posbank_product_series`, `posbank_product_os`, `posbank_product_badge`, `posbank_news_cat` (4 nhóm tin tức), `posbank_download_type` (5 nhóm), `posbank_faq_cat` (5 nhóm), `posbank_case_industry` (4 ngành)

---

## Điểm nhấn kỹ thuật

1. **Lọc AJAX dùng chung SSR & chống race-condition**
   - Trang `/san-pham/` lọc kết hợp 4 tiêu chí (`cat`, `series`, `os`, `kw` khớp cả mã model) qua `posbank_vn_filter_products`, tách hàm render dùng chung trong `inc/product-render.php` để SSR và AJAX xuất cùng một cấu trúc HTML và đồng bộ URL bằng `history.replaceState()`.
   - Trang `/trung-tam-tai-ve/` lọc phụ thuộc 3 cấp (**Loại tài liệu → Danh mục SP → Model** + từ khóa), có debounce 350ms và chống ghi đè kết quả khi người dùng thao tác nhanh.

2. **Truy vấn chính xác ID trong dữ liệu serialized của ACF Free**
   - Các trường `dl_product_category` / `dl_products` được ACF lưu dạng serialized array trong `wp_postmeta`. Hàm `posbank_vn_build_acf_id_meta_clause()` xây dựng điều kiện khớp chính xác dạng scalar, chuỗi `"id"` và integer trong serialized array — tránh lỗi khớp nhầm ID gần giống (ví dụ `4` trùng `14` hoặc `40`).

3. **Trang chi tiết sản phẩm đa phiên bản chuẩn hãng**
   - Hiển thị dọc nối tiếp gồm: Sibling Model Bar (chuyển nhanh model cùng danh mục), Gallery + Lightbox Zoom (bàn phím Arrow/Esc), Sticky Section Nav, 4 thẻ chỉ số màn hình, Features Showcase xen kẽ ảnh–chữ, CPU Variants, bảng Thông số kỹ thuật **6 nhóm** (`System`, `Display`, `Interface`, `Power`, `Physical & Environmental`, `Options & Peripherals`), Tài liệu liên kết 2 chiều và sản phẩm liên quan.

4. **Xử lý 2 Form nghiệp vụ linh hoạt theo giới hạn Fluent Forms Free**
   - Khảo sát thực tế **Fluent Forms Free 7.0.1** khóa trường `input_file` cho bản Pro → Form **Tư vấn & Báo giá** (`/lien-he-bao-gia/`) chạy Fluent Forms (tự khởi tạo 1 lần kèm 2 email notification + PHP fallback), còn Form **Hỗ trợ kỹ thuật** (`/lien-he-ky-thuat/`) dùng PHP nội bộ hỗ trợ upload ảnh/log (whitelist `.jpg`, `.jpeg`, `.png`, `.pdf`, `.zip`, `wp_check_filetype_and_ext()`, tối đa `5MB`), cấp mã `PBVN-TECH-YYYYMMDD-XXXX`, kèm honeypot, rate limit theo IP và **Xuất CSV (Excel)** chuẩn UTF-8 BOM chống CSV Formula Injection.

5. **SEO, Schema JSON-LD & Gia cố bảo mật**
   - `inc/seo-schema.php` tự xuất meta description, canonical, Open Graph và 4 Schema JSON-LD (`Organization`, `Product`, `FAQPage`, `BreadcrumbList`) với static guard chống in trùng và cờ `JSON_HEX_*`, đồng thời **tự nhường quyền meta** khi site cài Rank Math hoặc Yoast SEO.
   - `inc/security-perf.php` tắt XML-RPC, gỡ `X-Pingback` & `wp_generator`, thiết lập Security Headers (`nosniff`, `SAMEORIGIN`, `strict-origin-when-cross-origin`), chặn `/wp-json/wp/v2/users` với khách chưa đăng nhập và bổ sung `decoding="async"`.
   - `inc/helpers.php` lọc URL `<iframe>` Google Maps chỉ chấp nhận `https://` (`esc_url(..., ['https'])`).

6. **Auto-seed an toàn & Không hardcode domain**
   - `inc/setup.php` tự tạo trang, seed có điều kiện (30 dòng máy / 46 model hiển thị thật từ `posbank.com`, 6 tài liệu, 8 FAQ, 4 dự án tiêu biểu) và đồng bộ ảnh thật cục bộ tại `assets/posbank/products/`.
   - Toàn bộ đường dẫn nội bộ dùng `home_url()` / `get_permalink()` (0 chuỗi hardcode `posbank-vn.local`), chuyển hướng 301 đường dẫn cũ (`/ve-posbank/` → `/gioi-thieu/`, `/iot/` → `/giai-phap-iot/`).

---

## Cài đặt & Chạy môi trường Local

1. Chuẩn bị WordPress (khuyến nghị **LocalWP**), cài & kích hoạt parent theme **Hello Elementor**.
2. Cài các plugin: **Advanced Custom Fields (Free)**, **Fluent Forms**, **FluentSMTP**, **Elementor** *(tùy chọn: All-in-One WP Migration để đóng gói)*.
3. Clone/copy thư mục này vào `wp-content/themes/hello-elementor-child` và kích hoạt trong **Giao diện → Giao diện**.
4. Đặt **Cài đặt → Đường dẫn tĩnh** thành **Tiêu đề bài viết (`/%postname%/`)** và tải lại trang để `inc/setup.php` tự khởi tạo cấu trúc trang, dữ liệu mẫu và Form Báo giá.
5. Xem chi tiết hướng dẫn vận hành, cấu hình `POSBANK VN`, FluentSMTP và quy trình Go-Live tại [`HUONG-DAN-QUAN-TRI.md`](./HUONG-DAN-QUAN-TRI.md).

---

## Kiểm tra chất lượng

- `php -l` trên toàn bộ file `.php` trong child theme: **0 lỗi cú pháp**.
- `node --check` trên toàn bộ 8 file JS tùy biến trong `assets/posbank/js/`: **0 lỗi cú pháp**.
- Quét hardcode domain local (`posbank-vn.local`) trên toàn bộ `.php`, `.css`, `.js`: **0 kết quả**.
- Mọi endpoint AJAX / Form đều xác thực `check_ajax_referer()` / `wp_verify_nonce()`, sanitize đầu vào và escape đầu ra (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).

---

## Ảnh chụp màn hình *(tùy chọn bổ sung)*

<!--
Thêm ảnh giao diện vào thư mục docs/screenshots/ rồi mở comment bên dưới:
- Trang chủ: ![Home](docs/screenshots/home.png)
- Bộ lọc sản phẩm AJAX: ![Products](docs/screenshots/products.png)
- Chi tiết sản phẩm: ![Product Detail](docs/screenshots/product-detail.png)
- Form hỗ trợ kỹ thuật: ![Tech Support](docs/screenshots/tech-support.png)
-->
