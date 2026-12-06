# Tài liệu đặc tả yêu cầu phần mềm (SRS)

**HỆ THỐNG TUYỂN DỤNG TRỰC TUYẾN FORESTMAP**

| Phiên bản | Ngày | Nội dung |
|---|---|---|
| 1.0 | 26/10/2026 | Khảo sát ban đầu, mô tả FR01 |
| 1.1 | 06/12/2026 | Đặc tả đầy đủ FR01–FR14, hoãn FR11–FR12, cập nhật công nghệ |
| 1.2 | 07/12/2026 | Thêm FR15 Lưu việc làm, FR16 Liên hệ, trang lỗi tuỳ biến |

## 1. Giới thiệu

### 1.1 Mục đích sử dụng

Hệ thống tuyển dụng trực tuyến giúp kết nối nhà tuyển dụng và ứng viên qua nền tảng web. Hệ thống cho phép đăng tin tuyển dụng, tìm kiếm việc làm, tạo CV và nộp hồ sơ trực tuyến. Quản trị viên kiểm duyệt doanh nghiệp và tin đăng để đảm bảo chất lượng nội dung.

### 1.2 Đối tượng đọc tài liệu

- Người quản lý dự án.
- Người kiểm thử phần mềm.
- Lập trình viên.

### 1.3 Phạm vi dự án

| Trong phạm vi (v1.1) | Ngoài phạm vi / hoãn |
|---|---|
| Quản lý tài khoản (ứng viên, nhà tuyển dụng) | Gợi ý việc làm, ứng viên bằng AI (FR11, FR12) |
| Quản lý doanh nghiệp, kiểm duyệt | Chatbot |
| Quản lý tin tuyển dụng | Gửi email thông báo (chỉ có thông báo in-app) |
| Tạo và quản lý CV online | Thanh toán, gói tin trả phí |
| Tìm kiếm, lọc việc làm | Nhiều HR dùng chung một công ty |
| Nộp hồ sơ, theo dõi trạng thái | Ứng dụng di động |
| Thông báo in-app, thống kê | |
| Lưu việc làm yêu thích, form liên hệ | |

### 1.4 Định nghĩa và từ viết tắt

| Thuật ngữ | Ý nghĩa |
|---|---|
| CV | Curriculum Vitae, hồ sơ năng lực |
| NTD / Recruiter | Nhà tuyển dụng |
| Ứng viên / Candidate | Người tìm việc |
| Admin | Quản trị viên |
| Tin | Tin tuyển dụng (job post) |
| Hồ sơ ứng tuyển | Một lần ứng viên nộp CV vào một tin (application) |
| FR / NFR | Functional / Non-functional Requirement |

## 2. Mô tả tổng quan

### 2.1 Nhu cầu người dùng

| Vai trò | Nhu cầu |
|---|---|
| Khách | Xem, tìm kiếm việc làm và công ty, gửi liên hệ |
| Ứng viên | Tạo CV, tìm việc, lưu việc làm, nộp hồ sơ, theo dõi trạng thái |
| Nhà tuyển dụng | Quản lý hồ sơ công ty, đăng tin, xem và xử lý hồ sơ ứng viên |
| Admin | Duyệt/khoá doanh nghiệp, duyệt tin, khoá tài khoản, quản lý danh mục, đọc liên hệ, xem thống kê |

### 2.2 Cộng đồng người dùng

| Nhóm | Mô tả | Trình độ |
|---|---|---|
| Khách truy cập | Xem thông tin tuyển dụng | Cơ bản |
| Ứng viên | Tìm việc và ứng tuyển | Cơ bản |
| Nhà tuyển dụng (gồm HR) | Quản lý tin và ứng viên | Trung bình |
| Quản trị viên | Quản trị hệ thống và kiểm duyệt | Cao |

### 2.3 Giả định và phụ thuộc

- **Trình duyệt**: Chrome, Edge, Safari, Firefox bản mới.
- **Frontend (khách, ứng viên, NTD)**: HTML5, CSS3, Bootstrap 5.3, JavaScript, jQuery 3.7, Chart.js 4.
- **Trang quản trị**: Filament 5 (Livewire, Tailwind CSS đi kèm Filament, không viết tay).
- **Backend**: PHP 8.4, Laravel 13.
- **Database**: MySQL 8.4.
- **Môi trường**: Docker Compose.
- **Ràng buộc**: mô hình MVC, giao diện responsive, mật khẩu mã hoá bằng bcrypt, giao diện tiếng Việt.

