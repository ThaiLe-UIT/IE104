<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\Role;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Họ tên')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('role')->label('Vai trò')->badge(),
                IconColumn::make('is_locked')->label('Bị khoá')->boolean(),
                TextColumn::make('created_at')->label('Ngày tạo')->dateTime('d/m/Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')->label('Vai trò')->options(Role::class),
                TernaryFilter::make('is_locked')->label('Bị khoá'),
            ])
            ->recordActions([
                Action::make('lock')
                    ->label('Khoá')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => ! $record->is_locked && $record->isNot(auth()->user()))
                    ->action(fn (User $record) => $record->update(['is_locked' => true])),
                Action::make('unlock')
                    ->label('Mở khoá')
                    ->icon('heroicon-o-lock-open')
                    ->color('success')
                    ->visible(fn (User $record): bool => $record->is_locked)
                    ->action(fn (User $record) => $record->update(['is_locked' => false])),
                EditAction::make(),
            ]);
    }
}
