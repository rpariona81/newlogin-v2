<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory, HasUuids;

    protected $table = 't_clients';

    protected $fillable = [
        'client_ruc_uid',
        'client_email',
        'client_name',
        'client_logo',
        'client_verified_at',
        'client_display',
        'status',
        'client_date_license',
        'client_weburl',
        'client_subdomain',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'client_verified_at' => 'datetime',
            'client_date_license' => 'date',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'client_id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(OfferClient::class, 'client_id');
    }

    public function repositories(): HasMany
    {
        return $this->hasMany(ClientRepository::class, 'client_id');
    }

    // Corregido: en el proyecto CI3 las claves del pivote estaban invertidas.
    public function ebooks(): BelongsToMany
    {
        return $this->belongsToMany(Ebook::class, 't_client_ebook', 'client_id', 'ebook_id')
            ->withPivot('authorized', 'client_ebook_tags', 'client_ebook_categories')
            ->withTimestamps();
    }
}
