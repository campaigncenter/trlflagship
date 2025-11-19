<?php

namespace App\Filament\Resources\Sells\Tables;

use App\Service\Photos;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SellsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('email')
                    ->label('Email or Phone')
                    ->searchable(),
                TextColumn::make('product_name')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('brand_name')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('step')
                    ->badge()
                    ->searchable(),
                ImageColumn::make('photos')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('verification_code')
                    ->searchable()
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
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('download_optimized_photos')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->label('Optimized Photos')
                        ->action(fn ($record) => (new Photos($record))->downloadOptimizedPhotos()),
                    Action::make('download_original_photos')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->label('Original Photos')
                        ->action(fn ($record) => (new Photos($record))->downloadOriginalPhotos()),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
