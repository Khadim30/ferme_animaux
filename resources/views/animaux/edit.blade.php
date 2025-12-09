@extends('layouts.app')

@section('content')
    <h1>Modifier un Animal</h1>

    <form action="{{ route('animaux.update', $animal) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $animal->nom) }}" required>
        </div>
        <div class="mb-3">
            <label for="espece" class="form-label">Espèce</label>
            <input type="text" name="espece" id="espece" class="form-control" value="{{ old('espece', $animal->espece) }}" required>
        </div>
        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de naissance</label>
            <input type="date" name="date_naissance" id="date_naissance" class="form-control" value="{{ old('date_naissance', $animal->date_naissance) }}" required>
        </div>
        <div class="mb-3">
            <label for="etat_sante" class="form-label">État de santé</label>
            <textarea name="etat_sante" id="etat_sante" class="form-control">{{ old('etat_sante', $animal->etat_sante) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection
