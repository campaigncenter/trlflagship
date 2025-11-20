<?php

namespace App\Models;

use App\Enums\GiftEnum;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Join extends Model
{
    use HasUlids;

    protected $fillable = [
        'email',
        'interests',
        'gift',
        'gift_card',
        'wants_newsletter',
    ];

    protected $casts = [
        'interests' => 'array',
        'gift' => GiftEnum::class,
        'has_used_gift_card' => 'boolean',
        'wants_newsletter' => 'boolean',
    ];

    public static function booted(): void
    {
        parent::booted();

//        static::creating(function ($join) {
//            if (is_null($join->wants_newsletter)) {
//                $join->wants_newsletter = false;
//            }
//        });
    }
}
