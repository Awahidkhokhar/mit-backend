<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

class StudentPhotoService
{
    /**
     * Upload student photo and return stored path
     */
    public function upload($uploaded): string
    {
        $datePath = now()->format('Y/m/d');
        $basePath = "students/photos/{$datePath}";
        $thumbsPath = "{$basePath}/thumbs";

        Storage::disk('public')->makeDirectory($thumbsPath);

        $filename = uniqid().'.'.$uploaded->getClientOriginalExtension();

        $manager = ImageManager::gd();

        $thumbImage = $manager->read($uploaded->getRealPath());
        $thumbImage->resize(120, 180, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        Storage::disk('public')->put(
            "{$thumbsPath}/{$filename}",
            $thumbImage->encode()
        );

        // ✅ return only the path
        return "{$thumbsPath}/{$filename}";
    }
}
