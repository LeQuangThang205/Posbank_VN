# HƯỚNG DẪN QUẢN TRỊ WEBSITE POSBANK VIỆT NAM

Tài liệu bàn giao cho **Quản trị viên (`Administrator`)** của **Multimex Việt Nam** vận hành website `posbank.com.vn`.

> Website sử dụng mô hình **1 Trang khách (Frontend) + 1 Role quản trị duy nhất (`Administrator` toàn quyền)**. Đội Sale và Kỹ thuật tiếp nhận yêu cầu trực tiếp qua email gửi từ **FluentSMTP**.

---

## 1. Quản trị Sản phẩm (`Sản phẩm POSBANK`)

Đường dẫn trong WP Admin: **Sản phẩm POSBANK → Tất cả sản phẩm / Thêm sản phẩm**.

### 1.1. Thêm, Sửa, Xóa & Nhân bản nhanh
- **Thêm / Sửa:** Nhập tên sản phẩm, chọn **Ảnh đại diện (Featured Image)** ở cột phải, điền nội dung chi tiết ở trình soạn thảo, sau đó điền các ô **Chi tiết Sản phẩm POSBANK (ACF Free)** bên dưới.
- **Nhân bản nhanh (Duplicate):** Rê chuột vào 1 sản phẩm trong danh sách → bấm **Nhân bản** để tạo bản nháp mới giữ nguyên thông tin, rồi đổi tên / model / ảnh cho dòng máy tương tự.
- **Thứ tự hiển thị (`pb_sort_order`):** Mặc định là `100`. Số càng nhỏ sẽ hiển thị càng trước trong trang `/san-pham/` và trang danh mục.

### 1.2. Phân loại Taxonomy
- **Danh mục sản phẩm (`posbank_product_cat` — 11 nhóm chuẩn):** `All-in-One POS`, `Kiosk`, `Panel PC`, `KDS`, `Tablet`, `Table Ordering`, `Box PC`, `POS Monitor`, `POS Printer`, `Linerless Printer`, `Peripherals`.
- **Dòng sản phẩm (Series):** VD `FORGED Series`, `MAZIC Series`, `APEXA Series`.
- **Hệ điều hành:** VD `Windows`, `Android`.
- **Nhãn nổi bật (Badge):** VD `NEW`, `BEST`, `OEM-ODM` (hiển thị góc trên ảnh sản phẩm).

### 1.3. Quy ước nhập liệu các trường ACF Free quan trọng
- **`pb_highlights` (Điểm mạnh nổi bật):** Mỗi dòng 1 ý theo cú pháp:
  ```text
  Tên icon | Nội dung ngắn
  ```
  Ví dụ:
  ```text
  ico-versatile-list99.png | Thân nhôm đúc nguyên khối
  ico-versatile-list52.png | Bộ xử lý Intel thế hệ 13
  ```
  *(Có thể để trống tên icon nếu muốn dùng icon dấu tích mặc định.)*
- **`pb_gallery`:** Tải tối đa 5 ảnh phụ (`img_1` .. `img_5`) để hiển thị gallery nhiều góc ảnh + Lightbox phóng to.
- **`pb_datasheet_file`:** Tải trực tiếp file PDF Datasheet (hiển thị nút **Tải Datasheet** trên trang chi tiết).
- **5+1 nhóm thông số kỹ thuật (`pb_spec_system`, `pb_spec_display`, `pb_spec_interface`, `pb_spec_power`, `pb_spec_physical`, `pb_spec_options`):** Mỗi dòng 1 thông số đa phiên bản theo cú pháp:
  ```text
  Nhãn | Giá trị bản 1 | Giá trị bản 2
  ```
  Ví dụ:
  ```text
  CPU | Intel Core i5 Gen 13 | Intel Core i3 Gen 13
  RAM | 8GB / 16GB DDR4 | 8GB DDR4
  ```
