@extends('layouts.app')

@section('title', 'Liste des exemplaires')

@section('content')
    <h1>Liste des exemplaires</h1>

    <div class="actions">
        <a class="btn btn-primary" href="{{ route('exemplaires.create') }}">
            Ajouter un exemplaire
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th scope="col">Code-barres</th>
                    <th scope="col">État</th>
                    <th scope="col">Bibliothèque</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($exemplaires as $exemplaire)
                    <tr>
                        <td>{{ $exemplaire->CodeBarre }}</td>
                        <td>{{ $exemplaire->Etat }}</td>
                        <td>{{ $exemplaire->bibliotheque->Nom }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-edit"
                                   href="{{ route('exemplaires.edit', $exemplaire) }}">
                                    Modifier
                                </a>

                                <form method="POST"
                                      action="{{ route('exemplaires.destroy', $exemplaire) }}"
                                      onsubmit="return confirm('Supprimer cet exemplaire ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Aucun exemplaire enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection