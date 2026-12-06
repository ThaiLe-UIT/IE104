<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ForestMap</title>
    <link rel="icon" href="{{ asset('frontend/assets/imgs/logo-forestMap.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/css/auth.css') }}">
</head>
<body>
    <header>
        <div class="header-container">
            <a href="{{ route('home') }}" class="logo">Forest<span>MAP</span></a>
        </div>
    </header>

    <main>
        <div class="fm-container @yield('box_class')">
            @yield('content')
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <h3>ForestMap</h3>
                <p>Kết nối ứng viên với những nhà tuyển dụng hàng đầu. Từ hạt giống đến thành công.</p>
            </div>

            <div class="footer-links">
                <h4>Liên kết nhanh</h4>
                <a href="{{ route('home') }}">Trang chủ</a>
                <a href="{{ route('jobs.index') }}">Việc làm</a>
                <a href="{{ route('companies.index') }}">Công ty</a>
            </div>

            <div class="footer-contact">
                <h4>Liên hệ</h4>
                <p><i class="fa-solid fa-phone"></i> +84 123 456 789</p>
                <p><i class="fa-solid fa-envelope"></i> contact@forestmap.com</p>
                <p><i class="fa-solid fa-location-dot"></i> TP. Hồ Chí Minh</p>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="social">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
            <p>© {{ date('Y') }} ForestMap. Bảo lưu mọi quyền.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('frontend/js/script.js') }}"></script>
</body>
</html>
