# ForestMap - Hệ thống tuyển dụng trực tuyến

Đồ án IE104. Laravel 13 + Blade (HTML5, CSS3, Bootstrap 5, jQuery) + MySQL, trang quản trị dùng Filament. Chạy bằng Docker.

## Chạy project

```bash
docker compose up -d --build
docker compose exec app php artisan migrate:fresh --seed   # tạo dữ liệu demo
```

Mở http://localhost:8080 (đổi cổng nếu 8080 đã bị chiếm: `APP_PORT=8088 docker compose up -d`).

Lần đầu container `app` tự tạo `.env`, chạy `composer install`, `key:generate`, `storage:link` và `migrate`.

| Trang | URL |
|---|---|
| Người dùng (khách, ứng viên, nhà tuyển dụng) | `/` |
| Nhà tuyển dụng | `/recruiter` |
| Quản trị (Filament) | `/admin` |
| Thiết kế HTML tĩnh ban đầu | `/frontend/index.html` |

## Tài khoản demo

Mật khẩu chung: `password`

| Vai trò | Email |
|---|---|
| Admin | admin@forestmap.com |
| Nhà tuyển dụng (đã duyệt) | hr@techvn.com |
| Nhà tuyển dụng (chờ duyệt) | hr@abcmanufacturing.com |
| Ứng viên | an.nguyen@example.com |

## Chức năng theo SRS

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

Tài liệu SDLC (SRS, phân tích thiết kế, kiểm thử) nằm trong `docs/`, bản Word ở `docs/word/`.

## Lệnh hay dùng

```bash
docker compose exec app php artisan test      # chạy kiểm thử (đặt tên theo mã FR)
docker compose exec app vendor/bin/pint       # format code
docker compose exec app php artisan <lệnh>
```

MySQL: `localhost:3306`, db `laravel`, user `laravel` / `secret` (root: `root`).

Email (quên mật khẩu) ghi vào `storage/logs/laravel.log` vì `MAIL_MAILER=log`.
