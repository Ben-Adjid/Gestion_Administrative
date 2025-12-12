<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

class DigitalSignatureController extends Controller
{
    public function sign(Request $request, Dossier $dossier)
    {
        $request->validate([
            'signature_data' => 'required|string',
            'signer_name' => 'required|string|max:255',
            'signer_role' => 'required|string|max:255'
        ]);

        // Créer la signature digitale
        $signatureData = [
            'dossier_id' => $dossier->id,
            'reference' => $dossier->reference_number,
            'signature' => $request->signature_data,
            'signer_name' => $request->signer_name,
            'signer_role' => $request->signer_role,
            'timestamp' => now()->toISOString(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ];

        // Chiffrer la signature
        $encryptedSignature = Crypt::encrypt(json_encode($signatureData));

        // Sauvegarder la signature
        $signatureFile = "signatures/signature-{$dossier->id}-" . time() . ".json";
        Storage::disk('public')->put($signatureFile, $encryptedSignature);

        // Mettre à jour le dossier
        $dossier->update([
            'metadata->digital_signature' => [
                'file' => $signatureFile,
                'signed_at' => now()->format('d/m/Y H:i'),
                'signer_name' => $request->signer_name,
                'signer_role' => $request->signer_role
            ]
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document signé numériquement avec succès',
            'signature_id' => $signatureFile
        ]);
    }

    public function verify(Dossier $dossier)
    {
        $signatureData = $dossier->metadata['digital_signature'] ?? null;

        if (!$signatureData || !Storage::disk('public')->exists($signatureData['file'])) {
            return response()->json([
                'valid' => false,
                'message' => 'Aucune signature numérique trouvée'
            ]);
        }

        try {
            $encryptedContent = Storage::disk('public')->get($signatureData['file']);
            $decryptedSignature = json_decode(Crypt::decrypt($encryptedContent), true);

            return response()->json([
                'valid' => true,
                'signature' => [
                    'signer_name' => $decryptedSignature['signer_name'],
                    'signer_role' => $decryptedSignature['signer_role'],
                    'signed_at' => $signatureData['signed_at'],
                    'timestamp' => $decryptedSignature['timestamp'],
                    'ip_address' => $decryptedSignature['ip_address']
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Signature invalide ou corrompue'
            ]);
        }
    }
}
