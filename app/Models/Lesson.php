<?php

namespace App\Models;

use App\Enums\DanceStyle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    protected $fillable = [
        'time_slot_id',
        'lesson_group_id',
        'instructor_id',
        'location_id',
        'title',
        'dance_style',
        'notes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'dance_style' => DanceStyle::class,
        ];
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function lessonGroup(): BelongsTo
    {
        return $this->belongsTo(LessonGroup::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}