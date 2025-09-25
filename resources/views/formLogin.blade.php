@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ url('/authentifier') }}">
        @csrf

        <h1>Authentification</h1>

        <div class="col-md-12 card card-body bg-light">


    <div class="form-group row">
        <label class="col-md-3 col-form-label">Identifiant :</label>
        <div class="col-md-6">
            <input type="text" name="login" class="form-control" value="" required>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-md-3 col-form-label">Mot de passe :</label>
        <div class="col-md-6">
            <input type="password" name="mdp" class="form-control" value="" required>
        </div>
    </div></div>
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
        @if(isset($erreur))
            <div class="alert alert-danger" role="alert">{{ $erreur }}</div>
        @endif
    </form>

@endsection
