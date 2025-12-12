<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SMSController extends Controller
{
    public function sendDocumentNotification($dossierId, $message)
    {
        $dossier = Dossier::with('user')->find($dossierId);
        
        if (!$dossier || !$dossier->user->phone) {
            return false;
        }

        try {
            // Simulation d'envoi SMS (remplacer par Twilio réel)
            $this->sendSMS($dossier->user->phone, $message);
            
            Log::info('SMS envoyé', [
                'dossier_id' => $dossierId,
                'phone' => $dossier->user->phone,
                'message' => $message
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Erreur envoi SMS', [
                'dossier_id' => $dossierId,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    public function sendDocumentStatusUpdate($dossierId, $oldStatus, $newStatus)
    {
        $statusMessages = [
            'approuve' => 'Votre dossier a été APPROUVÉ. Vous pouvez le télécharger.',
            'rejete' => 'Votre dossier a été REJETÉ. Veuillez contacter l\'administration.',
            'en_cours' => 'Votre dossier est EN TRAITEMENT. Nous vous informerons dès que possible.',
            'en_attente' => 'Votre dossier est EN ATTENTE de validation.'
        ];

        $message = "Gestion Administrative - Dossier {$dossierId}: " . ($statusMessages[$newStatus] ?? 'Statut mis à jour');
        
        return $this->sendDocumentNotification($dossierId, $message);
    }

    public function sendOTP($userId)
    {
        $user = User::find($userId);
        
        if (!$user || !$user->phone) {
            return false;
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Sauvegarder l'OTP en session
        session(['otp' => $otp, 'otp_expires_at' => now()->addMinutes(10)]);
        
        $message = "Gestion Administrative - Votre code de vérification est: {$otp}. Valide 10 minutes.";
        
        return $this->sendSMS($user->phone, $message);
    }

    public function verifyOTP($otp)
    {
        $sessionOtp = session('otp');
        $expiresAt = session('otp_expires_at');
        
        if (!$sessionOtp || !$expiresAt || now()->isAfter($expiresAt)) {
            return false;
        }
        
        if ($otp === $sessionOtp) {
            session()->forget(['otp', 'otp_expires_at']);
            return true;
        }
        
        return false;
    }

    private function sendSMS($phoneNumber, $message)
    {
        // Simulation SMS - Remplacer par Twilio réel
        Log::info("SMS Simulation - To: {$phoneNumber}, Message: {$message}");
        
        /*
        // Code Twilio réel (décommenter et configurer .env)
        $twilio = new \Twilio\Rest\Client(env('TWILIO_SID'), env('TWILIO_TOKEN'));
        
        $twilio->messages->create(
            $phoneNumber,
            [
                'from' => env('TWILIO_PHONE_NUMBER'),
                'body' => $message
            ]
        );
        */
        
        return true;
    }
}
