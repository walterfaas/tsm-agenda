<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Day;
use App\Models\EventSetting;
use Illuminate\Http\JsonResponse;

class ScheduleController extends Controller
{
    public function show(Day $day): JsonResponse
    {
        $settings = EventSetting::current();

        $day->load(['timeSlots.lessons.lessonGroup', 'timeSlots.lessons.instructor', 'timeSlots.lessons.location']);

        return response()->json([
            'day' => [
                'id' => $day->id,
                'date' => $day->date->toDateString(),
                'label' => $day->label,
            ],
            'timezone' => $settings->timezone,
            'server_time' => now($settings->timezone)->toIso8601String(),
            'time_slots' => $day->timeSlots->map(fn ($slot) => [
                'id' => $slot->id,
                'starts_at' => substr($slot->starts_at, 0, 5),
                'ends_at' => substr($slot->ends_at, 0, 5),
                'lessons' => $slot->lessons->map(fn ($lesson) => [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'instructor' => $lesson->instructor?->name,
                    'dance_style' => $lesson->dance_style->value,
                    'dance_style_label' => $lesson->dance_style->label(),
                    'location' => $lesson->location?->name,
                    'notes' => $lesson->notes,
                    'lesson_group' => $lesson->lessonGroup ? [
                        'id' => $lesson->lessonGroup->id,
                        'name' => $lesson->lessonGroup->name,
                        'code' => $lesson->lessonGroup->code,
                    ] : null,
                ]),
            ]),
        ]);
    }
}