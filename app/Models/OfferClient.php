<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Programa de estudios que ofrece un cliente (tabla t_offer_clients). */
class OfferClient extends Model
{
    use HasFactory, HasUuids;

    protected $table = 't_offer_clients';

    // 'client_id' NO es asignable en masa a propósito: siempre se asigna de forma explícita
    // con el cliente del administrador conectado.
    protected $fillable = [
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

    public function scopeOfClient(Builder $query, string $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeSearch(Builder $query, ?string $text): Builder
    {
        if (blank($text)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($text) {
            $like = '%' . $text . '%';
            $q->whereLike('career_offered', $like, caseSensitive: false)
                ->orWhereLike('career_offered_code', $like, caseSensitive: false);
        });
    }

    /** Código para mostrar: numéricos con ceros a la izquierda (como en CI3), el resto tal cual. */
    protected function displayCode(): Attribute
    {
        return Attribute::get(function () {
            $code = $this->career_offered_code;

            if ($code === null || $code === '') {
                return '—';
            }

            return ctype_digit($code) ? str_pad($code, 5, '0', STR_PAD_LEFT) : $code;
        });
    }
}
