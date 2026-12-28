@extends('layouts.admin')

@section('title', 'Nieuwe docent')

@section('content')
    <h1 class="h3 mb-4">Nieuwe docent</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.instructors.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.instructors._form', ['instructor' => null, 'nextSortOrder' => $nextSortOrder])
                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('admin.instructors.index') }}" class="btn btn-link">Annuleren</a>
            </form>
        </div>
    </div>
@endsection