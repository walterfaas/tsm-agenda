@extends('layouts.admin')

@section('title', 'Docenten')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Docenten</h1>
        <a href="{{ route('admin.instructors.create') }}" class="btn btn-primary">Nieuwe docent</a>
    </div>

    <p class="text-muted small mb-3">Volgorde bepaalt de keuzelijst bij het invoeren van lessen.</p>

    @forelse ($instructors as $index => $instructor)
        <div class="card border-0 shadow-sm mb-2">
            <div class="card-body py-3">
                <div class="d-flex align-items-stretch gap-3">
                    <div class="d-flex flex-row gap-1">
                        <form method="POST" action="{{ route('admin.instructors.move', [$instructor, 'up']) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm" style="min-height: 2.75rem;" @disabled($index === 0)>
                                <i class="bi bi-chevron-up fs-5"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.instructors.move', [$instructor, 'down']) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm" style="min-height: 2.75rem;" @disabled($index === $instructors->count() - 1)>
                                <i class="bi bi-chevron-down fs-5"></i>
                            </button>
                        </form>
                    </div>
                    <div class="flex-grow-1 min-w-0 d-flex align-items-center gap-2">
                        <span class="badge text-bg-primary rounded-pill">{{ $index + 1 }}</span>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @include('partials.instructor-avatars', ['instructor' => $instructor, 'size' => 40])
                            <span class="fw-semibold">{{ $instructor->name }}</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3 pt-2 border-top">
                    <a href="{{ route('admin.instructors.edit', $instructor) }}" class="btn btn-outline-secondary flex-grow-1">Bewerken</a>
                    <form method="POST" action="{{ route('admin.instructors.destroy', $instructor) }}" class="flex-grow-1" onsubmit="return confirm('Docent verwijderen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-light border">Nog geen docenten.</div>
    @endforelse
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            bootstrap.Tooltip.getOrCreateInstance(el, { trigger: 'hover focus click' });
        });
    </script>
@endpush