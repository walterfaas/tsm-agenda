<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSlot extends Model
{
    protected $fillable = [
        'day_id',
        'starts_at',
        'ends_at',
        'sort_order',
    ];

    public function day(): BelongsTo
    {
        return $this->belongsTo(Day::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order')->orderBy('title');
    }

    public function startsAtForInput(): string
    {
        return substr((string) $this->starts_at, 0, 5);
    }

    public function endsAtForInput(): string
    {
        return substr((string) $this->ends_at, 0, 5);
    }
}