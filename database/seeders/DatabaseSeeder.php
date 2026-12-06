<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\CompanyStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Application;
use App\Models\Category;
use App\Models\Company;
use App\Models\Cv;
use App\Models\JobPost;
use App\Models\Location;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Dữ liệu demo. Mọi tài khoản dùng mật khẩu "password".
 * admin@forestmap.com · hr@techvn.com (NTD) · an.nguyen@example.com (ứng viên)
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = collect(['Công nghệ thông tin', 'Marketing', 'Tài chính - Kế toán', 'Y tế', 'Xây dựng', 'Bất động sản', 'Sản xuất', 'Thiết kế'])
            ->mapWithKeys(fn ($name) => [$name => Category::create(['name' => $name])]);

        $locations = collect(['TP. Hồ Chí Minh', 'Hà Nội', 'Đà Nẵng', 'Hải Phòng', 'Huế', 'Toàn quốc (Remote)'])
            ->mapWithKeys(fn ($name) => [$name => Location::create(['name' => $name])]);

        $skills = collect(['HTML/CSS', 'JavaScript', 'jQuery', 'ReactJS', 'PHP', 'Laravel', 'MySQL', 'Git', 'Figma', 'Tiếng Anh', 'Excel', 'Giao tiếp', 'AutoCAD', 'SEO'])
            ->mapWithKeys(fn ($name) => [$name => Skill::create(['name' => $name])]);

        User::create(['name' => 'Quản trị viên', 'email' => 'admin@forestmap.com', 'password' => 'password', 'role' => Role::Admin]);

        $companies = [
            ['TechVN Technology', 'hr@techvn.com', 'logo-techology.png', 'Công nghệ thông tin', '100 - 500 nhân viên', '123 Nguyễn Huệ, Quận 1, TP. HCM', CompanyStatus::Approved],
            ['Global Studio Inc', 'hr@globalstudio.com', 'logo-techCompany.png', 'Thiết kế', '50 - 100 nhân viên', '45 Lê Lợi, Hải Châu, Đà Nẵng', CompanyStatus::Approved],
            ['Vina Real Estate Group', 'hr@vinarealestate.com', 'logo-realEstate.png', 'Bất động sản', 'Trên 500 nhân viên', '88 Láng Hạ, Đống Đa, Hà Nội', CompanyStatus::Approved],
            ['SG Construction Group', 'hr@sgconstruction.com', 'logo-constructionGroup.png', 'Xây dựng', '100 - 500 nhân viên', '12 Bạch Đằng, Hải Châu, Đà Nẵng', CompanyStatus::Approved],
            ['City International Hospital', 'hr@cityhospital.com', 'logo-hospital.png', 'Y tế', 'Trên 500 nhân viên', '3 Lê Lợi, TP. Huế', CompanyStatus::Approved],
            ['ABC Manufacturing', 'hr@abcmanufacturing.com', 'logo-manufacturing.png', 'Sản xuất', '100 - 500 nhân viên', 'KCN Tân Bình, TP. HCM', CompanyStatus::Pending],
        ];

        $companyModels = [];
        foreach ($companies as [$name, $email, $logo, $category, $size, $address, $status]) {
            $owner = User::create(['name' => $name, 'email' => $email, 'password' => 'password', 'role' => Role::Recruiter]);
            $companyModels[$name] = Company::create([
                'user_id' => $owner->id,
                'category_id' => $categories[$category]->id,
                'name' => $name,
                'logo' => 'frontend/assets/imgs/'.$logo,
                'size' => $size,
                'email' => $email,
                'phone' => '028 1234 5678',
                'address' => $address,
                'website' => 'https://example.com',
                'description' => "{$name} là doanh nghiệp hàng đầu trong lĩnh vực {$category}, môi trường làm việc chuyên nghiệp, đề cao học hỏi và phát triển bản thân.",
                'status' => $status,
            ]);
        }

        // [công ty, tiêu đề, ngành, địa điểm, lương min, lương max, kinh nghiệm, kỹ năng, trạng thái, số ngày còn hạn]
        $jobs = [
            ['TechVN Technology', 'Fresher Full Stack ReactJS', 'Công nghệ thông tin', 'TP. Hồ Chí Minh', 15, 20, 1, ['ReactJS', 'JavaScript', 'MySQL', 'Git'], JobStatus::Published, 30],
            ['TechVN Technology', 'Backend Developer (Laravel)', 'Công nghệ thông tin', 'TP. Hồ Chí Minh', 20, 30, 2, ['PHP', 'Laravel', 'MySQL', 'Git'], JobStatus::Published, 40],
            ['TechVN Technology', 'Tester (Manual)', 'Công nghệ thông tin', 'Hà Nội', 12, 18, 1, ['Excel', 'Giao tiếp'], JobStatus::Published, 20],
            ['TechVN Technology', 'DevOps Engineer', 'Công nghệ thông tin', 'TP. Hồ Chí Minh', 30, 45, 3, ['Git'], JobStatus::Pending, 45],
            ['TechVN Technology', 'Business Analyst', 'Công nghệ thông tin', 'Hà Nội', 18, 25, 2, ['Tiếng Anh', 'Excel'], JobStatus::Published, -5],
            ['Global Studio Inc', 'UI/UX Designer', 'Thiết kế', 'Toàn quốc (Remote)', 20, 28, 2, ['Figma', 'HTML/CSS'], JobStatus::Published, 25],
            ['Global Studio Inc', 'Frontend Developer (jQuery)', 'Công nghệ thông tin', 'Đà Nẵng', 15, 22, 1, ['HTML/CSS', 'JavaScript', 'jQuery'], JobStatus::Published, 35],
            ['Vina Real Estate Group', 'Chuyên viên Marketing', 'Marketing', 'Hà Nội', null, null, 1, ['SEO', 'Giao tiếp'], JobStatus::Published, 30],
            ['Vina Real Estate Group', 'Nhân viên kinh doanh BĐS', 'Bất động sản', 'TP. Hồ Chí Minh', 10, null, 0, ['Giao tiếp'], JobStatus::Published, 15],
            ['Vina Real Estate Group', 'Content Marketing', 'Marketing', 'Hà Nội', 12, 16, 1, ['SEO', 'Tiếng Anh'], JobStatus::Rejected, 30],
            ['SG Construction Group', 'Kỹ sư hiện trường', 'Xây dựng', 'Đà Nẵng', 18, 30, 2, ['AutoCAD'], JobStatus::Published, 28],
            ['SG Construction Group', 'Kỹ sư dự toán', 'Xây dựng', 'Đà Nẵng', 15, 25, 2, ['AutoCAD', 'Excel'], JobStatus::Published, 22],
            ['City International Hospital', 'Điều dưỡng viên', 'Y tế', 'Huế', 12, 20, 1, ['Giao tiếp'], JobStatus::Published, 30],
            ['City International Hospital', 'Kế toán bệnh viện', 'Tài chính - Kế toán', 'Huế', 10, 15, 1, ['Excel'], JobStatus::Published, 18],
            ['ABC Manufacturing', 'Kế toán tổng hợp', 'Tài chính - Kế toán', 'TP. Hồ Chí Minh', null, null, 2, ['Excel'], JobStatus::Pending, 30],
        ];

        $jobModels = [];
        foreach ($jobs as [$company, $title, $category, $location, $min, $max, $exp, $jobSkills, $status, $days]) {
            $job = JobPost::create([
                'company_id' => $companyModels[$company]->id,
                'category_id' => $categories[$category]->id,
                'location_id' => $locations[$location]->id,
                'title' => $title,
                'salary_min' => $min,
                'salary_max' => $max,
                'experience' => $exp,
                'quantity' => rand(1, 5),
                'deadline' => now()->addDays($days),
                'description' => "Tham gia đội ngũ {$company} ở vị trí {$title}.\nThực hiện các công việc chuyên môn theo phân công của quản lý.\nPhối hợp với các phòng ban liên quan để hoàn thành mục tiêu chung.",
                'requirements' => "Tốt nghiệp chuyên ngành liên quan.\nCó tinh thần trách nhiệm, chủ động trong công việc.\nKỹ năng: ".implode(', ', $jobSkills).'.',
                'benefits' => "Lương tháng 13, thưởng theo hiệu quả công việc.\nĐóng BHXH đầy đủ, 12 ngày phép/năm.\nDu lịch công ty hằng năm.",
                'status' => $status,
                'created_at' => now()->subDays(rand(0, 20)),
            ]);
            $job->skills()->attach(collect($jobSkills)->map(fn ($s) => $skills[$s]->id));
            $jobModels[] = $job;
        }

        $candidates = [
            ['Nguyễn Văn An', 'an.nguyen@example.com', 'Lập trình viên Web', ['HTML/CSS', 'JavaScript', 'ReactJS', 'PHP', 'Laravel', 'MySQL', 'Git']],
            ['Trần Thị Bình', 'binh.tran@example.com', 'Backend Developer', ['PHP', 'Laravel', 'MySQL']],
            ['Lê Hoàng Cường', 'cuong.le@example.com', 'Tester', ['Excel', 'Giao tiếp']],
            ['Phạm Minh Dũng', 'dung.pham@example.com', 'Chuyên viên Marketing', ['SEO', 'Tiếng Anh', 'Giao tiếp']],
            ['Võ Thị Em', 'em.vo@example.com', 'UI/UX Designer', ['Figma', 'HTML/CSS']],
            ['Đặng Quốc Phong', 'phong.dang@example.com', 'Kỹ sư xây dựng', ['AutoCAD', 'Excel']],
        ];

        $statuses = ApplicationStatus::cases();
        foreach ($candidates as $i => [$name, $email, $title, $cvSkills]) {
            $user = User::create([
                'name' => $name, 'email' => $email, 'password' => 'password', 'role' => Role::Candidate,
                'phone' => '090'.rand(1000000, 9999999), 'address' => 'TP. Hồ Chí Minh', 'birthday' => '2004-05-20',
            ]);
            $cv = Cv::create([
                'user_id' => $user->id,
                'category_id' => $categories['Công nghệ thông tin']->id,
                'title' => $title,
                'objective' => "Mong muốn phát triển sự nghiệp ở vị trí {$title}, học hỏi và đóng góp cho doanh nghiệp.",
                'educations' => [['school' => 'Trường ĐH Công nghệ Thông tin - ĐHQG TP.HCM', 'major' => 'Hệ thống thông tin', 'start' => '2022', 'end' => '2026']],
                'experiences' => [['company' => 'TechVN Technology', 'position' => 'Thực tập sinh', 'start' => '06/2025', 'end' => '09/2025', 'description' => 'Tham gia phát triển dự án nội bộ.']],
            ]);
            $cv->skills()->attach(collect($cvSkills)->map(fn ($s) => $skills[$s]->id));

            // Mỗi ứng viên nộp vào 2-3 tin đang hiển thị
            collect($jobModels)->filter(fn ($j) => $j->status === JobStatus::Published)
                ->shuffle()->take(rand(2, 3))
                ->each(fn ($job) => Application::create([
                    'job_post_id' => $job->id,
                    'user_id' => $user->id,
                    'cover_letter' => 'Em rất quan tâm đến vị trí này và tin rằng mình phù hợp với yêu cầu của công ty.',
                    'status' => $statuses[($i + $job->id) % count($statuses)],
                ]));
        }
    }
}
