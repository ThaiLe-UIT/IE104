@php($company = auth()->user()->company)
<aside class="fm-sidebar">
    <div class="fm-user">
        <img src="{{ $company->logo_url }}" alt="Logo công ty" style="object-fit: contain">
        <h3>{{ $company->name }}</h3>
        <p class="fm-meta">Nhà tuyển dụng</p>
    </div>
    <a href="{{ route('recruiter.dashboard') }}" @class(['active' => request()->routeIs('recruiter.dashboard')])><i class="fa-solid fa-chart-line"></i> Bảng điều khiển</a>
    <a href="{{ route('recruiter.company.edit') }}" @class(['active' => request()->routeIs('recruiter.company.*')])><i class="fa-solid fa-building"></i> Hồ sơ công ty</a>
    <a href="{{ route('recruiter.jobs.index') }}" @class(['active' => request()->routeIs('recruiter.jobs.index', 'recruiter.jobs.edit')])><i class="fa-solid fa-briefcase"></i> Tin tuyển dụng</a>
    <a href="{{ route('recruiter.jobs.create') }}" @class(['active' => request()->routeIs('recruiter.jobs.create')])><i class="fa-solid fa-plus"></i> Đăng tin mới</a>
    <a href="{{ route('recruiter.applicants.index') }}" @class(['active' => request()->routeIs('recruiter.applicants.*')])><i class="fa-solid fa-users"></i> Ứng viên</a>
    <a href="{{ route('notifications.index') }}" @class(['active' => request()->routeIs('notifications.*')])><i class="fa-solid fa-bell"></i> Thông báo</a>
</aside>
