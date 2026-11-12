@extends('layouts.master')

@section('content')
    <h1 class="mt-5 mb-4">Nouveau visiteur</h1>

    <form method="POST" action="{{ route('visiteurs.store') }}">
        @include('partials.formVisiteur', ['visiteur' => new \App\Models\Visiteur()])
    </form>
@endsection
