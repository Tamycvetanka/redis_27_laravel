<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

trait ImageUploadTrait
{
    public function uploadImage(
        UploadedFile $file,
        string $directory = 'images/avatars',
        int $quality = 80
    ): ?string {
        $manager = new ImageManager(new Driver());

        $image = $manager->read($file);

        $image->scaleDown(800, 800);

        $encoded = $image->toWebp($quality);

        $name = Str::uuid() . '.webp';

        $path = $directory . '/' . $name;

        $saved = Storage::disk('public')
            ->put($path, (string) $encoded);

        return $saved ? $path : null;
    }
}