## 3. Yêu cầu chức năng

Quy ước chung cho mọi FR:
- Dữ liệu đầu vào được kiểm tra ở server. Lỗi hiển thị bằng tiếng Việt ngay trên form, form giữ lại dữ liệu đã nhập.
- Mọi form có CSRF token.
- Truy cập sai vai trò trả về lỗi 403. Truy cập tài nguyên của người khác trả về 404.

### FR01 – Đăng ký tài khoản

- **Mô tả**: Ứng viên và nhà tuyển dụng tự tạo tài khoản.
- **Người dùng**: Khách.
- **Đầu vào**: vai trò (ứng viên / NTD), họ tên, tên công ty (bắt buộc nếu là NTD), email, mật khẩu, xác nhận mật khẩu.
- **Xử lý**:
  1. Kiểm tra hợp lệ: email đúng định dạng, mật khẩu ≥ 8 ký tự và khớp xác nhận. Vai trò chỉ được là ứng viên hoặc NTD, không cho tự đăng ký Admin.
  2. Kiểm tra email chưa tồn tại.
  3. Mã hoá mật khẩu, tạo tài khoản.
  4. Nếu là NTD, tạo công ty với trạng thái **Chờ duyệt**.
  5. Tự đăng nhập. Ứng viên chuyển tới trang Việc làm, NTD chuyển tới Bảng điều khiển.
- **Đầu ra**: tài khoản mới, đã đăng nhập.
- **Kết quả có thể**: đăng ký thành công; email đã tồn tại; dữ liệu không hợp lệ; NTD thiếu tên công ty.

```
Thông tin đăng ký → Kiểm tra hợp lệ → Email chưa dùng? → Tạo tài khoản (+ công ty chờ duyệt) → Đăng nhập → Chuyển trang theo vai trò
```

### FR02 – Đăng nhập, đăng xuất, quên mật khẩu

- **Mô tả**: Xác thực người dùng, khôi phục mật khẩu qua email.
- **Người dùng**: Tất cả.
- **Đầu vào**: email, mật khẩu, ghi nhớ đăng nhập. Với quên mật khẩu: email, sau đó là token, mật khẩu mới.
- **Xử lý**:
  1. So khớp email và mật khẩu đã mã hoá.
  2. Tài khoản bị khoá thì từ chối và đăng xuất.
  3. Tạo lại session để chống session fixation.
  4. Chuyển trang theo vai trò: Admin vào `/admin`, NTD vào Bảng điều khiển, ứng viên vào Việc làm.
  5. Giới hạn 10 lần đăng nhập mỗi phút.
  6. Quên mật khẩu: gửi link có token, luôn báo "đã gửi" để không lộ email nào đã đăng ký.
- **Đầu ra**: phiên đăng nhập, hoặc mật khẩu mới.
- **Kết quả có thể**: thành công; sai email/mật khẩu; tài khoản bị khoá; token hết hạn.

### FR03 – Quản lý hồ sơ cá nhân

- **Mô tả**: Cập nhật thông tin cá nhân và đổi mật khẩu.
- **Người dùng**: Ứng viên (hồ sơ cá nhân); ứng viên và NTD (đổi mật khẩu).
- **Đầu vào**: họ tên, số điện thoại, ngày sinh, địa chỉ, ảnh đại diện (≤ 2 MB). Đổi mật khẩu: mật khẩu hiện tại, mật khẩu mới, xác nhận.
- **Xử lý**: kiểm tra hợp lệ (ngày sinh phải trước hôm nay, file phải là ảnh); lưu ảnh mới và xoá ảnh cũ; đổi mật khẩu thì kiểm tra mật khẩu hiện tại.
- **Đầu ra**: hồ sơ đã cập nhật.
- **Kết quả có thể**: thành công; dữ liệu không hợp lệ; mật khẩu hiện tại sai.

### FR04 – Quản lý CV

