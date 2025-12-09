@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des animaux</h1>
    <a href="{{ route('animals.create') }}" class="btn btn-primary mb-3">Ajouter un animal</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Espèce</th>
                <th>Date de naissance</th>
                <th>État de santé</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($animals as $animal)
            <tr>
                <td>{{ $animal->nom }}</td>
                <td>{{ $animal->espece }}</td>
                <td>{{ $animal->date_naissance }}</td>
                <td>{{ $animal->etat_sante }}</td>
                <td>
                    <a href="{{ route('animals.edit', $animal->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('animals.destroy', $animal->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
