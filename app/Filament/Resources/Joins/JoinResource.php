<?php

namespace App\Filament\Resources\Joins;

use App\Filament\Resources\Joins\Pages\CreateJoin;
use App\Filament\Resources\Joins\Pages\EditJoin;
use App\Filament\Resources\Joins\Pages\ListJoins;
use App\Filament\Resources\Joins\Schemas\JoinForm;
use App\Filament\Resources\Joins\Tables\JoinsTable;
use App\Models\Join;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JoinResource extends Resource
{
    protected static ?string $model = Join::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Schema $schema): Schema
    {
        return JoinForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JoinsTable::configure($table);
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
            'index' => ListJoins::route('/'),
            //'create' => CreateJoin::route('/create'),
            //'edit' => EditJoin::route('/{record}/edit'),
        ];
    }
}
