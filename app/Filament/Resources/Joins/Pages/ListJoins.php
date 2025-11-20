<?php

namespace App\Filament\Resources\Joins\Pages;

use App\Filament\Exports\JoinExporter;
use App\Filament\Resources\Joins\JoinResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ExportAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListJoins extends ListRecords
{
    protected static string $resource = JoinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //CreateAction::make(),
            ExportAction::make()
                ->label('Export Newsletter')
                ->exporter(JoinExporter::class)
                ->color('primary')
                ->formats([
                    ExportFormat::Xlsx,
                    ExportFormat::Csv,
                ])
                ->modifyQueryUsing(fn (Builder $query) => $query->where('wants_newsletter', true)),
            ExportAction::make()
                ->label('Export All')
                ->exporter(JoinExporter::class)
                ->formats([
                    ExportFormat::Xlsx,
                    ExportFormat::Csv,
                ]),
        ];
    }
}
