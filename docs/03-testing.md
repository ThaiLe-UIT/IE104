# Kiểm thử và Tích hợp

Tài liệu giai đoạn **Testing & Integration**. Mã FR tham chiếu [SRS](01-SRS.md).

## 1. Kế hoạch kiểm thử

| Mục | Nội dung |
|---|---|
| Phạm vi | FR01–FR10, FR13–FR16 (FR11–FR12 đã hoãn) |
| Mức kiểm thử | Unit test (logic model), Feature test (HTTP request → controller → DB), kiểm thử giao diện thủ công |
| Công cụ | PHPUnit 12, Laravel testing, Livewire/Filament testing (`TestAction`), Chrome headless để chụp giao diện |
| Môi trường | Docker (PHP 8.4); test chạy trên SQLite in-memory, mỗi test có DB sạch (`RefreshDatabase`) |
| Dữ liệu | Factory cho từng model; dữ liệu demo bằng `DatabaseSeeder` cho kiểm thử thủ công |
| Lệnh chạy | `docker compose exec app php artisan test` |
| Tiêu chí đạt | 100% test tự động pass; không có lỗi Blade ở mọi màn hình; các test case thủ công đạt |
| Quy ước đặt tên | Tên test bắt đầu bằng mã FR, ví dụ `test_fr08_candidate_cannot_apply_twice...` |

## 2. Test case tự động

Kết quả lần chạy ngày 07/12/2026: **45 passed (182 assertions)**.

### FR01 – Đăng ký (`tests/Feature/AuthTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC01 | Ứng viên đăng ký với dữ liệu hợp lệ | Tạo user role candidate, mật khẩu đã mã hoá, tự đăng nhập, chuyển tới /jobs | Đạt |
| TC02 | NTD đăng ký với tên công ty | Tạo user recruiter và công ty ở trạng thái "Chờ duyệt" | Đạt |
| TC03 | NTD đăng ký thiếu tên công ty | Lỗi `company_name` | Đạt |
| TC04 | Email trùng; cố đăng ký vai trò admin | Lỗi `email`; lỗi `role` | Đạt |

### FR02 – Đăng nhập (`AuthTest`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC05 | Đăng nhập đúng rồi đăng xuất | Đã xác thực; sau đăng xuất là khách | Đạt |
| TC06 | Sai mật khẩu | Lỗi `email`, vẫn là khách | Đạt |
| TC07 | Tài khoản bị khoá đăng nhập | Bị từ chối, vẫn là khách | Đạt |
| TC08 | Quên mật khẩu với email không tồn tại | Vẫn báo "đã gửi" (không lộ email) | Đạt |

### FR03, FR04, FR08 – Ứng viên (`tests/Feature/CandidateTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC09 | Cập nhật hồ sơ cá nhân | Tên mới được lưu | Đạt |
| TC10 | Lưu CV có khối học vấn/kinh nghiệm để trống | CV lưu được; khối trống bị bỏ; kỹ năng gắn đúng; trang xem CV hiển thị | Đạt |
| TC11 | Ứng tuyển khi chưa có CV | Chuyển tới form tạo CV, không tạo hồ sơ | Đạt |
| TC12 | Ứng tuyển hợp lệ | Tạo hồ sơ "Đã nộp"; NTD nhận thông báo (FR13) | Đạt |
| TC13 | Ứng tuyển lần 2; ứng tuyển tin chưa duyệt | Báo lỗi, vẫn chỉ 1 hồ sơ; 404 | Đạt |
| TC14 | Xem danh sách việc đã ứng tuyển | Hiển thị đúng trạng thái "Phỏng vấn" | Đạt |
| TC15 | NTD truy cập trang của ứng viên | 403 | Đạt |

### FR05 – Tìm việc (`tests/Feature/JobSearchTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC16 | Danh sách việc làm có tin chờ duyệt, hết hạn, công ty chưa duyệt | Chỉ hiện tin hợp lệ | Đạt |
| TC17 | Lọc theo từ khoá (khớp kỹ năng) và khoảng lương | Kết quả đúng với từng bộ lọc | Đạt |
| TC18 | Khách mở tin chưa duyệt | 404 | Đạt |
| TC19 | Chủ tin xem trước tin chưa duyệt | 200, có cảnh báo "Bạn đang xem trước" | Đạt |
| TC20 | Trang chủ | Hiển thị việc làm hot | Đạt |

### FR06, FR07, FR09, FR14 – Nhà tuyển dụng (`tests/Feature/RecruiterTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC21 | Công ty chưa duyệt đăng tin | Bị chặn, không tạo tin | Đạt |
| TC22 | Công ty đã duyệt đăng tin | Tin ở trạng thái "Chờ duyệt" | Đạt |
| TC23 | Lương đến < lương từ | Lỗi `salary_max` | Đạt |
| TC24 | Sửa tin đang hiển thị | Nội dung cập nhật, trạng thái về "Chờ duyệt" | Đạt |
| TC25 | Đóng tin của mình; đóng/sửa tin công ty khác | Đã đóng; 404 | Đạt |
| TC26 | NTD mở hồ sơ rồi đổi trạng thái | Tự chuyển "Đã xem" rồi "Phỏng vấn"; ứng viên nhận 2 thông báo (FR13) | Đạt |
| TC27 | NTD xem hồ sơ của công ty khác | 404; không xuất hiện trong danh sách | Đạt |
| TC28 | Bảng điều khiển | Hiển thị hồ sơ mới nhất | Đạt |

