<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadge;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ApplicationStatus: string implements HasColor, HasLabel
{
    use HasBadge;

    case Submitted = 'submitted';
    case Viewed = 'viewed';
    case Interview = 'interview';
    case Accepted = 'accepted';
    case Rejected = 'rejected';

    public function getLabel(): string
    {
        return match ($this) {
            self::Submitted => 'Đã nộp',
            self::Viewed => 'Đã xem',
            self::Interview => 'Phỏng vấn',
            self::Accepted => 'Đạt',
            self::Rejected => 'Từ chối',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Submitted => 'gray',
            self::Viewed => 'info',
            self::Interview => 'warning',
            self::Accepted => 'success',
            self::Rejected => 'danger',
        };
    }
}
