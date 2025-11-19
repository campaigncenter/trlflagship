<?php

namespace App\Filament\Resources\Sells\Pages;

use App\Filament\Resources\Sells\SellResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSells extends ListRecords
{
    protected static string $resource = SellResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
