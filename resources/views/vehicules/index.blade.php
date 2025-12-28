@extends('layout')
@section('content')
<h2><i class="bi bi-car-front me-2"></i>Liste des véhicules</h2>
<a href="{{ route('vehicules.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle me-2"></i>Ajouter</a>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Immatriculation</th>
            <th>Marque</th>
            <th>Modèle</th>
            <th>Couleur</th>
            <th>Année</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vehicules as $v)
            <tr>
                <td>{{ $v->immatriculation }}</td>
                <td>{{ $v->marque }}</td>
                <td>{{ $v->modele }}</td>
                <td>{{ $v->couleur }}</td>
                <td>{{ $v->annee }}</td>
                <td>
                    <a href="{{ route('vehicules.edit', $v) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('vehicules.destroy', $v) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce véhicule ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection