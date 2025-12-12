<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Cashier\Billable;

class Payment extends Model
{
    use HasFactory, Billable;

    protected $fillable = [
        'user_id',
        'dossier_id',
        'reference_number',
        'amount',
        'currency',
        'payment_method',
        'status',
        'payment_provider',
        'transaction_id',
        'description',
        'metadata',
        'paid_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'paid_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    public static function generateReference()
    {
        $prefix = 'PAY';
        $sequence = str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
        $date = now()->format('Ymd');
        
        return "{$prefix}/{$date}/{$sequence}";
    }

    public function markAsCompleted($transactionId = null)
    {
        $this->update([
            'status' => 'completed',
            'transaction_id' => $transactionId,
            'paid_at' => now()
        ]);

        // Notifier l'utilisateur
        if ($this->user->phone) {
            $smsController = new \App\Http\Controllers\SMSController();
            $smsController->sendDocumentNotification(
                $this->dossier_id ?? 0,
                "Paiement de {$this->amount} XAF reçu. Référence: {$this->reference_number}"
            );
        }
    }

    public function refund()
    {
        $this->update(['status' => 'refunded']);
        
        // Notifier l'utilisateur
        if ($this->user->phone) {
            $smsController = new \App\Http\Controllers\SMSController();
            $smsController->sendDocumentNotification(
                $this->dossier_id ?? 0,
                "Remboursement de {$this->amount} XAF effectué. Référence: {$this->reference_number}"
            );
        }
    }
}
