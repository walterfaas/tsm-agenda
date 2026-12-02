<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TimeSlotRequest;
use App\Models\Day;
use App\Models\TimeSlot;
use Illuminate\Http\RedirectResponse;

class TimeSlotController extends Controller
{
    public function store(TimeSlotRequest $request, Day $day): RedirectResponse
    {
        $validated = $request->validated();

        $timeSlot = $day->timeSlots()->create([
            'starts_at' => $validated['starts_at'].':00',
            'ends_at' => $validated['ends_at'].':00',
            'sort_order' => $request->integer('sort_order', $day->timeSlots()->count() + 1),
        ]);

        return redirect()
            ->to(route('admin.days.schedule', $day).'#time-slot-'.$timeSlot->id)
            ->with('status', 'Tijdslot toegevoegd.');
    }

    public function update(TimeSlotRequest $request, TimeSlot $timeSlot): RedirectResponse
    {
        $validated = $request->validated();

        $timeSlot->update([
            'starts_at' => $validated['starts_at'].':00',
            'ends_at' => $validated['ends_at'].':00',
            'sort_order' => $request->integer('sort_order', $timeSlot->sort_order),
        ]);

        return redirect()
            ->to(route('admin.days.schedule', $timeSlot->day_id).'#time-slot-'.$timeSlot->id)
            ->with('status', 'Tijdslot bijgewerkt.');
    }

    public function destroy(TimeSlot $timeSlot): RedirectResponse
    {
        $dayId = $timeSlot->day_id;
        $timeSlot->delete();

        return redirect()
            ->route('admin.days.schedule', $dayId)
            ->with('status', 'Tijdslot verwijderd.');
    }
}