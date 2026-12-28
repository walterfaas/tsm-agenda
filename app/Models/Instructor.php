<?php

namespace App\Models;

use App\Services\InstructorProfileImageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Instructor extends Model
{
    protected $fillable = [
        'name',
        'profile_one_name',
        'profile_one_path',
        'profile_two_name',
        'profile_two_path',
        'sort_order',
    ];

    public static function composeDisplayName(?string $profileOneName, ?string $profileTwoName): string
    {
        $names = array_values(array_filter(
            [trim((string) $profileOneName), trim((string) $profileTwoName)],
            static fn (string $name): bool => $name !== '',
        ));

        return implode(' & ', $names);
    }

    public function profileOneImageUrl(): ?string
    {
        return $this->profileImageUrl($this->profile_one_path);
    }

    public function profileTwoImageUrl(): ?string
    {
        return $this->profileImageUrl($this->profile_two_path);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (Instructor $instructor): void {
            app(InstructorProfileImageService::class)->deleteAll($instructor);
        });
    }

    protected function profileImageUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        return Storage::disk('public')->url($path);
    }
}
