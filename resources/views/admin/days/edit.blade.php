@extends('layouts.admin')

@section('title', 'Dag bewerken')

@section('content')
    <h1 class="h3 mb-4">Dag bewerken</h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.days.update', $day) }}">
                @csrf
                @method('PUT')
                @include('admin.days._form', ['day' => $day])
                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('admin.days.index') }}" class="btn btn-link">Annuleren</a>
            </form>
        </div>
    </div>
@endsection