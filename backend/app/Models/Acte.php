<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Acte extends Model
{
    use HasFactory;

    protected $fillable = [
        'dossier_id',
        'acte_number',
        'acte_date',
        'lieu',
        'content',
        'qr_code_path',
        'signature_path',
        'status',
        'validated_at',
        'signed_at',
    ];

    protected $casts = [
        'acte_date' => 'date',
        'content' => 'array',
        'validated_at' => 'datetime',
        'signed_at' => 'datetime',
    ];

    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    public function generateActeNumber()
    {
        $year = date('Y');
        $sequence = str_pad(self::count() + 1, 8, '0', STR_PAD_LEFT);
        return "ACTE-{$year}-{$sequence}";
    }

    public function isValide()
    {
        return $this->status === 'valide' || $this->status === 'signe';
    }

    public function isSigne()
    {
        return $this->status === 'signe';
    }
}
