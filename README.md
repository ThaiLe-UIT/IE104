# ForestMap - Hệ thống tuyển dụng trực tuyến

Đồ án môn IE104. Trang người dùng viết bằng Laravel 13 + Blade (HTML5, CSS3, Bootstrap 5, jQuery), trang quản trị dùng Filament 5, cơ sở dữ liệu MySQL 8.4. Chạy bằng Docker nên không cần cài PHP hay MySQL trên máy.

## 1. Cần cài trước

| Phần mềm | Ghi chú |
|---|---|
| [Git](https://git-scm.com/downloads) | Để clone code |
| [Docker Desktop](https://www.docker.com/products/docker-desktop/) | Bật Docker Desktop lên trước khi chạy lệnh |

Kiểm tra:

```bash
git --version
docker compose version
```

## 2. Cài đặt lần đầu

```bash
git clone git@github.com:ThaiLe-UIT/IE104.git
cd IE104

# Build image và chạy app + MySQL
docker compose up -d --build
```

Lần chạy đầu tiên, container `app` sẽ tự làm các việc sau:
1. Tạo file `.env` từ `.env.example`.
2. Chạy `composer install`, mất vài phút.
3. Tạo `APP_KEY`.
4. Tạo link `storage`.
5. Chạy migrate.

Xem tiến trình bằng lệnh:

```bash
docker compose logs -f app
```

Khi log hiện dòng `Server running on [http://0.0.0.0:8000]` thì bấm `Ctrl + C` để thoát xem log (app vẫn chạy), rồi **tạo dữ liệu demo**:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Mở http://localhost:8080.

### Cổng 8080 hoặc 3306 đã bị chiếm?

Lỗi có dạng `Bind for 0.0.0.0:8080 failed: port is already allocated`. Đổi cổng khi chạy:

```bash
APP_PORT=8088 DB_FORWARD_PORT=3307 docker compose up -d
```

Sau đó mở http://localhost:8088. Muốn khỏi gõ lại lần sau, thêm 2 dòng `APP_PORT=8088` và `DB_FORWARD_PORT=3307` vào file `.env`.

Trên Windows PowerShell, chạy `$env:APP_PORT=8088; docker compose up -d`.

## 3. Đường dẫn

| Trang | URL |
|---|---|
| Trang người dùng (khách, ứng viên, nhà tuyển dụng) | http://localhost:8080 |
| Trang nhà tuyển dụng | http://localhost:8080/recruiter |
| Trang quản trị (Filament) | http://localhost:8080/admin |
| Bản thiết kế HTML tĩnh | http://localhost:8080/frontend/ |

Bản HTML tĩnh nạp header/footer bằng jQuery nên phải mở qua server như trên, không mở được bằng cách bấm đúp file.

## 4. Tài khoản demo

Mật khẩu chung: `password`

| Vai trò | Email | Ghi chú |
|---|---|---|
| Admin | admin@forestmap.com | Đăng nhập tại `/admin` |
| Nhà tuyển dụng | hr@techvn.com | Công ty đã duyệt, có tin và hồ sơ ứng tuyển |
| Nhà tuyển dụng | hr@abcmanufacturing.com | Công ty **chờ duyệt**, dùng để demo luồng Admin duyệt |
| Ứng viên | an.nguyen@example.com | Đã có CV và đã ứng tuyển vài tin |

## 5. Lệnh hay dùng

| Việc | Lệnh |
|---|---|
| Bật project | `docker compose up -d` |
| Tắt project | `docker compose down` |
| Xoá sạch DB và tạo lại dữ liệu demo | `docker compose exec app php artisan migrate:fresh --seed` |
| Chạy kiểm thử | `docker compose exec app php artisan test` |
| Format code | `docker compose exec app vendor/bin/pint` |
| Lệnh artisan bất kỳ | `docker compose exec app php artisan <lệnh>` |
| Xem log app | `docker compose logs -f app` |
| Xoá cả dữ liệu MySQL | `docker compose down -v` |

Sau khi `git pull` code mới, chạy:

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan migrate
```

Nếu có lỗi do dữ liệu cũ, chạy lại lệnh `migrate:fresh --seed` ở bảng trên.

Kết nối MySQL bằng TablePlus, DBeaver…: host `127.0.0.1`, port `3306` (hoặc `DB_FORWARD_PORT`), database `laravel`, user `laravel` / `secret`, root `root`.

Email quên mật khẩu không gửi thật (`MAIL_MAILER=log`). Link đặt lại mật khẩu nằm trong file `storage/logs/laravel.log`.

## 6. Xử lý lỗi thường gặp

| Lỗi | Cách xử lý |
|---|---|
| `port is already allocated` | Đổi cổng, xem mục 2 |
| Trang trắng hoặc lỗi 500 ngay sau khi chạy | `composer install` chưa xong. Đợi rồi xem `docker compose logs -f app` |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL chưa sẵn sàng. Đợi 10 giây rồi tải lại trang |
| `Base table or view not found` | Chưa migrate: `docker compose exec app php artisan migrate --seed` |
| Không thấy ảnh avatar/logo vừa upload | `docker compose exec app php artisan storage:link` |
| Trang `/admin` không có CSS | `docker compose exec app php artisan filament:upgrade` |
| Đăng nhập Admin ở trang người dùng thì bị chuyển sang `/admin` | Đúng thiết kế: Admin chỉ dùng trang quản trị |
| Mở `/frontend` bị mất CSS | Thêm dấu `/` ở cuối: `/frontend/` (bản mới đã tự chuyển hướng) |

## 7. Chạy không dùng Docker (tuỳ chọn)

Cần PHP 8.3+ (có extension `intl`, `pdo_mysql`, `zip`), Composer và MySQL 8.

```bash
cp .env.example .env
# Sửa .env: DB_HOST=127.0.0.1 và user/password MySQL của bạn, tạo sẵn database "laravel"
composer install
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

Mở http://localhost:8000.

## 8. Chức năng theo SRS

| Mã | Chức năng | Nơi làm |
|---|---|---|
| FR01-FR02 | Đăng ký, đăng nhập, quên mật khẩu | `AuthController` |
| FR03 | Hồ sơ cá nhân, đổi mật khẩu | `Candidate\ProfileController`, `AccountController` |
| FR04 | Tạo CV online, in/lưu PDF | `Candidate\CvController` |
| FR05 | Tìm kiếm, lọc việc làm | `JobController` |
| FR06-FR07 | Đăng, sửa, đóng tin (Admin duyệt) | `Recruiter\JobPostController` |
| FR08 | Ứng tuyển, theo dõi trạng thái | `Candidate\ApplicationController` |
| FR09 | Quản lý ứng viên, đổi trạng thái hồ sơ | `Recruiter\ApplicantController` |
| FR10 | Duyệt/khoá công ty, duyệt tin, khoá tài khoản, danh mục | `app/Filament` |
| FR13 | Thông báo in-app | `SystemNotification`, `NotificationController` |
| FR14 | Dashboard NTD và Admin | `Recruiter\DashboardController`, `Filament\Widgets\StatsOverview` |
| FR15 | Lưu việc làm (AJAX jQuery) | `Candidate\SavedJobController` |
| FR16 | Liên hệ, Admin đọc tin nhắn | `ContactController`, `Filament/Resources/ContactMessages` |

FR11-FR12 (gợi ý bằng AI) tạm bỏ ở phiên bản này.

## 9. Cấu trúc thư mục chính

```
app/Http/Controllers/   Controller trang người dùng (Candidate/, Recruiter/)
app/Filament/           Trang quản trị
app/Models, app/Enums   Model và trạng thái (dùng chung Blade + Filament)
resources/views/        Giao diện Blade
public/frontend/        CSS, JS (jQuery), ảnh và bản thiết kế HTML tĩnh
database/               Migration, seeder dữ liệu demo
tests/                  Kiểm thử, tên test theo mã FR
docs/                   Tài liệu SDLC: SRS, phân tích thiết kế, kiểm thử (bản Word trong docs/word/)
```
