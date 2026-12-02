@extends('layouts.admin')

@section('title', 'Nieuwe dag')

@section('content')
    <h1 class="h3 mb-4">Nieuwe dag</h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.days.store') }}">
                @csrf
                @include('admin.days._form', ['day' => null])
                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('admin.days.index') }}" class="btn btn-link">Annuleren</a>
            </form>
        </div>
    </div>
@endsection