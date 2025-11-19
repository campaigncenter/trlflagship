<?php

namespace App\Service;

use App\Models\Sell;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Exceptions\CouldNotLoadImage;
use Spatie\Image\Image;

class Photos
{
    public function __construct(private Sell $sell) {}

    private function getOriginalPhotos(): array
    {
        return $this->sell->photos;
    }

    /**
     * @throws CouldNotLoadImage
     */
    private function getOptimizedPhotos(): array
    {
        $optimizedPhotos = [];

        $storage = Storage::disk('local');

        foreach ($this->sell->photos as $fileName) {
            $parts = explode('.', $fileName);
            array_pop($parts);
            $optimizedFileName = implode('.', $parts).'_optimized.webp';
            $optimizedPhotos[] = $optimizedFileName;

            if (! $storage->exists($optimizedFileName)) {
                $image = Image::load($storage->path($fileName));

                if ($image->getWidth() > 1440) {
                    $image->width(1440);
                }

                $image
                    ->quality(85)
                    ->optimize()
                    ->save($storage->path($optimizedFileName));
            }
        }

        return $optimizedPhotos;
    }

    public function downloadOriginalPhotos(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return response()->downloadZip(
            $this->getOriginalPhotos(),
            'Original photos '.$this->sell->id
        );
    }

    public function downloadOptimizedPhotos(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return response()->downloadZip(
            $this->getOptimizedPhotos(),
            'Optimized photos '.$this->sell->id
        );
    }
}