- **4 chỉ số màn hình nổi bật (`pb_display_metrics`):** Mỗi dòng `Giá trị lớn | Nhãn phụ` (VD: `15.6" | TFT LCD / PCAP Touch`, `300 cd/m² | Độ sáng màn hình`).
- **Các phiên bản CPU / Cấu hình (`pb_cpu_variants`):** Mỗi dòng `Mã phiên bản | Thông số CPU` (VD: `MAZIC PRIME-1560 RL | Intel Core i3-1315U / i5-1335U`).
- **Kiểu lắp đặt & Ứng dụng (`pb_applications`):** Mỗi dòng `Tiêu đề | Mô tả ngắn` (VD: `Counter Top | Đặt quầy thu ngân`).
- **Tài liệu liên quan (`pb_related_downloads`)** & **Sản phẩm gợi ý (`pb_related_products`, tối đa 4):** Chọn trực tiếp từ danh sách. Nếu để trống sản phẩm gợi ý, web tự lấy 4 sản phẩm cùng danh mục.

---

## 2. Quản trị Tin tức, Dự án tiêu biểu, Trung tâm tải về & FAQ

### 2.1. Tin tức & Sự kiện (`Tin tức & Dự án`)
- Gắn danh mục `posbank_news_cat` (`Tin tức`, `Hoạt động`, `Dự án`, `Sản phẩm`), chọn Ảnh đại diện và nhập Mô tả ngắn. Hỗ trợ nút **Nhân bản**.

### 2.2. Dự án tiêu biểu (`Dự án tiêu biểu` — `/du-an/`)
- Chọn **Ngành hàng** (`F&B / Nhà hàng`, `Bán lẻ`, `Siêu thị`, `Khách sạn`).
- Điền đủ: `cs_client_name` (Khách hàng), `cs_location` (Khu vực), `cs_year` (Năm triển khai).
- Chọn các model đã lắp đặt ở ô **`cs_used_products`** → trang chi tiết dự án tự hiển thị lưới thẻ sản phẩm POSBANK liên kết thẳng sang trang sản phẩm & nút Báo giá.

### 2.3. Trung tâm tải về (`Trung tâm tải về` — `/trung-tam-tai-ve/`)
- Chọn **Loại tài liệu** (`Catalogue`, `Datasheet`, `Firmware & Drivers`, `Images`, `Manuals & Guides`).
- Gắn **`dl_product_category`** (multi-select) và **`dl_products`** (model áp dụng) để bộ lọc AJAX 3 cấp hoạt động chính xác.
- **Lưu ý dung lượng file:**
  - File **PDF nhẹ (Catalogue / Datasheet / Manual):** tải trực tiếp lên ô `dl_file_upload`.
  - File **Driver / Firmware / bộ ảnh nặng:** nên tải lên Google Drive / CDN hãng và dán đường dẫn vào ô **`dl_external_url`** (hệ thống tự ưu tiên `dl_external_url` trước `dl_file_upload`).

### 2.4. Câu hỏi thường gặp (`Câu hỏi FAQ` — `/faq/`)
- Chọn **Chủ đề FAQ** (`Phần cứng POS`, `Màn hình & Cảm ứng`, `Nguồn & Khởi động`, `Driver & Phần mềm`, `Bảo hành Multimex`).
- Bật **`faq_is_top10`** để ghim vào khối **Top 10 câu hỏi phổ biến** đầu trang `/faq/`.
- Chỉnh **`faq_order`** (mặc định `100`, số nhỏ lên trước).

---

## 3. Cập nhật thông tin động (`POSBANK VN` Settings)

Vào **WP Admin → POSBANK VN** (2 tab):

- **Tab 1 — Thông tin Multimex & Liên hệ:**
  - Tên pháp nhân, Tên ngắn, Mã số thuế, Website, Facebook, Zalo OA (nếu để trống Zalo sẽ tự ẩn nút Zalo nổi).
  - Hotline, Tel Hà Nội, Tel TP.HCM, **Email Kinh doanh (`email_sales`)**, **Email Kỹ thuật (`email_support`)**.
  - **Địa chỉ 3 chi nhánh & Google Maps (`map_hn`, `map_dn`, `map_hcm`):** có thể dán URL Embed hoặc cả thẻ `<iframe>` (hệ thống tự trích URL an toàn). **Lưu ý trước Go-Live: kiểm tra & chốt lại chính xác địa chỉ chi nhánh Đà Nẵng và TP.HCM.**
  - **Cấu hình Form:** `ff_quote_form_id` và `ff_tech_form_id` (để `0` để dùng mặc định: Báo giá dùng Fluent Forms, Kỹ thuật dùng Form PHP có upload ≤ 5MB).
- **Tab 2 — Trang chủ & Marketing:**
  - **Hero Banner Slider (5 slide):** bật/tắt, chọn ảnh Desktop/Mobile bằng Media Uploader, tiêu đề, mô tả, chữ & link CTA.
  - **4 ô số liệu thương hiệu** (hiển thị cả Trang chủ và `/gioi-thieu/`).
  - **Popup thông báo sự kiện:** bật/tắt, ảnh, tiêu đề, link đích (khách bấm *"Không hiển thị lại hôm nay"* sẽ ẩn đến ngày hôm sau).
  - **GA4 Measurement ID** (dạng `G-XXXXXXXXXX`) và **Google Search Console token** (tự trích `content` nếu dán cả thẻ `<meta>`).

---

## 4. Cấu hình FluentSMTP & Xuất dữ liệu Form

### 4.1. Cấu hình FluentSMTP gửi mail thật
1. Vào **Settings → FluentSMTP → Add Connection**.
2. Chọn nhà cung cấp email (Google Workspace/Gmail, Microsoft 365 hoặc *Other SMTP* của công ty).
3. Nhập thông tin máy chủ SMTP, cổng (587 TLS hoặc 465 SSL), tài khoản và mật khẩu ứng dụng.
4. Đặt **From Email** trùng với email SMTP đã xác thực, **From Name:** `POSBANK Việt Nam – Multimex`.
5. Chuyển sang tab **Email Test** gửi thử 1 email kiểm tra vào hộp thư thực tế.

### 4.2. Xem & Xuất Excel dữ liệu Form
- **Form 1 — Tư vấn & Báo giá (`/lien-he-bao-gia/`):**
  - Vào **Fluent Forms → Entries** → chọn form *POSBANK VN – Tư vấn & Báo giá* → bấm **Export (CSV / Excel)**.
- **Form 2 — Hỗ trợ kỹ thuật (`/lien-he-ky-thuat/`) & Newsletter Footer:**
  - Vào **Yêu cầu tư vấn** → dùng dropdown lọc (`Báo giá / Tư vấn`, `Hỗ trợ kỹ thuật`, `Đăng ký bản tin`) → bấm nút **Xuất CSV (Excel)** (file xuất chuẩn UTF-8 BOM mở tiếng Việt đẹp trên Microsoft Excel).

---

## 5. Quy trình đóng gói & Go-Live lên `posbank.com.vn`

1. **Rà soát nội dung cuối cùng trên Local:** kiểm tra địa chỉ Đà Nẵng/TP.HCM, số Hotline/Email, dữ liệu sản phẩm/tài liệu/FAQ/dự án mẫu đã thay bằng dữ liệu chính thức.
2. **Đóng gói bản backup:** vào **All-in-One WP Migration → Export → Export To → File**, tải file `.wpress` về máy.
3. **Import lên hosting thật (`posbank.com.vn`):**
   - Cài WordPress sạch trên hosting → cài & kích hoạt **All-in-One WP Migration** → **Import** file `.wpress`.
   - Đợi hoàn tất, đăng nhập lại bằng tài khoản `Administrator`.
4. **Cấu hình bắt buộc sau Import:**
   - **Bật SSL / HTTPS:** đảm bảo Settings → General dùng `https://posbank.com.vn`.
   - **Làm mới đường dẫn tĩnh:** vào **Settings → Permalinks** → chọn *Post name* (`/%postname%/`) → bấm **Save Changes** (bấm 2 lần nếu cần) để tránh lỗi 404.
   - **Cài plugin SEO:** cài **Rank Math** hoặc **Yoast SEO** (theme sẽ tự động tắt thẻ `meta description`, Open Graph và `Organization` Schema của theme để không bị trùng lặp).
   - **Nộp Sitemap & xác minh Google Search Console:** dán token xác minh vào *POSBANK VN → Trang chủ & Marketing* (hoặc trong plugin SEO), nộp sitemap `/sitemap_index.xml` (hoặc `/wp-sitemap.xml`).
   - **Kiểm tra gửi mail thật:** cấu hình **FluentSMTP** bằng email tên miền `@multimex.com.vn` / `@posbank.com.vn`, gửi thử cả Form Báo giá và Form Kỹ thuật (có đính kèm file PDF/PNG).
   - **Tắt `WP_DEBUG_DISPLAY`** trong `wp-config.php` trên môi trường production (nếu đang bật).
