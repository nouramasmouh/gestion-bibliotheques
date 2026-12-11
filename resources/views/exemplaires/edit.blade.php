@extends('layouts.app')

@section('title', 'Modifier un exemplaire')

@section('content')
    <h1>Modifier un exemplaire</h1>

    @include('exemplaires.form', ['exemplaire' => $exemplaire])
@endsection