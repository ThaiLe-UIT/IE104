<a href="{{ route('companies.show', $company) }}" class="cpn-detail">
    <div class="grid-card">
        <div class="fm-card-header">
            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="company-logo">
            <div class="title">
                <h3>{{ $company->name }}</h3>
                <p>{{ $company->category?->name }}</p>
            </div>
        </div>
        <div class="fm-card-footer">
            <span class="footer-item"><i class="fa-solid fa-briefcase"></i> {{ $company->visible_jobs_count }} việc làm</span>
            <span class="footer-item">{{ trim(\Illuminate\Support\Str::afterLast((string) $company->address, ',')) }}</span>
        </div>
    </div>
</a>
