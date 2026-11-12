@extends('layouts.master')

@section('content')
    <h1 class="mt-5 mb-4">Gestion des visiteurs</h1>

    <form method="GET" action="{{ route('visiteurs.index') }}" class="mb-3">
        <div class="row">
            <div class="col-md-3 mb-2">
                <input type="text" name="nom" class="form-control"
                       placeholder="Nom ou prénom"
                       value="{{ request('nom') }}">
            </div>
            <div class="col-md-3 mb-2">
                <input type="text" name="secteur" class="form-control"
                       placeholder="Secteur"
                       value="{{ request('secteur') }}">
            </div>
            <div class="col-md-3 mb-2">
                <input type="text" name="labo" class="form-control"
                       placeholder="Laboratoire"
                       value="{{ request('labo') }}">
            </div>
            <div class="col-md-3 mb-2">
                <input type="text" name="region" class="form-control"
                       placeholder="Région"
                       value="{{ request('region') }}">
            </div>
        </div>
        <div class="mt-2">
            <button class="btn btn-primary">Rechercher</button>
            <a href="{{ route('visiteurs.index') }}" class="btn btn-secondary">Réinitialiser</a>
            <a href="{{ route('visiteurs.create') }}" class="btn btn-success float-end">
                <i class="bi bi-plus-circle"></i> Nouveau visiteur
            </a>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mt-3">
        <thead>
        <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Labo</th>
            <th>Secteur</th>
            <th>Région</th>
            <th>Ville</th>
            <th>Date embauche</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($visiteurs as $v)
            <tr>
                <td>{{ $v->id_visiteur }}</td>
                <td>{{ $v->nom_visiteur }}</td>
                <td>{{ $v->prenom_visiteur }}</td>
                <td>{{ optional($v->labo)->nom_laboratoire }}</td>
                <td>{{ optional($v->secteur)->lib_secteur }}</td>
                <td>{{ optional($v->region)->nom_region }}</td>
                <td>{{ $v->ville_visiteur }}</td>
                <td>{{ $v->date_embauche }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('visiteurs.edit', $v->id_visiteur) }}"
                       class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('visiteurs.destroy', $v->id_visiteur) }}"
                          method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Supprimer ce visiteur ?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted">Aucun visiteur trouvé</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    {{ $visiteurs->withQueryString()->links() }}
@endsection
