@extends('layout')
@section('content')
<h2><i class="bi-person-gear me-2"></i>Liste des techniciens</h2>
<a href="{{ route('techniciens.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle me-2"></i>Ajouter</a>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nom</th><th>Prénom</th><th>Spécialité</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($techniciens as $t)
            <tr>
                <td>{{ $t->nom }}</td>
                <td>{{ $t->prenom }}</td>
                <td>{{ $t->specialite }}</td>
                <td>
                    <a href="{{ route('techniciens.edit', $t) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('techniciens.destroy', $t) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce technicien ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection