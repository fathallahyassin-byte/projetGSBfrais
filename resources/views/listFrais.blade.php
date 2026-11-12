@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des fiches de frais</h1>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Mois</th>
            <th>Titre</th>
            <th>Modification</th>
            <th>Montant saisi</th>
            <th>Nb justificatifs</th>
            <th>Montant validé</th>
            <th>Etat</th>
            <th>Modifier</th>
        </tr>
        </thead>
        <tbody>
        @forelse($fiches as $frais)
            <tr>
                <td>{{ $frais->anneemois }}</td>
                <td>{{$frais->titre}}</td>
                <td>{{$frais->datemodification}}</td>
                <td>{{ $serviceHF->getTotalHF($frais->id_frais) }}</td>
                <td>{{ $frais->nbjustificatifs }}</td>
                <td>{{ $frais->montantvalide }}</td>
                <td>{{ $frais->lib_etat }}</td>
                <td><a href="{{url('/editerFrais/'.$frais->id_frais)}}"> 🖍</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">Aucune fiche de frais pour ce visiteur</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
