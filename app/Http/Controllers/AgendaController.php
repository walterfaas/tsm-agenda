<?php

namespace App\Http\Controllers;

use App\Models\Day;
use App\Models\EventSetting;
use App\Models\LessonGroup;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $settings = EventSetting::current();

        $days = Day::query()->orderBy('sort_order')->orderBy('date')->get();
        $lessonGroups = LessonGroup::query()->ordered()->get();

        $selectedDay = null;
        if ($days->isNotEmpty()) {
            $dayId = $request->integer('day');
            $selectedDay = $dayId
                ? $days->firstWhere('id', $dayId) ?? $days->first()
                : ($days->firstWhere('date', today($settings->timezone)->toDateString()) ?? $days->first());

            $selectedDay->load(['timeSlots.lessons.lessonGroup', 'timeSlots.lessons.instructor', 'timeSlots.lessons.location']);
        }

        return view('agenda.index', [
            'settings' => $settings,
            'days' => $days,
            'selectedDay' => $selectedDay,
            'lessonGroups' => $lessonGroups,
            'serverNow' => now($settings->timezone),
        ]);
    }
}