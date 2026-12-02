@extends('layouts.admin')

@section('title', 'Lesgroep bewerken')

@section('content')
    <h1 class="h3 mb-4">Lesgroep bewerken</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.lesson-groups.update', $lessonGroup) }}">
                @csrf
                @method('PUT')
                @include('admin.lesson-groups._form', ['lessonGroup' => $lessonGroup, 'nextSortOrder' => $nextSortOrder])
                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('admin.lesson-groups.index') }}" class="btn btn-link">Annuleren</a>
            </form>
        </div>
    </div>
@endsection