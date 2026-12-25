# VNHPRT – Website HPRT Việt Nam (`hprt.com.vn`)

Website giới thiệu sản phẩm, giải pháp và tiếp nhận báo giá cho **HPRT Việt Nam** (phân phối bởi **Multimex Việt Nam**), chạy trên **Docker** + **WordPress** + **MariaDB**.

## 1. Yêu cầu trước khi chạy
- Đã cài đặt và mở sẵn **Docker Desktop** (hỗ trợ `docker compose`).
- Windows PowerShell.

## 2. Cài đặt & Khởi chạy lần đầu
Mở PowerShell tại thư mục gốc của dự án (`vnhprt`) và chạy:

```powershell
cd vnhprt
.\scripts\bootstrap-wp.ps1
```

*(Nếu PowerShell báo chặn script, chạy lệnh: `powershell -ExecutionPolicy Bypass -File .\scripts\bootstrap-wp.ps1`)*

Script sẽ tự động:
1. Khởi tạo container **MariaDB 10.11** và **WordPress (PHP 8.2 + Apache)**.
2. Cài đặt WordPress tiếng Việt, kích hoạt plugin `vnhprt-core` và theme `vnhprt-ui`.
3. Nạp sẵn toàn bộ danh mục, sản phẩm, giải pháp, hình ảnh và trang mẫu.

## 3. Truy cập hệ thống
* **Website người dùng:** `http://localhost:8088/`
* **Trang quản trị (Admin):** `http://localhost:8088/wp-admin/`
* **Tài khoản Admin mặc định:** `admin` / `Multimex@2026` *(đổi mật khẩu trước khi đưa lên production)*.

*(Có thể copy `.env.example` thành `.env` nếu muốn đổi cổng `WP_PORT` hoặc thông tin database).*

## 4. Bật / Tắt ở những lần sau
Sau khi đã cài đặt xong lần đầu, những lần sau chỉ cần dùng:

```powershell
# Bật dự án
docker compose up -d db wordpress

# Tắt dự án (giữ nguyên dữ liệu)
docker compose stop
```

## 5. Cấu trúc chính
* `wp-content/plugins/vnhprt-core/`: Backend & Giao diện trang quản trị (`models/`, `controllers/`, `views/`, `assets/`).
* `wp-content/themes/vnhprt-ui/`: Giao diện website người dùng (`pages/`, `assets/`, `header.php`, `footer.php`).
* `scripts/` & `data/`: Script khởi tạo và dữ liệu mẫu ban đầu.
* `docker-compose.yml`: Cấu hình Docker Stack.
