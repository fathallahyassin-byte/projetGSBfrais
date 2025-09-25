@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des fiches de frais</h1>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Mois</th>
            <th>Montant saisi</th>
            <th>Nb justificatifs</th>
            <th>Montant validé</th>
            <th>Etat</th>
            <th></th>
        </tr>
        </thead>
        @foreach($fiches as $frais)
            <tr>
                <td>{{ $frais->anneemois }}</td>
                <td>{{ $frais->o }}</td>
                <td>{{ $frais->nbjustificatifs }}</td>
                <td>{{ $frais->montantvalide }}</td>
                <td>{{ $frais->id_etat }}</td>
            </tr>
        @endforeach
    </table>
@endsection
