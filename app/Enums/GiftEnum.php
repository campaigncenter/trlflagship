<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum GiftEnum: string implements HasLabel
{
    case Online = 'Online';
    case Store = 'Store';
    case Authentication = 'Authentication';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Online => 'therealluxury.com',
            self::Store => 'TheRealLuxury Store',
            self::Authentication => 'Authentication Service',
        };
    }
}
