<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum GiftEnum: string implements HasLabel
{
    case Online = 'Online';
    case Store = 'Store';
    case Authentication = 'Authentication';
    case Both200 = 'Both200';


    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Online => 'therealluxury.com',
            self::Store => 'TheRealLuxury Store',
            self::Authentication => 'Authentication Service',
            self::Both200 => 'Flagship Store and therealluxury.com 200 eur',
        };
    }
}