- **Mô tả**: Ứng viên tạo một CV online, xem và in ra PDF.
- **Người dùng**: Ứng viên.
- **Đầu vào**: vị trí mong muốn, ngành nghề, mục tiêu nghề nghiệp, kỹ năng (chọn nhiều), danh sách học vấn (trường, chuyên ngành, từ, đến), danh sách kinh nghiệm/dự án (công ty, vị trí, từ, đến, mô tả).
- **Xử lý**:
  1. Thêm/xoá khối học vấn, kinh nghiệm bằng jQuery.
  2. Bỏ các khối để trống.
  3. Tạo mới hoặc cập nhật CV. Mỗi ứng viên chỉ có 1 CV.
  4. Trang xem CV dùng CSS `@media print` để in hoặc lưu PDF.
- **Đầu ra**: CV đã lưu, trang xem CV.
- **Kết quả có thể**: lưu thành công; thiếu vị trí mong muốn; chưa có CV thì chuyển về form tạo.

### FR05 – Tìm kiếm việc làm

- **Mô tả**: Tìm và lọc tin tuyển dụng.
- **Người dùng**: Khách, ứng viên.
- **Đầu vào**: từ khoá (khớp tiêu đề, tên công ty, kỹ năng), địa điểm, ngành nghề (chọn nhiều), khoảng lương, kinh nghiệm, cách sắp xếp (mới nhất, lương cao nhất, sắp hết hạn).
- **Xử lý**:
  1. Chỉ lấy tin **đang hiển thị**: đã được duyệt, còn hạn, và công ty đã được duyệt.
  2. Áp dụng bộ lọc. Lọc theo lương sẽ loại các tin lương "Thoả thuận".
  3. Phân trang 9 tin/trang, giữ bộ lọc khi chuyển trang.
  4. Trang chi tiết tin chỉ mở được khi tin đang hiển thị. Riêng chủ tin được xem trước.
- **Đầu ra**: danh sách tin, chi tiết tin, tin tương tự cùng ngành.
- **Kết quả có thể**: có kết quả; không có kết quả (gợi ý bỏ bớt bộ lọc); tin không tồn tại hoặc bị ẩn (404).

### FR06 – Đăng tin tuyển dụng

- **Mô tả**: NTD tạo tin mới.
- **Người dùng**: NTD có công ty **đã duyệt**.
- **Đầu vào**: tiêu đề, ngành nghề, địa điểm, lương từ/đến (triệu, bỏ trống = thoả thuận), kinh nghiệm, số lượng, hạn nộp, kỹ năng, mô tả, yêu cầu, quyền lợi.
- **Xử lý**:
  1. Công ty chưa được duyệt thì từ chối.
  2. Kiểm tra hợp lệ: lương đến phải ≥ lương từ, hạn nộp phải ≥ hôm nay.
  3. Lưu tin với trạng thái **Chờ duyệt**.
- **Đầu ra**: tin chờ Admin duyệt.
- **Kết quả có thể**: gửi duyệt thành công; công ty chưa duyệt; dữ liệu không hợp lệ.

### FR07 – Quản lý tin tuyển dụng

- **Mô tả**: Xem, lọc, sửa, đóng tin của công ty mình.
- **Người dùng**: NTD.
- **Đầu vào**: từ khoá, trạng thái; dữ liệu tin khi sửa.
- **Xử lý**:
  1. Chỉ thao tác được trên tin của công ty mình.
  2. Sửa tin thì trạng thái chuyển về **Chờ duyệt**, tránh đổi nội dung sau khi đã được duyệt.
  3. Đóng tin chuyển trạng thái sang **Đã đóng**.
  4. Trạng thái "Hết hạn" được tính tự động từ hạn nộp.
- **Đầu ra**: danh sách tin, kèm số hồ sơ của từng tin.
- **Kết quả có thể**: thành công; tin của công ty khác (404).

### FR08 – Ứng tuyển công việc

- **Mô tả**: Ứng viên nộp CV online vào một tin.
- **Người dùng**: Ứng viên.
- **Đầu vào**: tin tuyển dụng, thư giới thiệu (≤ 2000 ký tự).
- **Xử lý**:
  1. Tin phải đang hiển thị.
  2. Ứng viên phải có CV.
  3. Mỗi tin chỉ được nộp 1 lần (ràng buộc unique trong DB).
  4. Tạo hồ sơ ứng tuyển ở trạng thái **Đã nộp** và gửi thông báo cho NTD.
  5. Ứng viên xem danh sách việc đã ứng tuyển cùng trạng thái.
- **Đầu ra**: hồ sơ ứng tuyển.
- **Kết quả có thể**: nộp thành công; chưa có CV; đã nộp trước đó; tin không còn hiển thị.

### FR09 – Quản lý ứng viên

