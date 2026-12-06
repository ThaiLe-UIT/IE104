<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Enums\CompanyStatus;
use App\Models\Company;
use App\Notifications\SystemNotification;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('logo_url')->label('Logo')->square(),
                TextColumn::make('name')->label('Tên công ty')->searchable()->sortable(),
                TextColumn::make('user.email')->label('Tài khoản')->searchable(),
                TextColumn::make('category.name')->label('Lĩnh vực'),
                TextColumn::make('job_posts_count')->label('Số tin')->counts('jobPosts')->sortable(),
                TextColumn::make('status')->label('Trạng thái')->badge(),
                TextColumn::make('created_at')->label('Ngày đăng ký')->dateTime('d/m/Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Trạng thái')->options(CompanyStatus::class),
            ])
            ->recordActions([
                self::statusAction('approve', 'Duyệt', 'heroicon-o-check-circle', 'success', CompanyStatus::Approved, 'Công ty của bạn đã được duyệt. Bạn có thể đăng tin tuyển dụng.'),
                self::statusAction('lock', 'Khoá', 'heroicon-o-lock-closed', 'danger', CompanyStatus::Locked, 'Công ty của bạn đã bị khoá. Vui lòng liên hệ Admin.'),
                EditAction::make(),
            ]);
    }

    private static function statusAction(string $name, string $label, string $icon, string $color, CompanyStatus $status, string $message): Action
    {
        return Action::make($name)
            ->label($label)
            ->icon($icon)
            ->color($color)
            ->requiresConfirmation()
            ->visible(fn (Company $record): bool => $record->status !== $status)
            ->action(function (Company $record) use ($status, $message) {
                $record->update(['status' => $status]);
                $record->user->notify(new SystemNotification($message, route('recruiter.dashboard')));
            });
    }
}
