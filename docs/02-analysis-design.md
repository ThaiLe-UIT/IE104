# Phân tích và Thiết kế

Tài liệu giai đoạn **Analysis** và **Design** cho hệ thống ForestMap. Mã chức năng (FRxx) tham chiếu [SRS](01-SRS.md).

## 1. Phân tích

### 1.1 Tác nhân

| Tác nhân | Mô tả |
|---|---|
| Khách | Người chưa đăng nhập |
| Ứng viên | Kế thừa Khách, có thêm CV và ứng tuyển |
| Nhà tuyển dụng (NTD) | Sở hữu đúng 1 công ty |
| Admin | Đăng nhập tại `/admin` |

### 1.2 Sơ đồ use case

```mermaid
flowchart TB
    subgraph Row1[" "]
        direction LR
        subgraph K[Khách]
            direction LR
            Guest([Khách]) --- G1(Đăng ký - FR01) & G2(Đăng nhập, quên mật khẩu - FR02) & G3(Tìm kiếm, xem việc làm - FR05) & G4(Xem công ty) & G5(Gửi liên hệ - FR16)
        end
        subgraph U[Ứng viên]
            direction LR
            Cand([Ứng viên]) --- C1(Quản lý hồ sơ cá nhân - FR03) & C2(Tạo, sửa, in CV - FR04) & C3(Ứng tuyển, theo dõi trạng thái - FR08) & C4(Xem thông báo - FR13) & C5(Lưu việc làm - FR15)
        end
    end
    subgraph Row2[" "]
        direction LR
        subgraph R[Nhà tuyển dụng]
            direction LR
            Rec([Nhà tuyển dụng]) --- R1(Quản lý hồ sơ công ty) & R2(Đăng tin - FR06) & R3(Quản lý tin - FR07) & R4(Xử lý hồ sơ ứng viên - FR09) & R5(Xem thông báo - FR13) & R6(Xem dashboard - FR14)
        end
        subgraph A[Admin]
            direction LR
            Admin([Admin]) --- A1(Duyệt, khoá công ty - FR10) & A2(Duyệt, từ chối tin - FR10) & A3(Khoá tài khoản - FR10) & A4(Quản lý danh mục - FR10) & A5(Xem dashboard - FR14) & A6(Đọc liên hệ - FR16)
        end
    end
    Row1 ~~~ Row2
    style Row1 fill:none,stroke:none
    style Row2 fill:none,stroke:none
```

Ứng viên và Nhà tuyển dụng đều kế thừa toàn bộ use case của Khách.

### 1.3 Đặc tả use case chính

**UC7 – Ứng tuyển**

| Mục | Nội dung |
|---|---|
| Tác nhân | Ứng viên |
| Tiền điều kiện | Đã đăng nhập, đã có CV, tin đang hiển thị, chưa từng nộp vào tin này |
| Luồng chính | 1. Mở chi tiết tin → 2. Bấm "Ứng tuyển ngay" → 3. Nhập thư giới thiệu trong modal → 4. Gửi → 5. Hệ thống tạo hồ sơ "Đã nộp" và báo cho NTD → 6. Chuyển tới "Việc đã ứng tuyển" |
| Luồng phụ | 2a. Chưa đăng nhập: nút "Đăng nhập để ứng tuyển". 2b. Chưa có CV: nút "Tạo CV để ứng tuyển". 2c. Đã nộp: nút "Đã ứng tuyển" bị vô hiệu |
| Hậu điều kiện | Có 1 bản ghi `applications`, NTD có thông báo mới |

**UC14 – Duyệt tin**

| Mục | Nội dung |
|---|---|
| Tác nhân | Admin |
| Tiền điều kiện | Tin ở trạng thái "Chờ duyệt" |
| Luồng chính | 1. Mở menu Tin tuyển dụng (badge hiện số tin chờ) → 2. Bấm "Duyệt" hoặc "Từ chối" → 3. Xác nhận → 4. Hệ thống cập nhật trạng thái và báo cho NTD |
| Hậu điều kiện | Tin "Đang hiển thị" (nếu còn hạn và công ty đã duyệt) hoặc "Từ chối" |

**UC11 – Xử lý hồ sơ ứng viên**

| Mục | Nội dung |
|---|---|
| Tác nhân | NTD |
| Luồng chính | 1. Mở danh sách ứng viên, lọc theo tin → 2. Bấm "Xem CV" (hồ sơ tự chuyển "Đã xem") → 3. Chọn trạng thái mới trong dropdown (jQuery tự gửi form) → 4. Ứng viên nhận thông báo |
| Ngoại lệ | Hồ sơ thuộc công ty khác thì trả về 404 |