### FR10 – Quản trị (`tests/Feature/AdminTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC29 | Admin / ứng viên mở `/admin` | 200 / 403 | Đạt |
| TC30 | Admin duyệt công ty | Trạng thái "Đã duyệt"; NTD nhận thông báo | Đạt |
| TC31 | Admin duyệt 1 tin, từ chối 1 tin | Trạng thái đúng; tin được duyệt mở được ở trang công khai | Đạt |
| TC32 | Admin khoá tài khoản đang đăng nhập | Request kế tiếp bị đăng xuất, chuyển về /login | Đạt |

### FR15 – Lưu việc làm (`tests/Feature/SavedJobTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC38 | Ứng viên bấm lưu 2 lần (AJAX) | Lần 1 trả `saved: true`, lần 2 trả `saved: false` | Đạt |
| TC39 | Trang "Việc làm đã lưu" khi một tin đã hết hạn | Chỉ hiện tin còn hiển thị | Đạt |
| TC40 | Lưu tin chưa duyệt; NTD bấm lưu | 404; 403 | Đạt |
| TC41 | Chi tiết tin đã lưu | Nút hiện "Đã lưu" | Đạt |

### FR16 – Liên hệ (`tests/Feature/ContactTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC42 | Khách gửi liên hệ hợp lệ | Lưu tin nhắn "Chưa đọc", báo cảm ơn | Đạt |
| TC43 | Gửi thiếu thông tin, email sai | Lỗi ở cả 4 trường, không lưu | Đạt |
| TC44 | Admin đánh dấu đã đọc trong Filament | `is_read = true` | Đạt |

### Kiểm thử khói giao diện (`tests/Feature/PageRenderTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC33 | Mở mọi trang của khách | 200 | Đạt |
| TC34 | Mở mọi trang của ứng viên (cả khi chưa có CV) | 200; chưa có CV thì trang xem CV chuyển về form | Đạt |
| TC35 | Mở mọi trang của NTD | 200 | Đạt |
| TC45 | URL không tồn tại; NTD vào trang ứng viên | Trang 404 / 403 theo giao diện ForestMap, tiếng Việt | Đạt |

### Unit (`tests/Unit/JobPostTest.php`)

| ID | Kịch bản | Kết quả mong đợi | KQ |
|---|---|---|---|
| TC36 | Hiển thị lương (đủ, chỉ min, chỉ max, trống) | "10 - 20 triệu", "Từ 10 triệu", "Đến 20 triệu", "Thoả thuận" | Đạt |
| TC37 | Tin đã duyệt nhưng quá hạn | Hiển thị "Hết hạn" | Đạt |

## 3. Kiểm thử thủ công (giao diện)

Chạy với dữ liệu demo (`php artisan migrate:fresh --seed`), tài khoản ở [README](../README.md).

| ID | Kịch bản | Kết quả mong đợi |
|---|---|---|
| MT01 | Thu nhỏ màn hình ≤ 950px | Menu chuyển sang nút hamburger, bấm mở/đóng được (jQuery) |
| MT02 | Trang chủ: chọn nhiều địa điểm trong dropdown | Nhãn đổi thành "TP. Hồ Chí Minh +1", tìm kiếm lọc đúng |
| MT03 | Đăng ký: chọn "Nhà tuyển dụng" | Hiện ô Tên công ty (jQuery) |
| MT04 | Form CV: bấm "Thêm", "×" | Thêm/xoá khối học vấn, kinh nghiệm |
| MT05 | Trang xem CV: bấm "In / Lưu PDF" | Bản in ẩn header, footer, sidebar |
| MT06 | Hồ sơ cá nhân / công ty: chọn ảnh | Ảnh xem trước thay đổi ngay |
| MT07 | NTD đổi trạng thái hồ sơ trong dropdown | Form tự gửi, badge cập nhật, ứng viên thấy thông báo |
| MT08 | NTD bấm "Đóng tin" | Hộp xác nhận hiện ra trước khi đóng |
| MT09 | Bấm chuông thông báo, chọn một thông báo | Chuyển tới trang liên quan, số chưa đọc giảm |
| MT10 | Admin: duyệt công ty "ABC Manufacturing" | Badge menu giảm; NTD đăng nhập thấy thông báo và đăng tin được |
| MT11 | Ứng viên bấm "Lưu tin" ở chi tiết tin | Nút đổi thành "Đã lưu" ngay, không tải lại trang |
| MT12 | Trang "Việc làm đã lưu": bấm trái tim | Thẻ tin mờ dần rồi biến mất |
| MT13 | Gửi liên hệ, đăng nhập Admin | Menu Liên hệ có badge 1, xem được nội dung |

## 4. Tích hợp

| Bước | Nội dung |
|---|---|
| Thiết kế tĩnh → Blade | Bản HTML tĩnh trong `public/frontend/pages` được chuyển thành layout và partial Blade, dùng chung CSS/JS |
| Blade ↔ Filament | Cùng model và Enum. Thao tác Admin (duyệt/khoá) phát thông báo hiển thị ở chuông của trang người dùng |
| Kiểm tra trước khi merge | `php artisan test` và `vendor/bin/pint --test` đều phải đạt |
