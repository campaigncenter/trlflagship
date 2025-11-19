<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;

enum SellStep: string implements HasColor
{
    case Step2 = 'Validate Email';
    case Step3 = 'Enter Product Details';
    case Submitted = 'Submitted';
    case Processed = 'Processed';

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Step2 => 'danger',
            self::Step3 => 'danger',
            self::Submitted => 'success',
            self::Processed => 'info',
        };
    }
}
