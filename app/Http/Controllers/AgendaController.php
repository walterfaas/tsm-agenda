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

        $days = Day::query()
            ->with(['timeSlots.lessons.lessonGroup', 'timeSlots.lessons.instructor', 'timeSlots.lessons.location'])
            ->orderBy('sort_order')
            ->orderBy('date')
            ->get();
        $lessonGroups = LessonGroup::query()->ordered()->get();

        $serverNow = now($settings->timezone);

        $selectedDay = null;
        $selectedDayIndex = 0;
        if ($days->isNotEmpty()) {
            $dayId = $request->integer('day');
            $selectedDay = $dayId
                ? $days->firstWhere('id', $dayId) ?? $days->first()
                : ($days->firstWhere('date', today($settings->timezone)->toDateString()) ?? $days->first());

            $foundIndex = $days->search(fn (Day $day) => $day->id === $selectedDay->id);
            $selectedDayIndex = $foundIndex === false ? 0 : $foundIndex;
        }

        $daysMeta = $days->map(fn (Day $day) => [
            'id' => $day->id,
            'label' => $day->label,
            'header' => $day->label.' · '.$day->date->format('d-m-Y'),
            'isToday' => $day->date->isSameDay($serverNow),
        ])->values();

        return view('agenda.index', [
            'settings' => $settings,
            'days' => $days,
            'daysMeta' => $daysMeta,
            'selectedDay' => $selectedDay,
            'selectedDayIndex' => $selectedDayIndex,
            'lessonGroups' => $lessonGroups,
            'serverNow' => $serverNow,
        ]);
    }
}