<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LessonGroupRequest;
use App\Models\LessonGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LessonGroupController extends Controller
{
    public function index(): View
    {
        $lessonGroups = LessonGroup::query()->ordered()->get();

        return view('admin.lesson-groups.index', compact('lessonGroups'));
    }

    public function create(): View
    {
        return view('admin.lesson-groups.create', [
            'nextSortOrder' => (int) LessonGroup::query()->max('sort_order') + 1,
        ]);
    }

    public function store(LessonGroupRequest $request): RedirectResponse
    {
        LessonGroup::query()->create([
            ...$request->validated(),
            'sort_order' => $request->integer(
                'sort_order',
                (int) LessonGroup::query()->max('sort_order') + 1
            ),
        ]);

        return redirect()
            ->route('admin.lesson-groups.index')
            ->with('status', 'Lesgroep aangemaakt.');
    }

    public function edit(LessonGroup $lessonGroup): View
    {
        return view('admin.lesson-groups.edit', [
            'lessonGroup' => $lessonGroup,
            'nextSortOrder' => $lessonGroup->sort_order,
        ]);
    }

    public function update(LessonGroupRequest $request, LessonGroup $lessonGroup): RedirectResponse
    {
        $lessonGroup->update([
            ...$request->validated(),
            'sort_order' => $request->integer('sort_order', $lessonGroup->sort_order),
        ]);

        return redirect()
            ->route('admin.lesson-groups.index')
            ->with('status', 'Lesgroep bijgewerkt.');
    }

    public function destroy(LessonGroup $lessonGroup): RedirectResponse
    {
        $lessonGroup->delete();

        return redirect()
            ->route('admin.lesson-groups.index')
            ->with('status', 'Lesgroep verwijderd.');
    }

    public function move(LessonGroup $lessonGroup, string $direction): RedirectResponse
    {
        if (! in_array($direction, ['up', 'down'], true)) {
            abort(404);
        }

        $ids = LessonGroup::query()->ordered()->pluck('id')->all();
        $index = array_search($lessonGroup->id, $ids, true);

        if ($index === false) {
            return back();
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($swapIndex < 0 || $swapIndex >= count($ids)) {
            return back();
        }

        [$ids[$index], $ids[$swapIndex]] = [$ids[$swapIndex], $ids[$index]];

        foreach ($ids as $position => $id) {
            LessonGroup::query()->whereKey($id)->update(['sort_order' => $position + 1]);
        }

        return back()->with('status', 'Volgorde bijgewerkt.');
    }
}