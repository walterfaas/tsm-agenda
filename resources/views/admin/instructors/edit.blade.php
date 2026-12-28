@extends('layouts.admin')

@section('title', 'Docent bewerken')

@section('content')
    <h1 class="h3 mb-4">Docent bewerken</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.instructors.update', $instructor) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.instructors._form', ['instructor' => $instructor, 'nextSortOrder' => $nextSortOrder])
                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('admin.instructors.index') }}" class="btn btn-link">Annuleren</a>
            </form>
        </div>
    </div>
@endsection