### 1.4 Vòng đời trạng thái

**Công ty**

```mermaid
stateDiagram-v2
    [*] --> ChoDuyet: NTD đăng ký
    ChoDuyet --> DaDuyet: Admin duyệt
    ChoDuyet --> BiKhoa: Admin khoá
    DaDuyet --> BiKhoa: Admin khoá
    BiKhoa --> DaDuyet: Admin duyệt lại
    ChoDuyet: Chờ duyệt
    DaDuyet: Đã duyệt (được đăng tin)
    BiKhoa: Bị khoá
```

**Tin tuyển dụng**

```mermaid
stateDiagram-v2
    [*] --> ChoDuyet: NTD đăng tin
    ChoDuyet --> DangHienThi: Admin duyệt
    ChoDuyet --> TuChoi: Admin từ chối
    DangHienThi --> ChoDuyet: NTD sửa tin
    TuChoi --> ChoDuyet: NTD sửa tin
    DangHienThi --> DaDong: NTD đóng tin
    DangHienThi --> HetHan: Qua hạn nộp (tính tự động)
    ChoDuyet: Chờ duyệt
    DangHienThi: Đang hiển thị
    TuChoi: Từ chối
    DaDong: Đã đóng
    HetHan: Hết hạn
```

"Hết hạn" không lưu trong DB mà được tính từ `deadline < hôm nay`, nên không cần chạy job định kỳ.

**Hồ sơ ứng tuyển**

```mermaid
stateDiagram-v2
    [*] --> DaNop: Ứng viên nộp
    DaNop --> DaXem: NTD mở hồ sơ (tự động)
    DaXem --> PhongVan
    PhongVan --> Dat
    PhongVan --> TuChoi
    DaXem --> TuChoi
    DaNop: Đã nộp
    DaXem: Đã xem
    PhongVan: Phỏng vấn
    Dat: Đạt
    TuChoi: Từ chối
```

NTD có thể chọn bất kỳ trạng thái nào trong dropdown. Sơ đồ trên mô tả luồng thường gặp.

## 2. Thiết kế

### 2.1 Kiến trúc

```mermaid
flowchart TB
    Browser[Trình duyệt]
    subgraph Laravel[Laravel 13 - MVC]
        Routes[routes/web.php<br/>middleware auth, role:*]
        Ctrl[Controllers<br/>Auth, Job, Company,<br/>Candidate\*, Recruiter\*]
        Filament[Filament 5 panel /admin<br/>Resources + Widgets]
        Models[Eloquent Models<br/>+ Enums trạng thái]
        Views[Blade views<br/>Bootstrap 5 + jQuery]
        Notif[SystemNotification<br/>database channel]
    end
    DB[(MySQL 8.4)]
    Storage[(storage/app/public<br/>avatar, logo)]

    Browser -->|HTTP| Routes --> Ctrl
    Browser -->|/admin| Filament
    Ctrl --> Models
    Filament --> Models
    Ctrl --> Views --> Browser
    Ctrl --> Notif
    Filament --> Notif
    Models --> DB
    Notif --> DB
    Ctrl --> Storage
```

Các quyết định thiết kế chính:

| Quyết định | Lý do |
|---|---|
| Trang người dùng viết bằng Blade, Admin dùng Filament | Phần người dùng thể hiện được HTML/CSS/jQuery theo yêu cầu môn học; phần quản trị dùng Filament để tiết kiệm thời gian |
| Trạng thái là PHP Enum, implement `HasLabel` và `HasColor` | Blade badge và Filament dùng chung một nguồn nhãn/màu |
| Tin tuyển dụng dùng bảng `job_posts` | Tên `jobs` đã được Laravel dùng cho queue |
| Học vấn và kinh nghiệm của CV lưu dạng JSON | Chỉ hiển thị, không cần truy vấn; tránh thêm 2 bảng |
| Một class thông báo `SystemNotification(message, url)` | Mọi thông báo đều có dạng một câu kèm link |
| Sửa tin thì quay về "Chờ duyệt" | Không cho đổi nội dung sau khi đã được duyệt |
| Không xoá tài khoản, công ty, tin; chỉ Khoá hoặc Từ chối | Tránh xoá dây chuyền hồ sơ ứng tuyển |

