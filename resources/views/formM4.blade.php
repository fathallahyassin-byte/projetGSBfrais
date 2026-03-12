{{-- resources/views/visiteurs/form.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">

        {{-- Recherche d'un visiteur par nom, secteur ou labo --}}
        <h2>Recherche d'un visiteur</h2>
        <form method="GET" action="{{ route('visiteurs.index') }}" class="mb-4">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="nom" class="form-label">Nom du visiteur</label>
                    <input type="text" name="nom" id="nom" class="form-control"
                           value="{{ request('nom') }}">
                </div>

                <div class="col-md-4">
                    <label for="secteur" class="form-label">Secteur</label>
                    <select name="secteur" id="secteur" class="form-select">
                        <option value="">-- Tous les secteurs --</option>
                        @foreach($secteurs as $secteur)
                            <option value="{{ $secteur->id }}"
                                @selected(request('secteur') == $secteur->id)>
                                {{ $secteur->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="labo" class="form-label">Laboratoire</label>
                    <select name="labo" id="labo" class="form-select">
                        <option value="">-- Tous les labos --</option>
                        @foreach($labos as $labo)
                            <option value="{{ $labo->id }}"
                                @selected(request('labo') == $labo->id)>
                                {{ $labo->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary mt-2">
                        Rechercher
                    </button>
                </div>
            </div>
        </form>

        {{-- Affectation / modification / suppression région + secteur pour un visiteur --}}
        <h2>Affectation d'un visiteur</h2>
        <form method="POST"
              action="{{ isset($visiteur) ? route('visiteurs.update', $visiteur->id) : route('visiteurs.store') }}">
            @csrf
            @if(isset($visiteur))
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="vis_nom" class="form-label">Nom</label>
                    <input type="text" name="vis_nom" id="vis_nom" class="form-control"
                           value="{{ old('vis_nom', $visiteur->vis_nom ?? '') }}" required>
                </div>

                <div class="col-md-6">
                    <label for="vis_prenom" class="form-label">Prénom</label>
                    <input type="text" name="vis_prenom" id="vis_prenom" class="form-control"
                           value="{{ old('vis_prenom', $visiteur->vis_prenom ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label for="region_id" class="form-label">Région</label>
                    <select name="region_id" id="region_id" class="form-select" required>
                        <option value="">-- Choisir une région --</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}"
                                @selected(old('region_id', $visiteur->region_id ?? null) == $region->id)>
                                {{ $region->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="secteur_id" class="form-label">Secteur</label>
                    <select name="secteur_id" id="secteur_id" class="form-select" required>
                        <option value="">-- Choisir un secteur --</option>
                        @foreach($secteurs as $secteur)
                            <option value="{{ $secteur->id }}"
                                @selected(old('secteur_id', $visiteur->secteur_id ?? null) == $secteur->id)>
                                {{ $secteur->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="labo_id" class="form-label">Laboratoire</label>
                    <select name="labo_id" id="labo_id" class="form-select" required>
                        <option value="">-- Choisir un labo --</option>
                        @foreach($labos as $labo)
                            <option value="{{ $labo->id }}"
                                @selected(old('labo_id', $visiteur->labo_id ?? null) == $labo->id)>
                                {{ $labo->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-success">
                        {{ isset($visiteur) ? 'Mettre à jour' : 'Affecter le visiteur' }}
                    </button>

                    @if(isset($visiteur))
                        <button type="submit" form="delete-form" class="btn btn-danger ms-2">
                            Supprimer l’affectation
                        </button>
                    @endif
                </div>
            </div>
        </form>

        @if(isset($visiteur))
            {{-- Formulaire de suppression --}}
            <form id="delete-form" method="POST"
                  action="{{ route('visiteurs.destroy', $visiteur->id) }}">
                @csrf
                @method('DELETE')
            </form>
        @endif

    </div>
@endsection
