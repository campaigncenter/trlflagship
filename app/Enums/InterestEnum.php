<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum InterestEnum: string implements HasLabel
{
    case Women = 'Women';
    case Men = 'Men';
    case Kids = 'Kids';
    case Home = 'Home';
    case Beauty = 'Beauty';

    public function getLabel(): string|Htmlable|null
    {
        return $this->value;
    }
}
