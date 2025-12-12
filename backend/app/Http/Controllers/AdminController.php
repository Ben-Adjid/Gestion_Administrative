<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_dossiers' => Dossier::count(),
            'dossiers_en_attente' => Dossier::where('status', 'en_attente')->count(),
            'dossiers_approuves' => Dossier::where('status', 'approuve')->count(),
            'dossiers_rejetes' => Dossier::where('status', 'rejete')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function dossiers()
    {
        $dossiers = Dossier::latest()->paginate(10);
        return view('admin.dossiers', compact('dossiers'));
    }

    public function createDossier()
    {
        return view('admin.dossiers-create');
    }

    public function storeDossier(Request $request)
    {
        $validated = $request->validate([
            'reference_number' => 'required|unique:dossiers|max:255',
            'type' => 'required|in:naissance,deces,mariage,autre',
            'description' => 'nullable|string',
            'date_evenement' => 'nullable|date',
            'lieu_evenement' => 'nullable|string|max:255',
            'status' => 'required|in:en_attente,approuve,rejete,en_cours',
        ]);

        Dossier::create($validated);
        return redirect()->route('admin.dossiers')->with('success', 'Dossier créé avec succès');
    }

    public function editDossier($id)
    {
        $dossier = Dossier::findOrFail($id);
        return view('admin.dossiers-edit', compact('dossier'));
    }

    public function updateDossier(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $validated = $request->validate([
            'reference_number' => 'required|max:255|unique:dossiers,reference_number,'.$id,
            'type' => 'required|in:naissance,deces,mariage,autre',
            'description' => 'nullable|string',
            'date_evenement' => 'nullable|date',
            'lieu_evenement' => 'nullable|string|max:255',
            'status' => 'required|in:en_attente,approuve,rejete,en_cours',
        ]);

        $dossier->update($validated);
        return redirect()->route('admin.dossiers')->with('success', 'Dossier mis à jour avec succès');
    }

    public function deleteDossier($id)
    {
        $dossier = Dossier::findOrFail($id);
        $dossier->delete();
        return redirect()->route('admin.dossiers')->with('success', 'Dossier supprimé avec succès');
    }
}
