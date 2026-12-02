@extends('layouts.admin')

@section('title', 'Locaties')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Locaties</h1>
        <a href="{{ route('admin.locations.create') }}" class="btn btn-primary">Nieuwe locatie</a>
    </div>

    <p class="text-muted small mb-3">Volgorde bepaalt de keuzelijst bij het invoeren van lessen.</p>

    @forelse ($locations as $index => $location)
        <div class="card border-0 shadow-sm mb-2">
            <div class="card-body py-3">
                <div class="d-flex align-items-stretch gap-3">
                    <div class="d-flex flex-row gap-1">
                        <form method="POST" action="{{ route('admin.locations.move', [$location, 'up']) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm" style="min-height: 2.75rem;" @disabled($index === 0)>
                                <i class="bi bi-chevron-up fs-5"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.locations.move', [$location, 'down']) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm" style="min-height: 2.75rem;" @disabled($index === $locations->count() - 1)>
                                <i class="bi bi-chevron-down fs-5"></i>
                            </button>
                        </form>
                    </div>
                    <div class="flex-grow-1 d-flex align-items-center gap-2">
                        <span class="badge text-bg-primary rounded-pill">{{ $index + 1 }}</span>
                        <span class="fw-semibold">{{ $location->name }}</span>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3 pt-2 border-top">
                    <a href="{{ route('admin.locations.edit', $location) }}" class="btn btn-outline-secondary flex-grow-1">Bewerken</a>
                    <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" class="flex-grow-1" onsubmit="return confirm('Locatie verwijderen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-light border">Nog geen locaties.</div>
    @endforelse
@endsection