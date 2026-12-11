@extends('layouts.app')

@section('title', 'Ajouter un exemplaire')

@section('content')
    <h1>Ajouter un exemplaire</h1>

    @if ($bibliotheques->isEmpty())
        <p>Créez une bibliothèque pour y ajouter un exemplaire.</p>

        <div class="actions">
            <a class="btn btn-primary" href="{{ route('bibliotheques.create') }}">
                Ajouter une bibliothèque
            </a>
            <a class="btn btn-retour" href="{{ route('exemplaires.index') }}">
                Retour à la liste
            </a>
        </div>
    @else
        @include('exemplaires.form', ['exemplaire' => null])
    @endif
@endsection