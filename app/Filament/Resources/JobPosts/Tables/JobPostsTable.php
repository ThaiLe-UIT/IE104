<?php

namespace App\Filament\Resources\JobPosts\Tables;

use App\Enums\JobStatus;
use App\Models\JobPost;
use App\Notifications\SystemNotification;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JobPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Tiêu đề')->searchable()->sortable()->limit(40),
                TextColumn::make('company.name')->label('Công ty')->searchable(),
                TextColumn::make('category.name')->label('Ngành'),
                TextColumn::make('location.name')->label('Địa điểm'),
                TextColumn::make('deadline')->label('Hạn nộp')->date('d/m/Y')->sortable(),
                TextColumn::make('applications_count')->label('Hồ sơ')->counts('applications')->sortable(),
                TextColumn::make('status')->label('Trạng thái')->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Trạng thái')->options(JobStatus::class),
                SelectFilter::make('company')->label('Công ty')->relationship('company', 'name'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Xem')
                    ->icon('heroicon-o-eye')
                    ->url(fn (JobPost $record): string => route('jobs.show', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (JobPost $record): bool => $record->isVisible()),
                self::reviewAction('approve', 'Duyệt', 'heroicon-o-check-circle', 'success', JobStatus::Published, 'đã được duyệt'),
                self::reviewAction('reject', 'Từ chối', 'heroicon-o-x-circle', 'danger', JobStatus::Rejected, 'bị từ chối'),
                EditAction::make(),
            ]);
    }

    private static function reviewAction(string $name, string $label, string $icon, string $color, JobStatus $status, string $result): Action
    {
        return Action::make($name)
            ->label($label)
            ->icon($icon)
            ->color($color)
            ->requiresConfirmation()
            ->visible(fn (JobPost $record): bool => $record->status === JobStatus::Pending)
            ->action(function (JobPost $record) use ($status, $result) {
                $record->update(['status' => $status]);
                $record->company->user->notify(new SystemNotification(
                    "Tin \"{$record->title}\" {$result}",
                    route('recruiter.jobs.index'),
                ));
            });
    }
}
