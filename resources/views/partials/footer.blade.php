<footer class="fm-container footer" id="contact">
    <div class="footer-top">
        <div class="footer-brand">
            <h2>ForestMap</h2>
            <p>Kết nối ứng viên với những nhà tuyển dụng hàng đầu. Từ hạt giống đến thành công.</p>
        </div>
        <div class="footer-links">
            <h3>Liên kết nhanh</h3>
            <ul>
                <li><a href="{{ route('home') }}">Trang chủ</a></li>
                <li><a href="{{ route('jobs.index') }}">Việc làm</a></li>
                <li><a href="{{ route('companies.index') }}">Công ty</a></li>
                <li><a href="{{ route('register') }}#recruiter">Đăng tuyển</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <h3>Ngành nghề</h3>
            <ul>
                @foreach ($footerCategories as $category)
                    <li><a href="{{ route('jobs.index', ['category' => [$category->id]]) }}">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="footer-contact">
            <h3>Liên hệ</h3>
            <p><i class="fa-solid fa-phone"></i> +84 123 456 789</p>
            <p><i class="fa-solid fa-envelope"></i> contact@forestmap.com</p>
            <p><i class="fa-solid fa-location-dot"></i> TP. Hồ Chí Minh</p>
        </div>
    </div>

    <div class="footer-social">
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} ForestMap. Bảo lưu mọi quyền.</p>
    </div>
</footer>
