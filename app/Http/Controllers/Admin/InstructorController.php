<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InstructorRequest;
use App\Models\Instructor;
use App\Services\InstructorProfileImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function __construct(
        private InstructorProfileImageService $profileImages,
    ) {}

    public function index(): View
    {
        return view('admin.instructors.index', [
            'instructors' => Instructor::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.instructors.create', [
            'nextSortOrder' => (int) Instructor::query()->max('sort_order') + 1,
        ]);
    }

    public function store(InstructorRequest $request): RedirectResponse
    {
        $instructor = Instructor::query()->create([
            ...$request->instructorAttributes(),
            'sort_order' => $request->integer('sort_order', (int) Instructor::query()->max('sort_order') + 1),
        ]);

        $this->syncProfileImages($request, $instructor);

        return redirect()->route('admin.instructors.index')->with('status', 'Docent toegevoegd.');
    }

    public function edit(Instructor $instructor): View
    {
        return view('admin.instructors.edit', [
            'instructor' => $instructor,
            'nextSortOrder' => $instructor->sort_order,
        ]);
    }

    public function update(InstructorRequest $request, Instructor $instructor): RedirectResponse
    {
        $instructor->update([
            ...$request->instructorAttributes(),
            'sort_order' => $request->integer('sort_order', $instructor->sort_order),
        ]);

        $this->syncProfileImages($request, $instructor);

        return redirect()->route('admin.instructors.index')->with('status', 'Docent bijgewerkt.');
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        if ($instructor->lessons()->exists()) {
            return back()->with('error', 'Deze docent is nog gekoppeld aan lessen.');
        }

        $instructor->delete();

        return redirect()->route('admin.instructors.index')->with('status', 'Docent verwijderd.');
    }

    public function move(Instructor $instructor, string $direction): RedirectResponse
    {
        if (! in_array($direction, ['up', 'down'], true)) {
            abort(404);
        }

        $ids = Instructor::query()->ordered()->pluck('id')->all();
        $index = array_search($instructor->id, $ids, true);

        if ($index === false) {
            return back();
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($swapIndex < 0 || $swapIndex >= count($ids)) {
            return back();
        }

        [$ids[$index], $ids[$swapIndex]] = [$ids[$swapIndex], $ids[$index]];

        foreach ($ids as $position => $id) {
            Instructor::query()->whereKey($id)->update(['sort_order' => $position + 1]);
        }

        return back()->with('status', 'Volgorde bijgewerkt.');
    }

    private function syncProfileImages(InstructorRequest $request, Instructor $instructor): void
    {
        $updates = [];

        foreach ([1 => 'profile_one', 2 => 'profile_two'] as $slot => $prefix) {
            $pathColumn = $prefix.'_path';

            if ($request->boolean('remove_'.$prefix)) {
                $this->profileImages->deleteIfStored($instructor->{$pathColumn});
                $updates[$pathColumn] = null;
            }

            if ($request->hasFile($prefix.'_image')) {
                $this->profileImages->deleteIfStored($instructor->{$pathColumn});
                $updates[$pathColumn] = $this->profileImages->storeThumbnail(
                    $request->file($prefix.'_image'),
                    $instructor,
                    $slot,
                );
            }
        }

        if ($updates !== []) {
            $instructor->update($updates);
        }
    }
}