- **Mô tả**: NTD xem và xử lý hồ sơ ứng tuyển.
- **Người dùng**: NTD.
- **Đầu vào**: lọc theo tin và trạng thái; trạng thái mới của hồ sơ.
- **Xử lý**:
  1. Chỉ xem được hồ sơ nộp vào tin của công ty mình.
  2. Mở hồ sơ lần đầu thì trạng thái tự chuyển **Đã nộp → Đã xem**.
  3. Đổi trạng thái theo luồng `Đã nộp → Đã xem → Phỏng vấn → Đạt / Từ chối`.
  4. Mỗi lần đổi trạng thái đều gửi thông báo cho ứng viên.
- **Đầu ra**: danh sách và chi tiết hồ sơ (thư giới thiệu và CV).
- **Kết quả có thể**: thành công; hồ sơ của công ty khác (404); trạng thái không hợp lệ.

### FR10 – Quản trị hệ thống

- **Mô tả**: Admin kiểm duyệt và quản lý dữ liệu nền qua trang `/admin` (Filament).
- **Người dùng**: Admin.
- **Chức năng**:

| Đối tượng | Thao tác |
|---|---|
| Tài khoản | Xem, lọc theo vai trò, sửa thông tin, khoá / mở khoá (không khoá được chính mình) |
| Công ty | Xem, lọc theo trạng thái, **Duyệt**, **Khoá**, sửa thông tin |
| Tin tuyển dụng | Xem, lọc, **Duyệt / Từ chối** tin chờ duyệt, sửa |
| Ngành nghề, địa điểm, kỹ năng | Thêm, sửa, xoá (chỉ xoá được khi chưa có tin nào dùng) |

- **Xử lý**:
  - Duyệt, từ chối hoặc khoá đều gửi thông báo cho NTD.
  - Tài khoản bị khoá sẽ bị đăng xuất ở request kế tiếp.
  - Không có chức năng xoá tài khoản, công ty hay tin để tránh mất dữ liệu dây chuyền; dùng Khoá hoặc Từ chối thay thế.
- **Kết quả có thể**: thành công; người không phải Admin truy cập (403).

### FR11 – AI gợi ý công việc

**Hoãn sang phiên bản sau.** Bảng `skills`, `cv_skill`, `job_post_skill` đã sẵn sàng làm dữ liệu đầu vào.

### FR12 – AI gợi ý ứng viên

**Hoãn sang phiên bản sau** (cùng lý do FR11).

### FR13 – Thông báo

- **Mô tả**: Thông báo in-app, lưu trong database.
- **Người dùng**: Ứng viên, NTD.

| Sự kiện | Người nhận |
|---|---|
| Có hồ sơ ứng tuyển mới | NTD |
| Hồ sơ đổi trạng thái (kể cả tự chuyển "Đã xem") | Ứng viên |
| Tin được duyệt / bị từ chối | NTD |
| Công ty được duyệt / bị khoá | NTD |

- **Xử lý**: chuông trên header hiển thị số thông báo chưa đọc và 5 thông báo mới nhất. Bấm vào một thông báo sẽ đánh dấu đã đọc và chuyển tới trang liên quan. Có nút "Đánh dấu tất cả đã đọc".

### FR14 – Dashboard và báo cáo

- **NTD**: số tin đang hiển thị, tin chờ duyệt, tổng hồ sơ, hồ sơ mới; biểu đồ tròn hồ sơ theo trạng thái; biểu đồ cột hồ sơ theo tin; 5 hồ sơ mới nhất.
- **Admin**: số ứng viên, số công ty (kèm số chờ duyệt), số tin đang hiển thị (kèm số chờ duyệt), số hồ sơ (kèm số hồ sơ 7 ngày gần nhất). Menu có badge đếm công ty và tin chờ duyệt.
- **Trang chủ**: số việc làm mới trong 24h, số việc đang tuyển, số công ty đang tuyển; biểu đồ tin mới 7 ngày và biểu đồ việc làm theo ngành.

### FR15 – Lưu việc làm

