@extends('layouts.app')

@section('content')
    <h1>Ajouter un Animal</h1>

    <form action="{{ route('animaux.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="espece" class="form-label">Espèce</label>
            <input type="text" name="espece" id="espece" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de naissance</label>
            <input type="date" name="date_naissance" id="date_naissance" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="etat_sante" class="form-label">État de santé</label>
            <textarea name="etat_sante" id="etat_sante" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
@endsection
