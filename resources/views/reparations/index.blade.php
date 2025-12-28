@extends('layout')
@section('content')
<h2><i class="bi bi-tools me-2"></i>Liste des réparations</h2>
<a href="{{ route('reparations.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle me-2"></i>Ajouter</a>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Date</th>
            <th>Objet</th>
            <th>Véhicule</th>
            <th>Durée </th>
            <th>Techniciens</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reparations as $r)
            <tr>
                <td>{{ $r->date }}</td>
                <td>{{ $r->objet_reparation }}</td>
                <td>{{ $r->vehicule->immatriculation }}</td>
                <td>{{ $r->duree_main_oeuvre }}</td>
                <td>
                    @foreach($r->techniciens as $tech)
                        <span class="badge bg-info">{{ $tech->prenom }}</span>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('reparations.edit', $r) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('reparations.destroy', $r) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette réparation ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection