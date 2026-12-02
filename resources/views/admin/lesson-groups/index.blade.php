@extends('layouts.admin')

@section('title', 'Lesgroepen')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Lesgroepen</h1>
        <a href="{{ route('admin.lesson-groups.create') }}" class="btn btn-primary">Nieuwe groep</a>
    </div>

    @forelse ($lessonGroups as $index => $group)
        <div class="card border-0 shadow-sm mb-2">
            <div class="card-body py-3">
                <div class="d-flex align-items-stretch gap-3">
                    <div class="d-flex flex-row justify-content-center gap-1" style="min-width: 3rem;">
                        <form method="POST" action="{{ route('admin.lesson-groups.move', [$group, 'up']) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm"
                                    style="min-height: 2.75rem;" @disabled($index === 0)
                                    aria-label="{{ $group->name }} omhoog">
                                <i class="bi bi-chevron-up fs-5"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.lesson-groups.move', [$group, 'down']) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm"
                                    style="min-height: 2.75rem;" @disabled($index === $lessonGroups->count() - 1)
                                    aria-label="{{ $group->name }} omlaag">
                                <i class="bi bi-chevron-down fs-5"></i>
                            </button>
                        </form>
                    </div>

                    <div class="flex-grow-1 min-w-0 d-flex flex-column justify-content-center">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge text-bg-primary rounded-pill">{{ $index + 1 }}</span>
                            <span class="fw-semibold text-truncate">{{ $group->name }}</span>
                        </div>
                        <code class="small">{{ $group->code }}</code>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3 pt-2 border-top">
                    <a href="{{ route('admin.lesson-groups.edit', $group) }}" class="btn btn-outline-secondary flex-grow-1">Bewerken</a>
                    <form method="POST" action="{{ route('admin.lesson-groups.destroy', $group) }}" class="flex-grow-1"
                          onsubmit="return confirm('Lesgroep verwijderen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-light border">Nog geen lesgroepen.</div>
    @endforelse
@endsection