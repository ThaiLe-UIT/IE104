<?php

namespace App\Filament\Resources\JobPosts\Schemas;

use App\Enums\JobStatus;
use App\Models\JobPost;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JobPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label('Tiêu đề')->required()->maxLength(255)->columnSpanFull(),
                Select::make('status')->label('Trạng thái')->options(JobStatus::class)->required(),
                Select::make('company_id')->label('Công ty')->relationship('company', 'name')->disabled(),
                Select::make('category_id')->label('Ngành nghề')->relationship('category', 'name')->required(),
                Select::make('location_id')->label('Địa điểm')->relationship('location', 'name')->required(),
                TextInput::make('salary_min')->label('Lương từ (triệu)')->numeric()->minValue(0),
                TextInput::make('salary_max')->label('Lương đến (triệu)')->numeric()->minValue(0),
                Select::make('experience')->label('Kinh nghiệm')->options(JobPost::EXPERIENCES)->required(),
                DatePicker::make('deadline')->label('Hạn nộp')->required(),
                Select::make('skills')->label('Kỹ năng')->relationship('skills', 'name')->multiple()->columnSpanFull(),
                Textarea::make('description')->label('Mô tả')->rows(5)->required()->columnSpanFull(),
                Textarea::make('requirements')->label('Yêu cầu')->rows(4)->columnSpanFull(),
                Textarea::make('benefits')->label('Quyền lợi')->rows(4)->columnSpanFull(),
            ]);
    }
}
