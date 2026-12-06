@if (! $company->isApproved())
    <div class="alert alert-warning">
        <i class="fa-solid fa-hourglass-half"></i>
        @if ($company->status === \App\Enums\CompanyStatus::Locked)
            Công ty của bạn đã bị <b>khoá</b>. Vui lòng liên hệ Admin.
        @else
            Công ty của bạn đang <b>chờ Admin duyệt</b>. Bạn chưa thể đăng tin cho đến khi được duyệt.
            Hãy <a href="{{ route('recruiter.company.edit') }}" class="fw-semibold text-decoration-underline">hoàn thiện hồ sơ công ty</a> để được duyệt nhanh hơn.
        @endif
    </div>
@endif
