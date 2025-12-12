<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PDF;
use Carbon\Carbon;

class AdminDocumentController extends Controller
{
    public function index()
    {
        return view('admin.documents-generator');
    }

    public function generateActeNaissance(Request $request)
    {
        $validated = $request->validate([
            'nom_enfant' => 'required|string|max:255',
            'prenoms_enfant' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'heure_naissance' => 'nullable|string',
            'lieu_naissance' => 'required|string|max:255',
            'commune_naissance' => 'required|string|max:255',
            'nom_pere' => 'required|string|max:255',
            'prenoms_pere' => 'required|string|max:255',
            'date_naissance_pere' => 'required|date|before:today',
            'profession_pere' => 'required|string|max:255',
            'domicile_pere' => 'required|string|max:255',
            'nom_mere' => 'required|string|max:255',
            'prenoms_mere' => 'required|string|max:255',
            'date_naissance_mere' => 'required|date|before:today',
            'profession_mere' => 'required|string|max:255',
            'domicile_mere' => 'required|string|max:255',
            'date_declaration' => 'required|date|before_or_equal:today',
            'nom_declarant' => 'required|string|max:255',
            'qualite_declarant' => 'required|string|max:255',
            'domicile_declarant' => 'required|string|max:255',
            'reference_acte' => 'required|string|max:255',
            'centre_etat_civil' => 'required|string|max:255',
            'officier_etat_civil' => 'required|string|max:255',
            'numero_registre' => 'required|string|max:255',
            'page_registre' => 'required|string|max:255',
        ]);

        // Générer le numéro d'enregistrement officiel
        $annee = Carbon::now()->year;
        $sequence = str_pad(Dossier::whereYear('created_at', $annee)->count() + 1, 6, '0', STR_PAD_LEFT);
        $numero_officiel = "N/DJ/{$annee}/{$sequence}";

        // Créer le dossier
        $dossier = Dossier::create([
            'reference_number' => $numero_officiel,
            'user_id' => auth()->id(),
            'type' => 'naissance',
            'status' => 'approuve',
            'description' => 'Acte de naissance officiel',
            'date_evenement' => $validated['date_naissance'],
            'lieu_evenement' => $validated['lieu_naissance'],
            'metadata' => array_merge($validated, [
                'numero_officiel' => $numero_officiel,
                'date_delivrance' => Carbon::now()->format('d/m/Y'),
                'heure_delivrance' => Carbon::now()->format('H:i'),
                'type_document' => 'ACTE DE NAISSANCE'
            ])
        ]);

        // Générer le PDF
        $pdf = PDF::loadView('pdf.acte-naissance-officiel', [
            'data' => $validated,
            'dossier' => $dossier,
            'numero_officiel' => $numero_officiel
        ]);

        $filename = "acte-naissance-{$dossier->id}-" . time() . ".pdf";
        $path = "documents/actes/{$filename}";
        
        Storage::disk('public')->put($path, $pdf->output());

        return back()->with('success', 'Acte de naissance généré avec succès! Référence: ' . $dossier->reference);
    }

