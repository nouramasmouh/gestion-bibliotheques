@extends('layouts.app')

@section('title', 'Liste des bibliothèques')

@section('content')
    <h1>Liste des bibliothèques</h1>

    <div class="actions">
        <a class="btn btn-primary" href="{{ route('bibliotheques.create') }}">
            Ajouter une bibliothèque
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Description</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($bibliotheques as $bibliotheque)
                    <tr>
                        <td>{{ $bibliotheque->Nom }}</td>
                        <td>{{ $bibliotheque->description }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-edit"
                                   href="{{ route('bibliotheques.edit', $bibliotheque) }}">
                                    Modifier
                                </a>

                                <form method="POST"
                                      action="{{ route('bibliotheques.destroy', $bibliotheque) }}"
                                      onsubmit="return confirm('Supprimer cette bibliothèque ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Aucune bibliothèque enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection