<aside class="fm-sidebar">
    <div class="fm-user">
        <img src="{{ auth()->user()->avatar_url }}" alt="Ảnh đại diện">
        <h3>{{ auth()->user()->name }}</h3>
        <p class="fm-meta">Ứng viên</p>
    </div>
    <a href="{{ route('candidate.profile.edit') }}" @class(['active' => request()->routeIs('candidate.profile.*')])><i class="fa-solid fa-user"></i> Hồ sơ cá nhân</a>
    <a href="{{ route('candidate.cv.edit') }}" @class(['active' => request()->routeIs('candidate.cv.edit')])><i class="fa-solid fa-pen-to-square"></i> Tạo / sửa CV</a>
    <a href="{{ route('candidate.cv.show') }}" @class(['active' => request()->routeIs('candidate.cv.show')])><i class="fa-solid fa-file-lines"></i> Xem CV</a>
    <a href="{{ route('candidate.applications.index') }}" @class(['active' => request()->routeIs('candidate.applications.*')])><i class="fa-solid fa-paper-plane"></i> Việc đã ứng tuyển</a>
    <a href="{{ route('candidate.saved-jobs.index') }}" @class(['active' => request()->routeIs('candidate.saved-jobs.*')])><i class="fa-solid fa-heart"></i> Việc làm đã lưu</a>
    <a href="{{ route('notifications.index') }}" @class(['active' => request()->routeIs('notifications.*')])><i class="fa-solid fa-bell"></i> Thông báo</a>
</aside>
