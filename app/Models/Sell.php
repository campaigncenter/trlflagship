<?php

namespace App\Models;

use App\Enums\SellStep;
use App\Service\VerificationCode;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Sell extends Model
{
    use HasUlids;

    protected $fillable = [
        'email',
        'product_name',
        'brand_name',
        'verification_code',
        'photos',
        'step',
    ];

    protected $casts = [
        'photos' => 'array',
        'step' => SellStep::class,
    ];

    public static function booted(): void
    {
        parent::booted();

        static::creating(function ($sell) {
            $sell->verification_code = (new VerificationCode)->get();
        });

        static::deleting(function ($sell) {
            $storage = Storage::disk('public');

            if (is_array($sell->photos) && count($sell->photos) > 0) {
                foreach ($sell->photos as $fileName) {
                    $parts = explode('.', $fileName);
                    array_pop($parts);
                    $optimizedFileName = implode('.', $parts).'_optimized.webp';

                    if ($storage->exists($optimizedFileName)) {
                        $storage->delete($optimizedFileName);
                    }

                    $storage->delete($fileName);
                }
            }
        });
    }
}
