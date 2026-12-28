<?php

namespace App\Services;

use App\Models\Instructor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InstructorProfileImageService
{
    public const THUMBNAIL_SIZE = 800;

    public function storeThumbnail(UploadedFile $file, Instructor $instructor, int $slot): string
    {
        $directory = 'instructors/'.$instructor->id;
        $filename = 'profile-'.$slot.'-'.Str::random(16).'.jpg';

        Image::fromUpload($file)
            ->orient()
            ->cover(self::THUMBNAIL_SIZE, self::THUMBNAIL_SIZE)
            ->toJpeg()
            ->quality(85)
            ->storePubliclyAs($directory, $filename, 'public');

        return $directory.'/'.$filename;
    }

    public function deleteIfStored(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public function deleteAll(Instructor $instructor): void
    {
        $this->deleteIfStored($instructor->profile_one_path);
        $this->deleteIfStored($instructor->profile_two_path);
    }
}
