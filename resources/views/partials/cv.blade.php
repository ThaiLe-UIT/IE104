@php($owner = $cv->user)
<article class="fm-cv">
    <div class="fm-cv-head">
        <img src="{{ $owner->avatar_url }}" alt="Ảnh đại diện">
        <div>
            <h1>{{ $owner->name }}</h1>
            <p class="fw-semibold">{{ $cv->title }}</p>
            <p class="fm-meta">
                <i class="fa-solid fa-envelope"></i> {{ $owner->email }} &nbsp;
                @if ($owner->phone)<i class="fa-solid fa-phone"></i> {{ $owner->phone }} &nbsp;@endif
                @if ($owner->address)<i class="fa-solid fa-location-dot"></i> {{ $owner->address }}@endif
            </p>
        </div>
    </div>

    @if ($cv->objective)
        <h2>Mục tiêu nghề nghiệp</h2>
        <p style="white-space: pre-line">{{ $cv->objective }}</p>
    @endif

    @if ($cv->skills->isNotEmpty())
        <h2>Kỹ năng</h2>
        <div>
            @foreach ($cv->skills as $skill)
                <span class="fm-tag">{{ $skill->name }}</span>
            @endforeach
        </div>
    @endif

    @if ($cv->educations)
        <h2>Học vấn</h2>
        @foreach ($cv->educations as $edu)
            <div class="fm-cv-item">
                <h3>{{ $edu['school'] }}</h3>
                <span>{{ collect([$edu['major'] ?? null, collect([$edu['start'] ?? null, $edu['end'] ?? null])->filter()->join(' - ')])->filter()->join(' · ') }}</span>
            </div>
        @endforeach
    @endif

    @if ($cv->experiences)
        <h2>Kinh nghiệm / Dự án</h2>
        @foreach ($cv->experiences as $exp)
            <div class="fm-cv-item">
                <h3>{{ collect([$exp['position'] ?? null, $exp['company']])->filter()->join(' - ') }}</h3>
                <span>{{ collect([$exp['start'] ?? null, $exp['end'] ?? null])->filter()->join(' - ') }}</span>
                @if (! empty($exp['description']))
                    <p style="white-space: pre-line">{{ $exp['description'] }}</p>
                @endif
            </div>
        @endforeach
    @endif
</article>
