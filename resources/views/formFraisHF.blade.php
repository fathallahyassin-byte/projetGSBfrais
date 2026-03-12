@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ route('validFraisHF') }}">
        @csrf
        <h1>@if($fraisHF->id_frais)
                Modification
            @else
                Ajout
            @endif Frais Hors Forfait</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <div class="col-md-6">
                    <input type="hidden" name="id" class="form-control" maxlength="7" value="{{$id}}"
                           required>
                </div>
                <div class="col-md-6">
                    <input type="hidden" name="idHF" class="form-control" maxlength="7" value="{{$id_frais}}"
                           required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Date</label>
                <div class="col-md-6">
                    <input type="text" name="date" class="form-control" maxlength="10" value="{{ $fraisHF->date_fraishorsforfait }}"
                           placeholder="AAAA-MM-JJ" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Libellé</label>
                <div class="col-md-6">
                    <input type="text" name="titre" class="form-control" maxlength="50" value="{{$fraisHF->lib_fraishorsforfait}}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant</label>
                <div class="col-md-6">
                    <input type="number" name="valide" class="form-control" min="0" step="0.01"
                           value="{{$fraisHF->montant_fraishorsforfait}}">
                </div>
            </div>
            <hr>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>

                    <button type="button" class="btn btn-secondary"
                            onclick="if(confirm('Annuler la saisie ?')) window.location='{{ url('/') }}';">
                        Annuler
                    </button>

                </div>

            </div>
        </div>

    </form>

    @if(isset($erreur))
        <div class="alert alert-danger" role="alert">{{ $erreur }}</div>
    @endif
@endsection
