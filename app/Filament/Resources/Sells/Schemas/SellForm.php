<?php

namespace App\Filament\Resources\Sells\Schemas;

use App\Models\Brand;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SellForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email or Phone')
                    ->columnSpanFull()
                    ->required(),
                TextInput::make('product_name')
                    ->required()
                    ->default(null),
                TextInput::make('brand_name')
                    ->required()
                    ->default(null)
                    ->datalist(Brand::orderBy('name')->get()->pluck('name')->toArray()),
                Hidden::make('step')
                    ->default('Submitted')
                    ->required(),
                FileUpload::make('photos')
                    ->multiple()
                    ->image()
                    ->directory('photos')
                    ->panelLayout('grid')
                    ->columnSpanFull(),
            ]);
    }
}