    public function generateActeMariage(Request $request)
    {
        $validated = $request->validate([
            'nom_epoux' => 'required|string|max:255',
            'prenoms_epoux' => 'required|string|max:255',
            'date_naissance_epoux' => 'required|date|before:today',
            'lieu_naissance_epoux' => 'required|string|max:255',
            'nationalite_epoux' => 'required|string|max:255',
            'profession_epoux' => 'required|string|max:255',
            'domicile_epoux' => 'required|string|max:255',
            'nom_pere_epoux' => 'required|string|max:255',
            'prenoms_pere_epoux' => 'required|string|max:255',
            'nom_mere_epoux' => 'required|string|max:255',
            'prenoms_mere_epoux' => 'required|string|max:255',
            
            'nom_epouse' => 'required|string|max:255',
            'prenoms_epouse' => 'required|string|max:255',
            'date_naissance_epouse' => 'required|date|before:today',
            'lieu_naissance_epouse' => 'required|string|max:255',
            'nationalite_epouse' => 'required|string|max:255',
            'profession_epouse' => 'required|string|max:255',
            'domicile_epouse' => 'required|string|max:255',
            'nom_pere_epouse' => 'required|string|max:255',
            'prenoms_pere_epouse' => 'required|string|max:255',
            'nom_mere_epouse' => 'required|string|max:255',
            'prenoms_mere_epouse' => 'required|string|max:255',
            
            'date_mariage' => 'required|date|before_or_equal:today',
            'heure_mariage' => 'nullable|string',
            'lieu_mariage' => 'required|string|max:255',
            'regime_matrimonial' => 'required|string|max:255',
            'contrat_mariage' => 'nullable|string|max:255',
            
            'nom_temoin1' => 'required|string|max:255',
            'prenoms_temoin1' => 'required|string|max:255',
            'age_temoin1' => 'required|integer|min:18',
            'profession_temoin1' => 'required|string|max:255',
            'domicile_temoin1' => 'required|string|max:255',
            'nationalite_temoin1' => 'required|string|max:255',
            
            'nom_temoin2' => 'required|string|max:255',
            'prenoms_temoin2' => 'required|string|max:255',
            'age_temoin2' => 'required|integer|min:18',
            'profession_temoin2' => 'required|string|max:255',
            'domicile_temoin2' => 'required|string|max:255',
            'nationalite_temoin2' => 'required|string|max:255',
            
            'reference_acte' => 'required|string|max:255',
            'centre_etat_civil' => 'required|string|max:255',
            'officier_etat_civil' => 'required|string|max:255',
            'numero_registre' => 'required|string|max:255',
            'page_registre' => 'required|string|max:255',
        ]);

        // Générer le numéro d'enregistrement officiel
        $annee = Carbon::now()->year;
        $sequence = str_pad(Dossier::whereYear('created_at', $annee)->count() + 1, 6, '0', STR_PAD_LEFT);
        $numero_officiel = "M/DJ/{$annee}/{$sequence}";

        // Créer le dossier
        $dossier = Dossier::create([
            'reference_number' => $numero_officiel,
            'user_id' => auth()->id(),
            'type' => 'mariage',
            'status' => 'approuve',
            'description' => 'Acte de mariage officiel',
            'date_evenement' => $validated['date_mariage'],
            'lieu_evenement' => $validated['lieu_mariage'],
            'metadata' => array_merge($validated, [
                'numero_officiel' => $numero_officiel,
                'date_delivrance' => Carbon::now()->format('d/m/Y'),
                'heure_delivrance' => Carbon::now()->format('H:i'),
                'type_document' => 'ACTE DE MARIAGE'
            ])
        ]);

        // Générer le PDF
        $pdf = PDF::loadView('pdf.acte-mariage-officiel', [
            'data' => $validated,
            'dossier' => $dossier,
            'numero_officiel' => $numero_officiel
        ]);

        $filename = "acte-mariage-{$dossier->id}-" . time() . ".pdf";
        $path = "documents/actes/{$filename}";
        
        Storage::disk('public')->put($path, $pdf->output());

        return response()->json([
            'success' => true,
            'message' => 'Acte de mariage généré avec succès',
            'dossier_id' => $dossier->id,
            'numero_officiel' => $numero_officiel,
            'download_url' => Storage::disk('public')->url($path)
        ]);
    }

