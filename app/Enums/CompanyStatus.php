<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadge;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CompanyStatus: string implements HasColor, HasLabel
{
    use HasBadge;

    case Pending = 'pending';
    case Approved = 'approved';
    case Locked = 'locked';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Chờ duyệt',
            self::Approved => 'Đã duyệt',
            self::Locked => 'Bị khoá',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'success',
            self::Locked => 'danger',
        };
    }
}