- **Mô tả**: Ứng viên lưu tin quan tâm để xem lại sau.
- **Người dùng**: Ứng viên.
- **Đầu vào**: tin tuyển dụng.
- **Xử lý**:
  1. Ở trang chi tiết tin, bấm nút "Lưu tin". jQuery gửi AJAX, không tải lại trang.
  2. Tin chưa lưu thì lưu, đã lưu thì bỏ lưu (toggle). Chỉ lưu được tin đang hiển thị.
  3. Trang "Việc làm đã lưu" liệt kê các tin đã lưu còn hiển thị, mới lưu nhất trước. Bấm biểu tượng trái tim để bỏ lưu, thẻ tin tự ẩn đi.
- **Đầu ra**: trạng thái đã lưu / chưa lưu (JSON `{saved: true|false}`); danh sách việc làm đã lưu.
- **Kết quả có thể**: lưu thành công; bỏ lưu thành công; tin không còn hiển thị (404); không phải ứng viên (403).

### FR16 – Liên hệ

- **Mô tả**: Người dùng gửi câu hỏi, góp ý cho ban quản trị.
- **Người dùng**: Khách, ứng viên, NTD (gửi); Admin (đọc).
- **Đầu vào**: họ tên, email, chủ đề, nội dung (≤ 5000 ký tự). Nếu đã đăng nhập, họ tên và email được điền sẵn.
- **Xử lý**:
  1. Kiểm tra hợp lệ, giới hạn 5 lần gửi mỗi phút.
  2. Lưu tin nhắn ở trạng thái "Chưa đọc".
  3. Admin xem tin nhắn tại `/admin`. Menu có badge đếm tin nhắn chưa đọc. Admin có thể xem chi tiết, đánh dấu đã đọc hoặc xoá.
- **Đầu ra**: tin nhắn liên hệ.
- **Kết quả có thể**: gửi thành công; dữ liệu không hợp lệ; gửi quá nhiều lần (429).

## 4. Yêu cầu giao diện người dùng

- Giữ nhận diện ForestMap: màu chủ đạo xanh lá `#007108`, nền rừng, card bo góc.
- Header gồm logo, menu (Trang chủ, Việc làm, Công ty, Liên hệ) và nút Đăng nhập / Đăng tuyển. Khi đã đăng nhập, nút được thay bằng chuông thông báo và menu tài khoản.
- Trang ứng viên và NTD có sidebar điều hướng bên trái.
- Responsive: menu hamburger khi màn hình ≤ 950px, lưới card tự xuống dòng.
- Trạng thái hiển thị bằng badge màu thống nhất: xám = Đã nộp, xanh dương = Đã xem, vàng = Chờ duyệt / Phỏng vấn, xanh lá = Đạt / Đang hiển thị, đỏ = Từ chối / Bị khoá.
- Thao tác nguy hiểm (đóng tin, khoá) phải hỏi xác nhận.
- Toàn bộ giao diện người dùng bằng tiếng Việt.
- Trang lỗi 404 (không tìm thấy), 403 (không có quyền), 419 (hết phiên) dùng giao diện ForestMap, có nút về trang chủ và tìm việc.

## 5. Yêu cầu hiệu suất

- Trang danh sách được phân trang (9 việc làm, 12 công ty, 10–15 dòng bảng mỗi trang).
- Truy vấn danh sách dùng eager loading để tránh lỗi N+1.
- Có index trên `job_posts(status, deadline)` và các khoá ngoại.
- Thời gian phản hồi mục tiêu dưới 1 giây với dữ liệu demo.

## 6. Thuộc tính phi chức năng

| Thuộc tính | Yêu cầu |
|---|---|
| Bảo mật | Mật khẩu bcrypt; CSRF; escape dữ liệu khi hiển thị (Blade `{{ }}`); phân quyền theo vai trò; kiểm tra quyền sở hữu tài nguyên; giới hạn số lần đăng nhập, gửi email khôi phục và gửi liên hệ; website công ty chỉ nhận http/https |
| Toàn vẹn dữ liệu | Khoá ngoại; unique (email, 1 công ty/NTD, 1 CV/ứng viên, 1 hồ sơ/tin/ứng viên, 1 lần lưu/tin/ứng viên); transaction khi đăng ký NTD |
| Khả năng bảo trì | MVC; trạng thái định nghĩa bằng PHP Enum dùng chung cho Blade và Filament; code format bằng Pint |
| Kiểm thử | Test tự động đặt tên theo mã FR, chạy bằng `php artisan test` |
| Khả dụng | Responsive; nhãn `aria-label` cho nút chỉ có icon; mọi ô nhập đều có label |
| Triển khai | Chạy bằng một lệnh `docker compose up` |