### 2.2 Thiết kế cơ sở dữ liệu (ERD)

```mermaid
erDiagram
    users ||--o| companies : "sở hữu"
    users ||--o| cvs : "có"
    users ||--o{ applications : "nộp"
    users ||--o{ notifications : "nhận"
    companies ||--o{ job_posts : "đăng"
    categories ||--o{ job_posts : "phân loại"
    categories ||--o{ companies : "lĩnh vực"
    categories ||--o{ cvs : "ngành mong muốn"
    locations ||--o{ job_posts : "tại"
    job_posts ||--o{ applications : "nhận"
    job_posts }o--o{ skills : "job_post_skill"
    cvs }o--o{ skills : "cv_skill"
    users }o--o{ job_posts : "saved_jobs"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "candidate|recruiter|admin"
        bool is_locked
        string phone
        date birthday
        string address
        string avatar
    }
    companies {
        bigint id PK
        bigint user_id FK,UK
        bigint category_id FK
        string name
        string logo
        string size
        string website
        string phone
        string email
        string address
        text description
        string status "pending|approved|locked"
    }
    job_posts {
        bigint id PK
        bigint company_id FK
        bigint category_id FK
        bigint location_id FK
        string title
        int salary_min "triệu, null = thoả thuận"
        int salary_max
        tinyint experience "0..3"
        smallint quantity
        date deadline
        text description
        text requirements
        text benefits
        string status "pending|published|rejected|closed"
    }
    cvs {
        bigint id PK
        bigint user_id FK,UK
        bigint category_id FK
        string title
        text objective
        json educations
        json experiences
    }
    applications {
        bigint id PK
        bigint job_post_id FK
        bigint user_id FK
        text cover_letter
        string status "submitted|viewed|interview|accepted|rejected"
    }
    categories {
        bigint id PK
        string name UK
    }
    locations {
        bigint id PK
        string name UK
    }
    skills {
        bigint id PK
        string name UK
    }
    contact_messages {
        bigint id PK
        string name
        string email
        string subject
        text message
        bool is_read
    }
    notifications {
        uuid id PK
        string notifiable_type
        bigint notifiable_id
        text data "message, url"
        timestamp read_at
    }
```

Ràng buộc quan trọng:

| Ràng buộc | Mục đích |
|---|---|
| `users.email` unique | FR01: không trùng email |
| `companies.user_id` unique | 1 NTD sở hữu 1 công ty |
| `cvs.user_id` unique | 1 ứng viên có 1 CV |
| `applications(job_post_id, user_id)` unique | FR08: không nộp trùng |
| `saved_jobs(user_id, job_post_id)` khoá chính | FR15: mỗi tin chỉ lưu 1 lần |
| `job_posts.category_id`, `location_id` restrict on delete | Không xoá được danh mục đang dùng |
| Các FK còn lại cascade / set null | Xoá dữ liệu cha thì dọn dữ liệu con |
| Index `job_posts(status, deadline)` | Tăng tốc truy vấn "tin đang hiển thị" |

### 2.3 Thiết kế xử lý – luồng ứng tuyển

```mermaid
sequenceDiagram
    actor UV as Ứng viên
    participant B as Trình duyệt (jQuery, Bootstrap modal)
    participant C as ApplicationController
    participant M as Models
    participant N as SystemNotification
    actor NTD as Nhà tuyển dụng

    UV->>B: Bấm "Ứng tuyển ngay", nhập thư giới thiệu
    B->>C: POST /candidate/jobs/{id}/apply (+CSRF)
    C->>C: validate, kiểm tra tin đang hiển thị
    C->>M: Có CV? Đã nộp chưa?
    alt Chưa có CV
        C-->>B: redirect /candidate/cv/edit
    else Đã nộp
        C-->>B: back + "Bạn đã ứng tuyển vị trí này rồi"
    else Hợp lệ
        C->>M: applications.create(status = submitted)
        C->>N: notify(chủ công ty)
        N->>M: insert notifications
        C-->>B: redirect /candidate/applications + "Nộp hồ sơ thành công"
        NTD-->>NTD: Chuông thông báo +1
    end
```

### 2.4 Phân quyền

