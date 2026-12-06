<form action="{{ route('recruiter.applicants.status', $application) }}" method="post">
    @csrf
    @method('patch')
    <select name="status" class="form-select form-select-sm fm-auto-submit" aria-label="Đổi trạng thái hồ sơ">
        @foreach (\App\Enums\ApplicationStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected($application->status === $status)>{{ $status->getLabel() }}</option>
        @endforeach
    </select>
</form>
