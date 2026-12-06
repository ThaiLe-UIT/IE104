@php($user = auth()->user())
<header class="header">
    <nav class="fm-container nav-container">
        <a href="{{ route('home') }}" class="logo">Forest<span>MAP</span></a>

        <button class="navbar-toggle" aria-label="Mở menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <ul class="navbar-menu">
            <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Trang chủ</a></li>
            <li><a href="{{ route('jobs.index') }}" @class(['active' => request()->routeIs('jobs.*')])>Việc làm</a></li>
            <li><a href="{{ route('companies.index') }}" @class(['active' => request()->routeIs('companies.*')])>Công ty</a></li>
            <li><a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>Liên hệ</a></li>
        </ul>

        @guest
            <div class="navbar-btn">
                <a href="{{ route('login') }}" class="fm-btn fm-btn-outline">Đăng nhập</a>
                <a href="{{ route('register') }}#recruiter" class="fm-btn fm-btn-primary">Đăng tuyển</a>
            </div>
        @else
            @php($unread = $user->unreadNotifications()->count())
            <div class="navbar-btn navbar-user">
                <div class="dropdown">
                    <button class="fm-icon-btn" data-bs-toggle="dropdown" aria-label="Thông báo">
                        <i class="fa-solid fa-bell"></i><span class="fm-badge">{{ $unread ?: '' }}</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end fm-notif-menu">
                        @forelse ($user->notifications()->latest()->take(5)->get() as $notification)
                            @include('partials.notification-item', ['class' => ''])
                        @empty
                            <p class="text-center fm-meta py-3">Chưa có thông báo</p>
                        @endforelse
                        <a href="{{ route('notifications.index') }}" class="dropdown-item text-center py-2">Xem tất cả</a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="fm-btn fm-btn-outline dropdown-toggle" data-bs-toggle="dropdown">{{ $user->name }}</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if ($user->hasRole(\App\Enums\Role::Candidate))
                            <li><a class="dropdown-item" href="{{ route('candidate.profile.edit') }}"><i class="fa-solid fa-user"></i> Hồ sơ cá nhân</a></li>
                            <li><a class="dropdown-item" href="{{ route('candidate.cv.edit') }}"><i class="fa-solid fa-file-lines"></i> CV của tôi</a></li>
                            <li><a class="dropdown-item" href="{{ route('candidate.applications.index') }}"><i class="fa-solid fa-paper-plane"></i> Việc đã ứng tuyển</a></li>
                            <li><a class="dropdown-item" href="{{ route('candidate.saved-jobs.index') }}"><i class="fa-solid fa-heart"></i> Việc làm đã lưu</a></li>
                        @elseif ($user->hasRole(\App\Enums\Role::Recruiter))
                            <li><a class="dropdown-item" href="{{ route('recruiter.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Bảng điều khiển</a></li>
                            <li><a class="dropdown-item" href="{{ route('recruiter.company.edit') }}"><i class="fa-solid fa-building"></i> Hồ sơ công ty</a></li>
                            <li><a class="dropdown-item" href="{{ route('recruiter.jobs.index') }}"><i class="fa-solid fa-briefcase"></i> Tin tuyển dụng</a></li>
                        @else
                            <li><a class="dropdown-item" href="{{ url('/admin') }}"><i class="fa-solid fa-gauge"></i> Trang quản trị</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="post">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        @endguest
    </nav>
</header>
