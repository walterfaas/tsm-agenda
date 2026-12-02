<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LessonRequest;
use App\Models\Lesson;
use App\Models\TimeSlot;
use Illuminate\Http\RedirectResponse;

class LessonController extends Controller
{
    public function store(LessonRequest $request, TimeSlot $timeSlot): RedirectResponse
    {
        $timeSlot->lessons()->create([
            ...$request->validated(),
            'lesson_group_id' => $request->input('lesson_group_id') ?: null,
            'location_id' => $request->input('location_id') ?: null,
            'sort_order' => $request->integer('sort_order', $timeSlot->lessons()->count() + 1),
        ]);

        return redirect()
            ->to(route('admin.days.schedule', $timeSlot->day_id).'#time-slot-'.$timeSlot->id)
            ->with('status', 'Les toegevoegd.');
    }

    public function update(LessonRequest $request, Lesson $lesson): RedirectResponse
    {
        $lesson->update([
            ...$request->validated(),
            'lesson_group_id' => $request->input('lesson_group_id') ?: null,
            'location_id' => $request->input('location_id') ?: null,
            'sort_order' => $request->integer('sort_order', $lesson->sort_order),
        ]);

        return redirect()
            ->to(route('admin.days.schedule', $lesson->timeSlot->day_id).'#time-slot-'.$lesson->time_slot_id)
            ->with('status', 'Les bijgewerkt.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        $dayId = $lesson->timeSlot->day_id;
        $timeSlotId = $lesson->time_slot_id;
        $lesson->delete();

        return redirect()
            ->to(route('admin.days.schedule', $dayId).'#time-slot-'.$timeSlotId)
            ->with('status', 'Les verwijderd.');
    }
}