@extends('layouts.master')

@section('content')
    <h1 class="mt-5 mb-4">Modifier le visiteur</h1>

    <form method="POST" action="{{ route('visiteurs.update', $visiteur->id_visiteur) }}">
        @method('PUT')
        @include('partials.formVisiteur', ['visiteur' => $visiteur])
    </form>
@endsection
