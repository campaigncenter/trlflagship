<?php

namespace App\Filament\Resources\Joins\Tables;

use App\Enums\GiftEnum;
use App\Filament\Exports\JoinExporter;
use App\Models\Join;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class JoinsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('interests')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('gift')
                    ->badge()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('gift_card')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                IconColumn::make('has_used_gift_card')
                    ->sortable()
                    ->icon(function ($record) {
                        return match ($record->gift) {
                          GiftEnum::Online => 'heroicon-o-question-mark-circle',
                          GiftEnum::Store, GiftEnum::Authentication => $record->has_used_gift_card ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle',
                        };
                    })
                    ->color(function ($record) {
                        return match ($record->gift) {
                            GiftEnum::Online => 'info',
                            GiftEnum::Store, GiftEnum::Authentication => $record->has_used_gift_card ? 'success' : 'danger',
                        };
                    })
                    ->toggleable(),
                IconColumn::make('wants_newsletter')
                    ->boolean()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('gift')
                    ->options(GiftEnum::class),
                TernaryFilter::make('has_used_gift_card')
                    ->boolean(),
                TernaryFilter::make('wants_newsletter'),
            ])
            ->recordActions([
                Action::make('Mark Gift Card as used')
                    ->label('Mark Gift Card as used')
                    ->requiresConfirmation()
                    ->icon(Heroicon::OutlinedArchiveBoxXMark)
                    ->visible(fn (Join $record) => $record->gift !== GiftEnum::Online && !$record->has_used_gift_card)
                    ->action(function (Join $record) {
                        $record->has_used_gift_card = true;
                        $record->save();
                        Notification::make()
                            ->title('Gift Card marked as used')
                            ->success()
                            ->send();
                    }),
                Action::make('Mark Gift Card as unused')
                    ->label('Mark Gift Card as unused')
                    ->requiresConfirmation()
                    ->icon(Heroicon::OutlinedArchiveBoxXMark)
                    ->visible(fn (Join $record) => $record->gift !== GiftEnum::Online && $record->has_used_gift_card)
                    ->action(function (Join $record) {
                        $record->has_used_gift_card = false;
                        $record->save();
                        Notification::make()
                            ->title('Gift Card marked as used')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make()
                        ->label('Export Selected')
                        ->exporter(JoinExporter::class)
                        ->formats([
                            ExportFormat::Xlsx,
                            ExportFormat::Csv,
                        ])
                ]),
            ]);
    }
}
