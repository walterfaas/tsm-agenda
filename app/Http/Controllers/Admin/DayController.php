<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DayRequest;
use App\Models\Day;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DayController extends Controller
{
    public function index(): View
    {
        $days = Day::query()->withCount('timeSlots')->orderBy('sort_order')->orderBy('date')->get();

        return view('admin.days.index', compact('days'));
    }

    public function create(): View
    {
        return view('admin.days.create');
    }

    public function store(DayRequest $request): RedirectResponse
    {
        $day = Day::query()->create([
            ...$request->validated(),
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        return redirect()
            ->route('admin.days.schedule', $day)
            ->with('status', 'Dag aangemaakt. Voeg nu tijdsloten toe.');
    }

    public function edit(Day $day): View
    {
        return view('admin.days.edit', compact('day'));
    }

    public function update(DayRequest $request, Day $day): RedirectResponse
    {
        $day->update([
            ...$request->validated(),
            'sort_order' => $request->integer('sort_order', $day->sort_order),
        ]);

        return redirect()
            ->route('admin.days.index')
            ->with('status', 'Dag bijgewerkt.');
    }

    public function destroy(Day $day): RedirectResponse
    {
        $day->delete();

        return redirect()
            ->route('admin.days.index')
            ->with('status', 'Dag verwijderd.');
    }

    public function schedule(Day $day): View
    {
        $day->load(['timeSlots.lessons.lessonGroup', 'timeSlots.lessons.instructor', 'timeSlots.lessons.location']);
        $lessonGroups = \App\Models\LessonGroup::query()->ordered()->get();
        $instructors = \App\Models\Instructor::query()->ordered()->get();
        $locations = \App\Models\Location::query()->ordered()->get();
        $danceStyles = \App\Enums\DanceStyle::options();

        return view('admin.days.schedule', compact('day', 'lessonGroups', 'instructors', 'locations', 'danceStyles'));
    }
}