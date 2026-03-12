@extends('layouts.master')

@section('content')
        @csrf
        <h1>Frais Hors Forfait de la fiche : {{$frais->anneemois}}</h1>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Date</th>
                <th>Libellé</th>
                <th>Montant</th>
                <th></th>
                <th></th>
            </tr>
            </thead>
            @foreach($listeHF as $fraisHF)
                <tr>
                    <td>{{ $fraisHF->date_fraishorsforfait }}</td>
                    <td>{{$fraisHF->lib_fraishorsforfait}}</td>
                    <td>{{$fraisHF->montant_fraishorsforfait}}</td>
                    <td><a href="{{route("editFraisHF",$fraisHF->id_fraishorsforfait)}}"><i class="bi bi-pencil"></i></a></td>
                    <td><a href="{{route("removeFraisHF",$fraisHF->id_fraishorsforfait)}}" onclick="return confirm('Supprimer cette fiche de frais ?')"><i class="bi bi-trash"></i></a></td>
                    </tr>
            @endforeach
                <tr class="total-row">
                    <th colspan="2" class="">Montant total</th>
                    <td>{{$TotalHF}}</td>
                    <td colspan="2"></td>
                </tr>
        </table>
        <a href="{{ route('addFraisHF',$frais->id_frais) }}"
           class="btn btn-primary">
            Ajouter
        </a>
            <button type="button" class="btn btn-secondary"
                    onclick="if(confirm('Annuler la saisie ?')) window.location='{{ url('/') }}';">
                Annuler
            </button>
@endsection
