<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Họ tên')->required()->maxLength(255),
                TextInput::make('email')->label('Email')->email()->required()->unique(ignoreRecord: true),
                // Đổi vai trò sẽ làm lệch dữ liệu (công ty, CV) nên chỉ cho xem
                Select::make('role')->label('Vai trò')->options(Role::class)->disabled(),
                TextInput::make('phone')->label('Số điện thoại')->tel()->maxLength(20),
                Toggle::make('is_locked')->label('Khoá tài khoản'),
            ]);
    }
}
