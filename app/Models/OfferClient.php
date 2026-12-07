<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferClient extends Model
{
    use HasFactory, HasUuids;

    protected $table = 't_offer_clients';

    // Corregido: en CI3 el fillable incluía 'career_related' (no existe en la tabla)
    // y le faltaban 'knowledge_area' y 'career_id'.
    protected $fillable = [
        'client_id',
        'career_offered_code',
        'career_offered',
        'level_offered',
        'career_timeframe',
        'knowledge_area',
        'career_id',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class, 'career_id');
    }
}
