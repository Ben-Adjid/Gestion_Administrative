<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dossier extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'user_id',
        'type',
        'status',
        'description',
        'date_evenement',
        'lieu_evenement',
        'metadata',
    ];

    protected $casts = [
        'date_evenement' => 'date',
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function acte()
    {
        return $this->hasOne(Acte::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function generateReferenceNumber()
    {
        $prefix = strtoupper(substr($this->type, 0, 3));
        $year = date('Y');
        $sequence = str_pad(self::count() + 1, 6, '0', STR_PAD_LEFT);
        return "{$prefix}-{$year}-{$sequence}";
    }
}