    public function generateActeDeces(Request $request)
    {
        $validated = $request->validate([
            'nom_defunt' => 'required|string|max:255',
            'prenoms_defunt' => 'required|string|max:255',
            'date_naissance_defunt' => 'required|date|before:today',
            'lieu_naissance_defunt' => 'required|string|max:255',
            'nationalite_defunt' => 'required|string|max:255',
            'profession_defunt' => 'required|string|max:255',
            'domicile_defunt' => 'required|string|max:255',
            'date_deces' => 'required|date|before_or_equal:today',
            'heure_deces' => 'nullable|string',
            'lieu_deces' => 'required|string|max:255',
            'cause_deces' => 'required|string|max:255',
            'circonstances_deces' => 'required|string|max:255',
            
            'nom_declarant' => 'required|string|max:255',
            'prenoms_declarant' => 'required|string|max:255',
            'qualite_declarant' => 'required|string|max:255',
            'domicile_declarant' => 'required|string|max:255',
            'nationalite_declarant' => 'required|string|max:255',
            
            'reference_acte' => 'required|string|max:255',
            'centre_etat_civil' => 'required|string|max:255',
            'officier_etat_civil' => 'required|string|max:255',
            'numero_registre' => 'required|string|max:255',
            'page_registre' => 'required|string|max:255',
        ]);

        // Générer le numéro d'enregistrement officiel
        $annee = Carbon::now()->year;
        $sequence = str_pad(Dossier::whereYear('created_at', $annee)->count() + 1, 6, '0', STR_PAD_LEFT);
        $numero_officiel = "D/DJ/{$annee}/{$sequence}";

        // Calculer l'âge au décès
        $dateNaissance = Carbon::parse($validated['date_naissance_defunt']);
        $dateDeces = Carbon::parse($validated['date_deces']);
        $age = $dateNaissance->diffInYears($dateDeces);

        // Créer le dossier
        $dossier = Dossier::create([
            'reference_number' => $numero_officiel,
            'user_id' => auth()->id(),
            'type' => 'deces',
            'status' => 'approuve',
            'description' => 'Acte de décès officiel',
            'date_evenement' => $validated['date_deces'],
            'lieu_evenement' => $validated['lieu_deces'],
            'metadata' => array_merge($validated, [
                'numero_officiel' => $numero_officiel,
                'age_defunt' => $age,
                'date_delivrance' => Carbon::now()->format('d/m/Y'),
                'heure_delivrance' => Carbon::now()->format('H:i'),
                'type_document' => 'ACTE DE DÉCÈS'
            ])
        ]);

        // Générer le PDF AVANT de créer le document
        $pdf = PDF::loadView('pdf.acte-deces-officiel', [
            'data' => array_merge($validated, ['age_defunt' => $age]),
            'dossier' => $dossier,
            'numero_officiel' => $numero_officiel
        ]);

        $filename = "acte-deces-{$dossier->id}-" . time() . ".pdf";
        $path = "documents/actes/{$filename}";
        
        Storage::disk('public')->put($path, $pdf->output());

        // Créer le document APRÈS le PDF
        $document = Document::create([
            'title' => 'Acte de Décès',
            'file_path' => $path,
            'file_type' => 'application/pdf',
            'file_size' => strlen($pdf->output()),
            'dossier_id' => $dossier->id,
            'user_id' => auth()->id(),
            'status' => 'approuve',
            'description' => 'Acte de décès officiel généré',
            'metadata' => [
                'numero_officiel' => $numero_officiel,
                'reference_acte' => $validated['reference_acte'],
                'centre_etat_civil' => $validated['centre_etat_civil'],
                'officier_etat_civil' => $validated['officier_etat_civil']
            ]
        ]);

        return back()->with('success', 'Acte de décès généré avec succès! Référence: ' . $dossier->reference_number);
    }

    public function submitDocument(Request $request)
    {
        $documentType = $request->input('document_type');
        
        switch($documentType) {
            case 'naissance':
                return $this->generateActeNaissance($request);
            case 'mariage':
                return $this->generateActeMariage($request);
            case 'deces':
                return $this->generateActeDeces($request);
            case 'nationalite':
                return $this->generateCertificatNationalite($request);
            default:
                return back()->with('error', 'Type de document non reconnu');
        }
    }
    
    public function generateCertificatNationalite(Request $request)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:255',
            'profession' => 'required|string|max:255',
            'domicile' => 'required|string|max:255',
            'nom_pere' => 'required|string|max:255',
            'nationalite_pere' => 'required|string|max:255',
            'nom_mere' => 'required|string|max:255',
            'nationalite_mere' => 'required|string|max:255',
            'date_delivrance' => 'required|date|before_or_equal:today',
            'lieu_delivrance' => 'required|string|max:255',
            'motif_demande' => 'required|string|max:500',
            'reference_certificat' => 'required|string|max:255',
            'autorite' => 'required|string|max:255',
        ]);

        // Générer le numéro d'enregistrement officiel
        $annee = Carbon::now()->year;
        $sequence = str_pad(Dossier::whereYear('created_at', $annee)->count() + 1, 6, '0', STR_PAD_LEFT);
        $numero_officiel = "CN/DJ/{$annee}/{$sequence}";

        // Créer le dossier
        $dossier = Dossier::create([
            'reference_number' => $numero_officiel,
            'user_id' => auth()->id(),
            'type' => 'nationalite',
            'status' => 'approuve',
            'description' => 'Certificat de nationalité officiel',
            'metadata' => array_merge($validated, [
                'numero_officiel' => $numero_officiel,
                'type_document' => 'CERTIFICAT DE NATIONALITÉ'
            ])
        ]);

        // Générer le PDF
        $pdf = PDF::loadView('pdf.certificat-nationalite-officiel', [
            'data' => $validated,
            'dossier' => $dossier,
            'numero_officiel' => $numero_officiel
        ]);

        $filename = "certificat-nationalite-{$dossier->id}-" . time() . ".pdf";
        $path = "documents/certificats/{$filename}";
        
        Storage::disk('public')->put($path, $pdf->output());

        return response()->json([
            'success' => true,
            'message' => 'Certificat de nationalité généré avec succès',
            'dossier_id' => $dossier->id,
            'numero_officiel' => $numero_officiel,
            'download_url' => Storage::disk('public')->url($path)
        ]);
    }
}
