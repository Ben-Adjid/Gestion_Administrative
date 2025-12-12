<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dossier;
use App\Models\Acte;

class DossierController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->isAdmin() || $user->isAgent()) {
            $dossiers = Dossier::with(['user', 'acte', 'documents'])->paginate(10);
        } else {
            $dossiers = Dossier::where('user_id', $user->id)
                ->with(['acte', 'documents'])
                ->paginate(10);
        }

        return response()->json($dossiers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:naissance,deces,mariage,autre',
            'description' => 'nullable|string',
            'date_evenement' => 'nullable|date',
            'lieu_evenement' => 'nullable|string|max:255',
            'metadata' => 'nullable|array',
        ]);

        $dossier = new Dossier([
            'reference_number' => $this->generateReferenceNumber($request->type),
            'user_id' => $request->user()->id,
            'type' => $request->type,
            'description' => $request->description,
            'date_evenement' => $request->date_evenement,
            'lieu_evenement' => $request->lieu_evenement,
            'metadata' => $request->metadata,
        ]);

        $dossier->save();

        return response()->json($dossier->load(['acte', 'documents']), 201);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        $dossier = Dossier::with(['user', 'acte', 'documents', 'demandes'])->findOrFail($id);

        if (!$user->isAdmin() && !$user->isAgent() && $dossier->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($dossier);
    }

    public function update(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $user = $request->user();
        if (!$user->isAdmin() && !$user->isAgent() && $dossier->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'sometimes|in:en_attente,en_cours,approuve,rejete,archive',
            'description' => 'sometimes|nullable|string',
            'date_evenement' => 'sometimes|nullable|date',
            'lieu_evenement' => 'sometimes|nullable|string|max:255',
            'metadata' => 'sometimes|nullable|array',
        ]);

        $dossier->update($request->all());

        return response()->json($dossier->load(['acte', 'documents']));
    }

    public function destroy(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $user = $request->user();
        if (!$user->isAdmin() && $dossier->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $dossier->delete();

        return response()->json(['message' => 'Dossier deleted successfully']);
    }

    private function generateReferenceNumber($type)
    {
        $prefix = strtoupper(substr($type, 0, 3));
        $year = date('Y');
        $sequence = str_pad(Dossier::count() + 1, 6, '0', STR_PAD_LEFT);
        return "{$prefix}-{$year}-{$sequence}";
    }

    public function statistics(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isAgent()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_dossiers' => Dossier::count(),
            'dossiers_en_attente' => Dossier::where('status', 'en_attente')->count(),
            'dossiers_en_cours' => Dossier::where('status', 'en_cours')->count(),
            'dossiers_approuves' => Dossier::where('status', 'approuve')->count(),
            'dossiers_rejetes' => Dossier::where('status', 'rejete')->count(),
            'dossiers_archive' => Dossier::where('status', 'archive')->count(),
        ];

        return response()->json($stats);
    }

    public function pending(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isAgent()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $dossiers = Dossier::where('status', 'en_attente')
            ->with(['user'])
            ->paginate(10);

        return response()->json($dossiers);
    }

    public function approve(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isAgent()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $dossier = Dossier::findOrFail($id);
        $dossier->status = 'approuve';
        $dossier->save();

        return response()->json(['message' => 'Dossier approuvé avec succès', 'dossier' => $dossier]);
    }

    public function reject(Request $request, $id)
    {
        $user = $request->user();
        
        if (!$user->isAdmin() && !$user->isAgent()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $dossier = Dossier::findOrFail($id);
        $dossier->status = 'rejete';
        $dossier->save();

        return response()->json(['message' => 'Dossier rejeté avec succès', 'dossier' => $dossier]);
    }
}
