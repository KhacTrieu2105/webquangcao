# ADMARKET - Outdoor Advertising Marketplace (OOH)

Website thương mại điện tử mua bán và cho thuê vị trí biển quảng cáo ngoài trời (OOH Advertising Marketplace) xây dựng trên **Laravel 12**, **MySQL 8**, **Blade**, **Bootstrap 5**, **Leaflet.js + OpenStreetMap**.

## Yêu cầu hệ thống
- **PHP >= 8.2** (kèm các extension: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer 2.x**
- **MySQL 8.0**

## Hướng dẫn cài đặt & chạy dự án

### 1. Di chuyển vào thư mục dự án
```bash
cd C:\Users\DELL\.gemini\antigravity\scratch\admarket
```

### 2. Cài đặt dependencies (nếu chưa có thư mục `vendor`)
```bash
composer install
```

### 3. Cấu hình cơ sở dữ liệu `.env`
Tạo database MySQL tên `admarket`, sau đó kiểm tra file `.env`:
```env
APP_NAME=ADMARKET
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admarket
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Tạo Key, chạy Migration & Seeder dữ liệu mẫu
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### 5. Khởi chạy máy chủ phát triển
```bash
php artisan serve
```
Truy cập: `http://127.0.0.1:8000`

### 6. Chạy kiểm thử tự động (PHPUnit)
```bash
php artisan test
```

## Tài khoản mẫu (Seeder)
| Vai trò | Email | Mật khẩu | Khu vực |
|---|---|---|---|
| **Admin** | `admin@admarket.vn` | `Admin@123` | `/admin` |
| **Đối tác / Người bán** | `seller@admarket.vn` | `Seller@123` | `/seller` |
| **Khách hàng** | `customer@admarket.vn` | `Customer@123` | `/` & `/account/orders` |

## Cấu hình mở rộng (Tùy chọn)
- **VNPay / MoMo**: Điền `VNPAY_TMN_CODE`, `VNPAY_HASH_SECRET`, `MOMO_PARTNER_CODE`, `MOMO_ACCESS_KEY`, `MOMO_SECRET_KEY` trong `.env`. Nếu chưa cấu hình, hệ thống tự động hỗ trợ thanh toán chuyển khoản (tải biên lai) và chế độ Sandbox kiểm thử.
- **Bản đồ**: Mặc định sử dụng **Leaflet.js + OpenStreetMap + Nominatim** miễn phí không cần API Key. Có thể bổ sung `GOOGLE_MAPS_API_KEY` trong `.env` khi triển khai thực tế.
