<?php

namespace App\Filament\Resources\Sells;

use App\Filament\Resources\Sells\Pages\CreateSell;
use App\Filament\Resources\Sells\Pages\EditSell;
use App\Filament\Resources\Sells\Pages\ListSells;
use App\Filament\Resources\Sells\Schemas\SellForm;
use App\Filament\Resources\Sells\Tables\SellsTable;
use App\Models\Sell;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SellResource extends Resource
{
    protected static ?string $model = Sell::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $recordTitleAttribute = 'product_name';

    public static function form(Schema $schema): Schema
    {
        return SellForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SellsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSells::route('/'),
            'create' => CreateSell::route('/create'),
            'edit' => EditSell::route('/{record}/edit'),
        ];
    }
}