| Nhóm route | Middleware | Ghi chú |
|---|---|---|
| `/`, `/jobs`, `/companies`, `/contact` | (không) | Chỉ hiển thị dữ liệu "đang hiển thị"; gửi liên hệ giới hạn 5 lần/phút |
| `/login`, `/register`, `/forgot-password` | `guest` | Đã đăng nhập thì chuyển về trang chủ |
| `/notifications`, `/account/password` | `auth` | |
| `/candidate/*` | `auth`, `role:candidate` | `EnsureRole` cũng đăng xuất tài khoản bị khoá |
| `/recruiter/*` | `auth`, `role:recruiter` | Controller kiểm tra thêm quyền sở hữu (404 nếu không phải của mình) |
| `/admin/*` | Filament + `User::canAccessPanel()` | Chỉ role admin chưa bị khoá |

### 2.5 Danh sách màn hình

| # | Màn hình | Route | Bản thiết kế tĩnh | FR |
|---|---|---|---|---|
| 1 | Trang chủ | `/` | `frontend/index.html` | FR05, FR14 |
| 2 | Danh sách việc làm | `/jobs` | `pages/jobs.html` | FR05 |
| 3 | Chi tiết tin + modal ứng tuyển | `/jobs/{id}` | `pages/job-detail.html` | FR05, FR08 |
| 4 | Danh sách công ty | `/companies` | `pages/companies.html` | – |
| 5 | Chi tiết công ty | `/companies/{id}` | `pages/company-detail.html` | – |
| 6 | Đăng nhập | `/login` | `pages/login.html` | FR02 |
| 7 | Đăng ký | `/register` | `pages/register.html` | FR01 |
| 8 | Quên / đặt lại mật khẩu | `/forgot-password`, `/reset-password/{token}` | `pages/forgot-password.html`, `reset-password.html` | FR02 |
| 9 | Hồ sơ cá nhân | `/candidate/profile` | `pages/candidate-profile.html` | FR03 |
| 10 | Tạo / sửa CV | `/candidate/cv/edit` | `pages/candidate-cv.html` | FR04 |
| 11 | Xem / in CV | `/candidate/cv` | `pages/candidate-cv-view.html` | FR04 |
| 12 | Việc đã ứng tuyển | `/candidate/applications` | `pages/candidate-applications.html` | FR08 |
| 13 | Thông báo | `/notifications` | `pages/notifications.html` | FR13 |
| 13a | Việc làm đã lưu | `/candidate/saved-jobs` | `pages/candidate-saved-jobs.html` | FR15 |
| 13b | Liên hệ | `/contact` | `pages/contact.html` | FR16 |
| 13c | Trang lỗi 404 / 403 / 419 | (tự động) | `pages/404.html` | – |
| 14 | Bảng điều khiển NTD | `/recruiter` | `pages/recruiter-dashboard.html` | FR14 |
| 15 | Hồ sơ công ty | `/recruiter/company` | `pages/recruiter-company.html` | FR03 |
| 16 | Danh sách tin | `/recruiter/jobs` | `pages/recruiter-jobs.html` | FR07 |
| 17 | Đăng / sửa tin | `/recruiter/jobs/create`, `/recruiter/jobs/{id}/edit` | `pages/recruiter-job-form.html` | FR06, FR07 |
| 18 | Danh sách ứng viên | `/recruiter/applicants` | `pages/recruiter-applicants.html` | FR09 |
| 19 | Chi tiết hồ sơ ứng viên | `/recruiter/applicants/{id}` | (modal trong #18) | FR09 |
| 20 | Admin: Dashboard, Tài khoản, Công ty, Tin, Liên hệ, Danh mục | `/admin/*` | Filament | FR10, FR14, FR16 |

### 2.6 Cấu trúc thư mục

```
app/
├── Enums/                 Role, CompanyStatus, JobStatus, ApplicationStatus
├── Filament/              Resources (Users, Companies, JobPosts, ContactMessages, Categories, Locations, Skills), Widgets
├── Http/
│   ├── Controllers/       Auth, Home, Job, Company, Contact, Account, Notification
│   │   ├── Candidate/     Profile, Cv, Application, SavedJob
│   │   └── Recruiter/     Dashboard, Company, JobPost, Applicant
│   └── Middleware/        EnsureRole
├── Models/                User, Company, JobPost, Category, Location, Skill, Cv, Application, ContactMessage
└── Notifications/         SystemNotification
database/                  migrations, factories, seeders (dữ liệu demo tiếng Việt)
public/frontend/           CSS, JS (jQuery), ảnh + bản thiết kế HTML tĩnh
resources/views/           layouts, partials, auth, jobs, companies, candidate, recruiter, notifications, errors, contact
tests/                     Feature (theo FR), Unit
```
