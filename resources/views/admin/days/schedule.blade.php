@extends('layouts.admin')

@section('title', 'Programma')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $day->label }}</h1>
            <p class="text-muted mb-0">{{ $day->date->format('d-m-Y') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('agenda.index', ['day' => $day->id]) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Voorbeeld in PWA</a>
            <a href="{{ route('admin.days.index') }}" class="btn btn-sm btn-outline-secondary">Terug naar dagen</a>
        </div>
    </div>

    @php
        $openNewTimeSlot = ($errors->has('starts_at') || $errors->has('ends_at') || $errors->has('sort_order'))
            && ! old('time_slot_id');
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <button type="button"
                class="card-header bg-white border-0 w-100 d-flex align-items-center justify-content-between text-start py-3"
                data-bs-toggle="collapse" data-bs-target="#new-time-slot-collapse"
                aria-expanded="{{ $openNewTimeSlot ? 'true' : 'false' }}" aria-controls="new-time-slot-collapse">
            <span class="h6 mb-0"><i class="bi bi-plus-circle me-1"></i> Nieuw tijdslot</span>
            <i class="bi bi-chevron-down opacity-75"></i>
        </button>
        <div class="collapse @if($openNewTimeSlot) show @endif" id="new-time-slot-collapse">
            <div class="card-body border-top pt-3">
                <form method="POST" action="{{ route('admin.days.time-slots.store', $day) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-6 col-md-3">
                        <label class="form-label">Start</label>
                        <input type="time" name="starts_at" class="form-control @error('starts_at') is-invalid @enderror" required value="{{ old('starts_at') }}">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label">Einde</label>
                        <input type="time" name="ends_at" class="form-control @error('ends_at') is-invalid @enderror" required value="{{ old('ends_at') }}">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label">Volgorde</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $day->timeSlots->count() + 1) }}">
                    </div>
                    <div class="col-12 col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Tijdslot toevoegen</button>
                    </div>
                </form>
                @if ($openNewTimeSlot)
                    <div class="alert alert-danger mt-3 mb-0 py-2">{{ $errors->first() }}</div>
                @endif
            </div>
        </div>
    </div>

    @forelse ($day->timeSlots as $slot)
        @php
            $openNewLesson = (string) old('time_slot_id') === (string) $slot->id;
        @endphp
        <div class="card border-0 shadow-sm mb-3" id="time-slot-{{ $slot->id }}">
            <div class="card-header bg-white">
                <div class="row g-2 align-items-center">
                    <div class="col-lg-8">
                        <form method="POST" action="{{ route('admin.time-slots.update', $slot) }}" class="row g-2 align-items-center">
                            @csrf
                            @method('PUT')
                            <div class="col-6 col-md-3">
                                <label class="form-label small mb-0">Start</label>
                                <input type="time" name="starts_at" class="form-control form-control-sm" value="{{ $slot->startsAtForInput() }}" required>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small mb-0">Einde</label>
                                <input type="time" name="ends_at" class="form-control form-control-sm" value="{{ $slot->endsAtForInput() }}" required>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small mb-0">Volgorde</label>
                                <input type="number" name="sort_order" class="form-control form-control-sm" value="{{ $slot->sort_order }}" min="0">
                            </div>
                            <div class="col-6 col-md-auto">
                                <label class="form-label small mb-0">&nbsp;</label>
                                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Slot opslaan</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-2 mt-lg-0">
                        <form method="POST" action="{{ route('admin.time-slots.destroy', $slot) }}" class="d-inline" onsubmit="return confirm('Tijdslot en alle lessen verwijderen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Tijdslot verwijderen</button>
                        </form>
                    </div>
                </div>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($slot->lessons as $lesson)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <strong>{{ $lesson->title }}</strong>
                                <span class="text-muted small d-block">
                                    {{ $lesson->instructor?->name ?? '—' }} · {{ $lesson->dance_style->label() }}
                                    · {{ $lesson->lessonGroup?->code ?? 'iedereen' }}
                                    @if ($lesson->location)
                                        · {{ $lesson->location->name }}
                                    @endif
                                </span>
                            </div>
                            <button class="btn btn-sm btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#lesson-edit-{{ $lesson->id }}">Bewerken</button>
                        </div>
                        <div class="collapse mt-2" id="lesson-edit-{{ $lesson->id }}">
                            <form method="POST" action="{{ route('admin.lessons.update', $lesson) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="time_slot_id" value="{{ $slot->id }}">
                                @include('admin.partials.lesson-fields', ['lesson' => $lesson, 'lessonGroups' => $lessonGroups, 'danceStyles' => $danceStyles, 'instructors' => $instructors, 'locations' => $locations])
                                <div class="mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary">Les opslaan</button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('admin.lessons.destroy', $lesson) }}" class="mt-1" onsubmit="return confirm('Les verwijderen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Les verwijderen</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Nog geen lessen in dit blok.</li>
                @endforelse
            </ul>
            <div class="card-footer bg-light border-0 p-2">
                <button type="button"
                        class="btn btn-sm btn-outline-primary w-100 d-flex align-items-center justify-content-between"
                        data-bs-toggle="collapse" data-bs-target="#new-lesson-{{ $slot->id }}"
                        aria-expanded="{{ $openNewLesson ? 'true' : 'false' }}" aria-controls="new-lesson-{{ $slot->id }}">
                    <span><i class="bi bi-plus-lg me-1"></i> Les toevoegen</span>
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="collapse @if($openNewLesson) show @endif mt-2" id="new-lesson-{{ $slot->id }}">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3">
                            <form method="POST" action="{{ route('admin.time-slots.lessons.store', $slot) }}">
                                @csrf
                                <input type="hidden" name="time_slot_id" value="{{ $slot->id }}">
                                @include('admin.partials.lesson-fields', [
                                    'lesson' => null,
                                    'lessonGroups' => $lessonGroups,
                                    'danceStyles' => $danceStyles,
                                    'instructors' => $instructors,
                                    'locations' => $locations,
                                    'nextLessonSortOrder' => $slot->lessons->count() + 1,
                                ])
                                <button type="submit" class="btn btn-primary w-100 mt-2">Les opslaan</button>
                            </form>
                            @if ($openNewLesson && $errors->any())
                                <p class="alert alert-danger mt-2 mb-0 py-2 small">{{ $errors->first() }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Tik op <strong>Nieuw tijdslot</strong> om te beginnen.</p>
    @endforelse

    <script>
        (function () {
            function scrollToTimeSlot(id) {
                const el = document.getElementById('time-slot-' + id);
                if (!el) return;
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            const hash = window.location.hash;
            if (hash.startsWith('#time-slot-')) {
                const id = hash.replace('#time-slot-', '');
                requestAnimationFrame(() => scrollToTimeSlot(id));
            } else if (@json(old('time_slot_id'))) {
                requestAnimationFrame(() => scrollToTimeSlot(@json(old('time_slot_id'))));
            }
        })();
    </script>
@endsection