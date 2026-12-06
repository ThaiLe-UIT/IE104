$(function () {
    const currentPage = location.pathname.split('/').pop() || 'index.html';

    // Nạp header/footer/sidebar dùng chung (chỉ chạy qua http, không chạy với file://)
    $('[data-include]').each(function () {
        const $box = $(this);
        $box.load($box.data('include'), function () {
            $box.find('a[href="' + currentPage + '"]').addClass('active');
            const section = $('body').data('section');
            if (section) $box.find('.navbar-menu a[data-section="' + section + '"]').addClass('active');
            $box.children().unwrap(); // bỏ div bọc để header sticky hoạt động
        });
    });

    // Menu mobile (dùng delegate vì header có thể được nạp sau)
    $(document).on('click', '.navbar-toggle', function () {
        $(this).toggleClass('active');
        $('.navbar-menu, .navbar-btn').toggleClass('active');
    });

    // Dropdown chọn địa điểm ở ô tìm kiếm
    $(document).on('click', '.selected-location', function () {
        $('.location-dropdown').toggleClass('active');
    });

    $(document).on('change', '.location-dropdown input', function () {
        const selected = $('.location-dropdown input:checked').map(function () {
            return $(this).parent().text().trim();
        }).get();

        $('.selected-location span').text(
            selected.length === 0 ? 'Địa điểm'
                : selected.length === 1 ? selected[0]
                    : selected[0] + ' +' + (selected.length - 1)
        );
    });

    // Hiện/ẩn mật khẩu
    $(document).on('click', '.password-toggle', function () {
        const $input = $(this).siblings('input');
        $input.attr('type', $input.attr('type') === 'password' ? 'text' : 'password');
        $(this).toggleClass('fa-eye fa-eye-slash active');
    });

    // Đăng ký: chọn "Nhà tuyển dụng" thì hiện ô tên công ty
    function toggleCompanyField() {
        const isRecruiter = $('input[name="role"]:checked').val() === 'recruiter';
        $('#companyField').toggle(isRecruiter).find('input').prop('required', isRecruiter);
    }
    if (location.hash === '#recruiter') $('#roleRecruiter').prop('checked', true);
    $('input[name="role"]').on('change', toggleCompanyField);
    toggleCompanyField();

    // Xác nhận trước khi xoá / đổi trạng thái
    function askConfirm(e) {
        if (!confirm($(this).data('confirm'))) e.preventDefault();
    }
    $(document).on('click', 'a[data-confirm], button[data-confirm]', askConfirm);
    $(document).on('submit', 'form[data-confirm]', askConfirm);

    // Đổi trạng thái hồ sơ: chọn xong là gửi form
    $(document).on('change', '.fm-auto-submit', function () {
        $(this).closest('form').trigger('submit');
    });

    // Xem trước ảnh khi chọn file (avatar, logo)
    $(document).on('change', 'input[type="file"][data-preview]', function () {
        const file = this.files[0];
        if (file) $($(this).data('preview')).attr('src', URL.createObjectURL(file));
    });

    // Form CV: thêm/xoá khối học vấn, kinh nghiệm, dự án
    $(document).on('click', '[data-repeat-add]', function () {
        const $list = $($(this).data('repeat-add'));
        const index = Date.now();
        const html = $($list.data('template')).html().replace(/__INDEX__/g, index);
        $list.append(html);
    });

    $(document).on('click', '.fm-remove', function () {
        $(this).closest('.fm-repeat-item').remove();
    });

    // Thông báo: bấm vào thì đánh dấu đã đọc
    $(document).on('click', '.fm-notif-item.unread', function () {
        $(this).removeClass('unread');
        const $badge = $('.fm-badge');
        const count = parseInt($badge.text(), 10) - 1;
        $badge.text(count > 0 ? count : '');
        const url = $(this).data('read-url');
        if (url) $.post(url, { _token: $('meta[name="csrf-token"]').attr('content') });
    });

    // Lưu / bỏ lưu việc làm bằng AJAX (trang tĩnh không có data-url thì chỉ đổi giao diện)
    $(document).on('click', '.fm-save-job', function () {
        const $btn = $(this);
        const render = function (saved) {
            $btn.toggleClass('saved', saved);
            $btn.find('i').toggleClass('fa-solid', saved).toggleClass('fa-regular', !saved);
            $btn.find('span').text(saved ? 'Đã lưu' : 'Lưu tin');
        };
        const url = $btn.data('url');

        if (!url) {
            render(!$btn.hasClass('saved'));
            return;
        }

        $btn.prop('disabled', true);
        $.post(url, { _token: $('meta[name="csrf-token"]').attr('content') })
            .done(function (res) {
                render(res.saved);
                if (!res.saved && $btn.data('remove')) $btn.closest($btn.data('remove')).fadeOut();
            })
            .fail(function () { alert('Không lưu được tin, vui lòng thử lại.'); })
            .always(function () { $btn.prop('disabled', false); });
    });

    $(document).on('click', '.fm-print', function () {
        window.print();
    });

    // Biểu đồ trang chủ / dashboard
    if (window.Chart) {
        $('canvas[data-chart]').each(function () {
            new Chart(this, $(this).data('chart'));
        });
    }
});
