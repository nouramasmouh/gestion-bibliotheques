<?php

namespace App\Http\Controllers;

use App\Models\Bibliotheque;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BibliothequeController extends Controller
{
    public function index()
    {
        $bibliotheques = Bibliotheque::orderBy('Nom')->get();

        return view('bibliotheques.index', compact('bibliotheques'));
    }

    public function create()
    {
        return view('bibliotheques.create');
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'Nom' => ['required', 'string', 'max:100', 'unique:bibliotheques,Nom'],
            'description' => ['nullable', 'string'],
        ]);

        Bibliotheque::create($donnees);

        return redirect()->route('bibliotheques.index')
            ->with('success', 'Bibliothèque ajoutée avec succès.');
    }

    public function edit(Bibliotheque $bibliotheque)
    {
        return view('bibliotheques.edit', compact('bibliotheque'));
    }

    public function update(Request $request, Bibliotheque $bibliotheque)
    {
        $donnees = $request->validate([
            'Nom' => [
                'required',
                'string',
                'max:100',
                Rule::unique('bibliotheques', 'Nom')->ignore($bibliotheque),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $bibliotheque->update($donnees);

        return redirect()->route('bibliotheques.index')
            ->with('success', 'Bibliothèque modifiée avec succès.');
    }

    public function destroy(Bibliotheque $bibliotheque)
    {
        try {
            $bibliotheque->delete();
        } catch (QueryException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1451) {
                throw $exception;
            }

            return redirect()->route('bibliotheques.index')
                ->with('error', 'Cette bibliothèque contient des exemplaires et ne peut pas être supprimée.');
        }

        return redirect()->route('bibliotheques.index')
            ->with('success', 'Bibliothèque supprimée avec succès.');
    }
}