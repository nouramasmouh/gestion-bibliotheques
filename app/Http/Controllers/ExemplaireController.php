<?php

namespace App\Http\Controllers;

use App\Models\Bibliotheque;
use App\Models\Exemplaire;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExemplaireController extends Controller
{
    public function index()
    {
        $exemplaires = Exemplaire::with('bibliotheque')
            ->orderBy('CodeBarre')
            ->get();

        return view('exemplaires.index', compact('exemplaires'));
    }

    public function create()
    {
        $bibliotheques = Bibliotheque::orderBy('Nom')->get();

        return view('exemplaires.create', compact('bibliotheques'));
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'CodeBarre' => ['required', 'string', 'max:50', 'unique:exemplaires,CodeBarre'],
            'Etat' => ['required', 'string', 'max:50'],
            'bibliotheque_id' => ['required', 'integer', 'exists:bibliotheques,id'],
        ]);

        Exemplaire::create($donnees);

        return redirect()->route('exemplaires.index')
            ->with('success', 'Exemplaire ajouté avec succès.');
    }

    public function edit(Exemplaire $exemplaire)
    {
        $bibliotheques = Bibliotheque::orderBy('Nom')->get();

        return view('exemplaires.edit', compact('exemplaire', 'bibliotheques'));
    }

    public function update(Request $request, Exemplaire $exemplaire)
    {
        $donnees = $request->validate([
            'CodeBarre' => [
                'required',
                'string',
                'max:50',
                Rule::unique('exemplaires', 'CodeBarre')->ignore($exemplaire),
            ],
            'Etat' => ['required', 'string', 'max:50'],
            'bibliotheque_id' => ['required', 'integer', 'exists:bibliotheques,id'],
        ]);

        $exemplaire->update($donnees);

        return redirect()->route('exemplaires.index')
            ->with('success', 'Exemplaire modifié avec succès.');
    }

    public function destroy(Exemplaire $exemplaire)
    {
        $exemplaire->delete();

        return redirect()->route('exemplaires.index')
            ->with('success', 'Exemplaire supprimé avec succès.');
    }
}