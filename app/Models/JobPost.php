<?php

namespace App\Models;

use App\Enums\CompanyStatus;
use App\Enums\JobStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['company_id', 'category_id', 'location_id', 'title', 'salary_min', 'salary_max', 'experience', 'quantity', 'deadline', 'description', 'requirements', 'benefits', 'status'])]
class JobPost extends Model
{
    use HasFactory;

    public const EXPERIENCES = [
        0 => 'Chưa có kinh nghiệm',
        1 => 'Dưới 1 năm',
        2 => '1 - 3 năm',
        3 => 'Trên 3 năm',
    ];

    protected function casts(): array
    {
        return [
            'status' => JobStatus::class,
            'deadline' => 'date',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /** Tin khách được thấy: đã duyệt, còn hạn, công ty đã duyệt. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', JobStatus::Published)
            ->whereDate('deadline', '>=', today())
            ->whereHas('company', fn ($q) => $q->where('status', CompanyStatus::Approved));
    }

    public function isVisible(): bool
    {
        return $this->status === JobStatus::Published
            && $this->deadline->gte(today())
            && $this->company->isApproved();
    }

    public function isExpired(): bool
    {
        return $this->deadline->lt(today());
    }

    /** Nhãn + class badge, có thêm trạng thái "Hết hạn" tính từ deadline. */
    public function displayStatus(): array
    {
        if ($this->status === JobStatus::Published && $this->isExpired()) {
            return ['Hết hạn', 'text-bg-secondary'];
        }

        return [$this->status->getLabel(), $this->status->badgeClass()];
    }

    public function getSalaryTextAttribute(): string
    {
        return match (true) {
            $this->salary_min && $this->salary_max => "{$this->salary_min} - {$this->salary_max} triệu",
            (bool) $this->salary_min => "Từ {$this->salary_min} triệu",
            (bool) $this->salary_max => "Đến {$this->salary_max} triệu",
            default => 'Thoả thuận',
        };
    }

    public function getExperienceTextAttribute(): string
    {
        return self::EXPERIENCES[$this->experience] ?? '';
    }
}
