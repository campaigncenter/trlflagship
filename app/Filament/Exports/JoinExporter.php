<?php

namespace App\Filament\Exports;

use App\Enums\GiftEnum;
use App\Models\Join;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class JoinExporter extends Exporter
{
    protected static ?string $model = Join::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('email'),
            ExportColumn::make('interests')
                ->state(fn (Join $record) => implode(', ', $record->interests)),
            ExportColumn::make('gift'),
            ExportColumn::make('gift_card'),
            ExportColumn::make('has_used_gift_card')
                ->state(function (Join $record) {
                    if ($record->gift === GiftEnum::Online) {
                        return 'Unknown';
                    }

                    return $record->has_used_gift_card ? 'Yes' : 'No';
                }),
            ExportColumn::make('wants_newsletter')
                ->state(fn (Join $record) => $record->wants_newsletter ? 'Yes' : 'No'),
            ExportColumn::make('created_at'),
            ExportColumn::make('updated_at'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
