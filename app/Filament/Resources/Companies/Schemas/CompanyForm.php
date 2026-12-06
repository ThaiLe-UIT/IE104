<?php

namespace App\Filament\Resources\Companies\Schemas;

use App\Enums\CompanyStatus;
use App\Models\Company;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Tên công ty')->required()->maxLength(255),
                Select::make('status')->label('Trạng thái')->options(CompanyStatus::class)->required(),
                Select::make('category_id')->label('Lĩnh vực')->relationship('category', 'name'),
                Select::make('size')->label('Quy mô')->options(array_combine(Company::SIZES, Company::SIZES)),
                TextInput::make('website')->label('Website')->url(),
                TextInput::make('phone')->label('Điện thoại')->tel(),
                TextInput::make('email')->label('Email liên hệ')->email(),
                TextInput::make('address')->label('Địa chỉ'),
                Textarea::make('description')->label('Giới thiệu')->rows(5)->columnSpanFull(),
            ]);
    }
}
