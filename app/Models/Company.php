<?php

namespace App\Models;

use App\Enums\CompanyStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'category_id', 'name', 'logo', 'size', 'website', 'phone', 'email', 'address', 'description', 'status'])]
class Company extends Model
{
    use HasFactory;

    public const SIZES = ['Dưới 50 nhân viên', '50 - 100 nhân viên', '100 - 500 nhân viên', 'Trên 500 nhân viên'];

    protected function casts(): array
    {
        return ['status' => CompanyStatus::class];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function jobPosts(): HasMany
    {
        return $this->hasMany(JobPost::class);
    }

    public function isApproved(): bool
    {
        return $this->status === CompanyStatus::Approved;
    }

    public function scopeApproved($query)
    {
        return $query->where('status', CompanyStatus::Approved);
    }

    public function getLogoUrlAttribute(): string
    {
        if (! $this->logo) {
            return asset('frontend/assets/imgs/logo-forestMap.png');
        }

        // Dữ liệu seed dùng ảnh có sẵn trong public/frontend, ảnh upload nằm ở storage
        return asset(str_starts_with($this->logo, 'frontend/') ? $this->logo : 'storage/'.$this->logo);
    }
}
