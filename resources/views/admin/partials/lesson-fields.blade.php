@props(['lesson' => null, 'lessonGroups', 'danceStyles', 'instructors', 'locations', 'nextLessonSortOrder' => null])

<div class="row g-2">
    <div class="col-md-6">
        <label class="form-label">Titel</label>
        <input type="text" name="title" class="form-control form-control-sm" value="{{ old('title', $lesson?->title) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Docent</label>
        <select name="instructor_id" class="form-select form-select-sm @error('instructor_id') is-invalid @enderror" required>
            <option value="" disabled @selected(! old('instructor_id', $lesson?->instructor_id))>— Kies docent —</option>
            @foreach ($instructors as $instructor)
                <option value="{{ $instructor->id }}" @selected((string) old('instructor_id', $lesson?->instructor_id) === (string) $instructor->id)>
                    {{ $instructor->name }}
                </option>
            @endforeach
        </select>
        @error('instructor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($instructors->isEmpty())
            <div class="form-text text-danger">Voeg eerst <a href="{{ route('admin.instructors.create') }}">docenten</a> toe.</div>
        @endif
    </div>
    <div class="col-md-4">
        <label class="form-label">Dansstijl</label>
        <select name="dance_style" class="form-select form-select-sm" required>
            @foreach ($danceStyles as $value => $label)
                <option value="{{ $value }}" @selected(old('dance_style', $lesson?->dance_style?->value) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Lesgroep</label>
        <select name="lesson_group_id" class="form-select form-select-sm">
            <option value="">— Iedereen —</option>
            @foreach ($lessonGroups as $group)
                <option value="{{ $group->id }}" @selected((string) old('lesson_group_id', $lesson?->lesson_group_id) === (string) $group->id)>
                    {{ $group->name }} ({{ $group->code }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Locatie</label>
        <select name="location_id" class="form-select form-select-sm">
            <option value="">— Geen —</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected((string) old('location_id', $lesson?->location_id) === (string) $location->id)>
                    {{ $location->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Notities</label>
        <textarea name="notes" class="form-control form-control-sm" rows="2">{{ old('notes', $lesson?->notes) }}</textarea>
    </div>
    <div class="col-md-3">
        <label class="form-label">Volgorde</label>
        <input type="number" name="sort_order" class="form-control form-control-sm" value="{{ old('sort_order', $lesson?->sort_order ?? $nextLessonSortOrder ?? 0) }}" min="0">
    </div>
</div>