<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class QRCodeController extends Controller
{
    public function generate(Dossier $dossier)
    {
        // Créer l'URL de vérification
        $verificationUrl = route('documents.verify', $dossier->reference_number);
        
        // Données à encoder dans le QR code
        $qrData = [
            'reference' => $dossier->reference_number,
            'type' => $dossier->type,
            'date' => $dossier->created_at->format('d/m/Y'),
            'verify_url' => $verificationUrl,
            'status' => $dossier->status
        ];
        
        // Générer le QR code
        $qrCode = QrCode::format('png')
            ->size(200)
            ->margin(2)
            ->generate(json_encode($qrData));
        
        // Sauvegarder le QR code
        $filename = "qr-{$dossier->id}-" . time() . ".png";
        $path = "qrcodes/{$filename}";
        
        Storage::disk('public')->put($path, $qrCode);
        
        return response()->json([
            'success' => true,
            'qr_code_url' => Storage::disk('public')->url($path),
            'verification_url' => $verificationUrl
        ]);
    }
    
    public function verify($reference)
    {
        $dossier = Dossier::with('user')->where('reference_number', $reference)->first();
        
        if (!$dossier) {
            return response()->json([
                'error' => 'Document non trouvé',
                'message' => 'Ce document n\'existe pas dans notre système'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'document' => [
                'reference' => $dossier->reference_number,
                'type' => $dossier->type,
                'status' => $dossier->status,
                'date_creation' => $dossier->created_at->format('d/m/Y H:i'),
                'date_evenement' => $dossier->date_evenement ? $dossier->date_evenement->format('d/m/Y') : null,
                'lieu_evenement' => $dossier->lieu_evenement,
                'demandeur' => $dossier->user->name,
                'description' => $dossier->description
            ],
            'verified_at' => now()->format('d/m/Y H:i')
        ]);
    }
}
