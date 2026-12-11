@extends('layouts.app')

@section('title', 'Ajouter une bibliothèque')

@section('content')
    <h1>Ajouter une bibliothèque</h1>

    @include('bibliotheques.form', ['bibliotheque' => null])
@endsection