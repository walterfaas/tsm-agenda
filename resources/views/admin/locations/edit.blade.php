@extends('layouts.admin')

@section('title', 'Locatie bewerken')

@section('content')
    <h1 class="h3 mb-4">Locatie bewerken</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.locations.update', $location) }}">
                @csrf
                @method('PUT')
                @include('admin.locations._form', ['location' => $location, 'nextSortOrder' => $nextSortOrder])
                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('admin.locations.index') }}" class="btn btn-link">Annuleren</a>
            </form>
        </div>
    </div>
@endsection