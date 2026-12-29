# VNHPRT — Website HPRT Việt Nam (Multimex)

Website chính thức giới thiệu thương hiệu và hệ sinh thái thiết bị in ấn **HPRT tại Việt Nam** (do **Multimex Việt Nam** phân phối), bao gồm danh mục sản phẩm, giải pháp theo ngành, trung tâm tải Driver/ứng dụng, tin tức và hệ thống quản trị nội dung và tiếp nhận báo giá.
---

## 1. Cài đặt và chạy nhanh

### Yêu cầu
- Đã cài đặt **Docker Desktop** (hoặc Docker + Docker Compose).

### Các bước chạy
1. Clone repository về máy:
   ```bash
   git clone https://github.com/MD1809/hprt_multimex.git
   cd hprt_multimex
   ```
2. *(Tùy chọn)* Tạo file `.env` từ `.env.example` nếu muốn đổi cổng hoặc thông tin DB:
   ```bash
   cp .env.example .env
   ```
3. Khởi động hệ thống bằng 1 lệnh:
   ```bash
   docker compose up -d
   ```
   - Lần đầu khởi động, MariaDB sẽ **tự động nạp toàn bộ dữ liệu** từ `docker/db/init.sql` (sản phẩm, danh mục, thương hiệu, tin tức, giải pháp, chính sách, banner và tài khoản quản trị).
4. Truy cập:
   - **Trang người dùng:** `http://localhost:8088` (Bản tiếng Anh: `http://localhost:8088/en/`)
   - **Trang quản trị:** `http://localhost:8088/wp-admin`

---

## 2. Công nghệ & công cụ sử dụng

- **Nền tảng & Ngôn ngữ:** WordPress (PHP 8.2 + Apache), HTML5, CSS3, JavaScript / jQuery.
- **Cơ sở dữ liệu:** MariaDB 10.11 (tự động khởi tạo từ `docker/db/init.sql`).
- **Môi trường chạy:** Docker & Docker Compose (kèm WP-CLI).
- **Kiến trúc tùy biến:**
  - Theme **`vnhprt-ui`**: Giao diện người dùng (Frontend), tích hợp Swiper cho slider sản phẩm/banner.
  - Plugin **`vnhprt-core`**: Quản lý toàn bộ nghiệp vụ dữ liệu (Sản phẩm, Danh mục, Giải pháp, Thương hiệu, Tin tức, Chính sách, Thư viện, Ứng dụng, Yêu cầu báo giá) và tùy biến giao diện Admin.
- **Đa ngôn ngữ:** **Polylang** kết hợp bộ từ điển server-side (`vi.php` / `en.php`) cho cả trang người dùng và trang quản trị.
