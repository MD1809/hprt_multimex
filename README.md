# VNHPRT — Website HPRT Việt Nam (Multimex)

Dự án WordPress chạy trên Docker với giao diện (`vnhprt-ui`) và plugin nghiệp vụ (`vnhprt-core`) tách biệt theo chuẩn WordPress, đi kèm sẵn cơ sở dữ liệu mẫu (`docker/db/init.sql`) và thư viện ảnh (`wp-content/uploads/`).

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
   - **Trang người dùng:** `http://localhost:8088`
   - **Trang quản trị:** `http://localhost:8088/wp-admin`

---

## 2. Cấu trúc dự án

```text
vnhprt/
├── docker-compose.yml               # Cấu hình MariaDB, WordPress, WP-CLI
├── docker/
│   ├── uploads.ini                  # Giới hạn dung lượng upload PHP
│   └── db/init.sql                  # Database dump tự động nạp khi khởi tạo
└── wp-content/
    ├── uploads/                     # Toàn bộ ảnh sản phẩm, thương hiệu, banner
    ├── themes/vnhprt-ui/            # Giao diện người dùng (Frontend)
    │   ├── front-page.php ...       # Template chuẩn WordPress (trỏ sang pages/)
    │   ├── pages/                   # Giao diện từng trang (home, products-list, ...)
    │   └── assets/                  # CSS, JS, logo và ảnh tĩnh giao diện
    └── plugins/vnhprt-core/         # Plugin nghiệp vụ & Quản trị (Admin)
        ├── vnhprt-core.php          # File khởi tạo plugin
        ├── models/                  # Đăng ký Post Types, Taxonomies, Meta
        ├── controllers/
        │   ├── admin/               # Mỗi trang Admin có 1 controller riêng
        │   │   ├── AdminLayoutController.php     # Khung Admin, menu, login dùng chung
        │   │   ├── DashboardPageController.php   # Trang Tổng quan
        │   │   ├── BannersPageController.php     # Trang cấu hình Banner
        │   │   ├── CategoriesPageController.php  # Trang Danh mục & Ngành ứng dụng
        │   │   ├── ProductsPageController.php    # Trang Sản phẩm
        │   │   ├── BrandsPageController.php      # Trang Thương hiệu
        │   │   ├── NewsPageController.php        # Trang Tin tức
        │   │   ├── SolutionsPageController.php   # Trang Giải pháp
        │   │   ├── PoliciesPageController.php    # Trang Chính sách
        │   │   ├── InquiriesPageController.php   # Trang Yêu cầu báo giá
        │   │   └── UsersPageController.php       # Trang Thành viên
        │   └── public/
        │       └── QuoteFormController.php       # Xử lý form báo giá từ frontend
        ├── views/                   # Giao diện các màn hình Admin tùy biến
        └── assets/                  # CSS, JS dùng cho Admin & trang đăng nhập
```

---

## 3. Sao lưu lại Database khi cần

Khi có dữ liệu mới trong Admin và muốn cập nhật lại file `docker/db/init.sql` cho máy khác:
```bash
docker exec hprt_vn_db mariadb-dump -uhprt_user -phprt_secret_2026 --default-character-set=utf8mb4 --single-transaction --routines --triggers hprt_vn > docker/db/init.sql
```
