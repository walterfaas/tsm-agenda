@extends('layouts.admin')

@section('title', 'Nieuwe lesgroep')

@section('content')
    <h1 class="h3 mb-4">Nieuwe lesgroep</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.lesson-groups.store') }}">
                @csrf
                @include('admin.lesson-groups._form', ['lessonGroup' => null, 'nextSortOrder' => $nextSortOrder])
                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('admin.lesson-groups.index') }}" class="btn btn-link">Annuleren</a>
            </form>
        </div>
    </div>
@endsection