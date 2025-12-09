{{-- @extends('layouts.app') --}}
@extends('layouts.bootstrap')

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ferme de Samba</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-green-50 text-gray-800 img-fluid">

    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <!-- Logo à gauche -->
      <a class="navbar-brand ms-3" href="#">
        Laravel 
      </a>
      <!-- Bouton hamburger pour mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
  
      <!-- Menu à droite -->
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav text-center">
          <li class="nav-item my-1 w-50">
            <a class="nav-link active bg-info px-4 py-2 fw-bold me-2 rounded-3 text-white border-bottom border-2 border-danger" href="#">Accueil</a>
          </li>
          <li class="nav-item my-1 w-50">
            <a class="nav-link bg-info px-4 py-2 fw-bold me-2 rounded-3 text-white" href="#">Contact</a>
          </li>
          <li class="nav-item my-1 w-50">
            <a href="{{ route('login') }}" class="nav-link text-white text-decoration-none bg-info px-4 py-2 fw-bold me-2 rounded-3">Connexion</a>
          </li>
          <li class="nav-item my-1 w-50">
            <a href="{{ route('register') }}" class="nav-link text-white text-decoration-none bg-info px-4 py-2 fw-bold me-2 rounded-3">Inscription</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

    <!-- Bannière -->
    <section class="text-center cursor-pointer  mt-3 bg-cover bg-center">
       <div class="text-center">
        <h1>Bienvenue sur la Ferme de Samba</h1>
        <p>Gérez vos animaux facilement grâce à notre application moderne.</p>
        <p><a href="" class="btn btn-primary">Voir la liste des animaux</a></p>
        </div>
    </section>

</body>
</html>

