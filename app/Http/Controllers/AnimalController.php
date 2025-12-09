<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    // Assurer que l'admin est authentifié
   public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }


    // Afficher la liste des animaux
    public function index()
    {
        $animaux = Animal::all(); // On récupère tous les animaux
        return view('animaux.index', compact('animaux'));
    }

    // Afficher le formulaire pour ajouter un animal
    public function create()
    {
        return view('animaux.create');
    }

    // Enregistrer un nouveau animal dans la base de données
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'nom' => 'required|string|max:255',
            'espece' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'etat_sante' => 'nullable|string',
        ]);

        // Création d'un nouvel animal
        $animal = new Animal();
        $animal->nom = $request->nom;
        $animal->espece = $request->espece;
        $animal->date_naissance = $request->date_naissance;
        $animal->etat_sante = $request->etat_sante;
        $animal->save();

        return redirect()->route('animaux.index')->with('success', 'Animal ajouté avec succès!');
    }

    // Afficher le formulaire pour modifier un animal
    public function edit(Animal $animal)
    {
        return view('animaux.edit', compact('animal'));
    }

    // Mettre à jour un animal dans la base de données
    public function update(Request $request, Animal $animal)
    {
        // Validation des données
        $request->validate([
            'nom' => 'required|string|max:255',
            'espece' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'etat_sante' => 'nullable|string',
        ]);

        // Mise à jour des informations de l'animal
        $animal->nom = $request->nom;
        $animal->espece = $request->espece;
        $animal->date_naissance = $request->date_naissance;
        $animal->etat_sante = $request->etat_sante;
        $animal->save();

        return redirect()->route('animaux.index')->with('success', 'Animal mis à jour avec succès!');
    }

    // Supprimer un animal de la base de données
    public function destroy(Animal $animal)
    {
        $animal->delete();

        // return redirect()->route('animaux.index')->with('success', 'Animal supprimé avec succès!');
    }
    
}

