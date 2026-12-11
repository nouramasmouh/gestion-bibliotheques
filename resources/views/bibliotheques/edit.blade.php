@extends('layouts.app')

@section('title', 'Modifier une bibliothèque')

@section('content')
    <h1>Modifier une bibliothèque</h1>

    @include('bibliotheques.form', ['bibliotheque' => $bibliotheque])
@endsection