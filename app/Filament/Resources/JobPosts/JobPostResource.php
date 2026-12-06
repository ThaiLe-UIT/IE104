<?php

namespace App\Filament\Resources\JobPosts;

use App\Enums\JobStatus;
use App\Filament\Resources\JobPosts\Pages\EditJobPost;
use App\Filament\Resources\JobPosts\Pages\ListJobPosts;
use App\Filament\Resources\JobPosts\Schemas\JobPostForm;
use App\Filament\Resources\JobPosts\Tables\JobPostsTable;
use App\Models\JobPost;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** FR10: duyệt nội dung tin tuyển dụng. Tin do NTD tạo ở trang người dùng. */
class JobPostResource extends Resource
{
    protected static ?string $model = JobPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return 'tin tuyển dụng';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Quản lý';
    }

    public static function getNavigationBadge(): ?string
    {
        $pending = JobPost::where('status', JobStatus::Pending)->count();

        return $pending ? (string) $pending : null;
    }

    public static function form(Schema $schema): Schema
    {
        return JobPostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobPostsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobPosts::route('/'),
            'edit' => EditJobPost::route('/{record}/edit'),
        ];
    }
}
