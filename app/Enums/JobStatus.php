<?php

namespace App\Enums;

use App\Enums\Concerns\HasBadge;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/** "Hết hạn" không lưu ở đây: tính từ deadline (JobPost::displayStatus). */
enum JobStatus: string implements HasColor, HasLabel
{
    use HasBadge;

    case Pending = 'pending';
    case Published = 'published';
    case Rejected = 'rejected';
    case Closed = 'closed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Chờ duyệt',
            self::Published => 'Đang hiển thị',
            self::Rejected => 'Từ chối',
            self::Closed => 'Đã đóng',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Published => 'success',
            self::Rejected => 'danger',
            self::Closed => 'gray',
        };
    }
}
