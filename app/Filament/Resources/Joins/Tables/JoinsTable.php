<?php

namespace App\Filament\Resources\Joins\Tables;

use App\Enums\GiftEnum;
use App\Filament\Exports\JoinExporter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\IconColumn;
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
            ->recordActions([])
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
