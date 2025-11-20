<?php

namespace App\Filament\Resources\Joins\Schemas;

use App\Enums\GiftEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class JoinForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Textarea::make('interests')
                    ->required()
                    ->columnSpanFull(),
                Select::make('gift')
                    ->options(GiftEnum::class)
                    ->required(),
                TextInput::make('gift_card')
                    ->default(null),
                Toggle::make('has_used_gift_card')
                    ->required(),
                Toggle::make('wants_newsletter')
                    ->required(),
            ]);
    }
}
