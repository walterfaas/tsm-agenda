<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        return view('admin.locations.index', [
            'locations' => Location::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.locations.create', [
            'nextSortOrder' => (int) Location::query()->max('sort_order') + 1,
        ]);
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        Location::query()->create([
            ...$request->validated(),
            'sort_order' => $request->integer('sort_order', (int) Location::query()->max('sort_order') + 1),
        ]);

        return redirect()->route('admin.locations.index')->with('status', 'Locatie toegevoegd.');
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.edit', [
            'location' => $location,
            'nextSortOrder' => $location->sort_order,
        ]);
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $location->update([
            ...$request->validated(),
            'sort_order' => $request->integer('sort_order', $location->sort_order),
        ]);

        return redirect()->route('admin.locations.index')->with('status', 'Locatie bijgewerkt.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()->route('admin.locations.index')->with('status', 'Locatie verwijderd.');
    }

    public function move(Location $location, string $direction): RedirectResponse
    {
        if (! in_array($direction, ['up', 'down'], true)) {
            abort(404);
        }

        $ids = Location::query()->ordered()->pluck('id')->all();
        $index = array_search($location->id, $ids, true);

        if ($index === false) {
            return back();
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($swapIndex < 0 || $swapIndex >= count($ids)) {
            return back();
        }

        [$ids[$index], $ids[$swapIndex]] = [$ids[$swapIndex], $ids[$index]];

        foreach ($ids as $position => $id) {
            Location::query()->whereKey($id)->update(['sort_order' => $position + 1]);
        }

        return back()->with('status', 'Volgorde bijgewerkt.');
    }
}