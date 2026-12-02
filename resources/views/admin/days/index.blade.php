@extends('layouts.admin')

@section('title', 'Dagen')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Evenementdagen</h1>
        <a href="{{ route('admin.days.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i>Nieuwe dag
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Datum</th>
                        <th>Label</th>
                        <th>Volgorde</th>
                        <th>Tijdsloten</th>
                        <th class="text-end">Acties</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($days as $day)
                        <tr>
                            <td>{{ $day->date->format('d-m-Y') }}</td>
                            <td>{{ $day->label }}</td>
                            <td>{{ $day->sort_order }}</td>
                            <td>{{ $day->time_slots_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.days.schedule', $day) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-calendar-week" aria-hidden="true"></i></a>
                                <a href="{{ route('admin.days.edit', $day) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil-square" aria-hidden="true"></i></a>
                                <form method="POST" action="{{ route('admin.days.destroy', $day) }}" class="d-inline" onsubmit="return confirm('Deze dag inclusief alle lessen verwijderen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">Nog geen dagen. Maak de eerste dag aan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection