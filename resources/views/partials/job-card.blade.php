<a href="{{ route('jobs.show', $job) }}" class="job-detail">
    <div class="grid-card">
        <div class="fm-card-header">
            <img src="{{ $job->company->logo_url }}" alt="{{ $job->company->name }}" class="company-logo">
            <div class="title">
                <h3>{{ $job->title }}</h3>
                <p>{{ $job->company->name }}</p>
            </div>
        </div>
        <div class="fm-card-footer">
            <span class="footer-item">{{ $job->salary_text }}</span>
            <span class="footer-item">{{ $job->location->name }}</span>
        </div>
    </div>
</a>
