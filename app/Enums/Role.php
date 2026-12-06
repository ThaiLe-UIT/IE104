<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Role: string implements HasLabel
{
    case Candidate = 'candidate';
    case Recruiter = 'recruiter';
    case Admin = 'admin';

    public function getLabel(): string
    {
        return match ($this) {
            self::Candidate => 'Ứng viên',
            self::Recruiter => 'Nhà tuyển dụng',
            self::Admin => 'Quản trị viên',
        };
    }
}
