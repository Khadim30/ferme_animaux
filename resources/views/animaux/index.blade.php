@extends('layouts.app')

@section('content')
    <h1>Liste des Animaux</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(auth()->user()->isAdmin())
        <a href="{{ route('animaux.create') }}" class="btn btn-success mb-3">Ajouter un animal</a>
    @endif

    <ul class="list-group mt-4">
        @foreach($animaux as $animal)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $animal->nom }} - {{ $animal->espece }}
                @if(auth()->user()->isAdmin())
                    <div>
                        <a href="{{ route('animaux.edit', $animal) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form method="POST" action="{{ route('animaux.destroy', $animal) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                @endif
            </li>
        @endforeach
    </ul>
@endsection
