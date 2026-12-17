<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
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
        'client_phone',
        'client_country',
        'client_communication',
        'client_max_users',
        'client_attention_time',
        'client_schemadb'
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'client_verified_at' => 'datetime',
            'client_date_license' => 'date',
            'client_max_users' => 'integer',
        ];
    }

    /* ---------------- Relaciones ---------------- */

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

    public function ebooks(): BelongsToMany
    {
        return $this->belongsToMany(Ebook::class, 't_client_ebook', 'client_id', 'ebook_id')
            ->withPivot('authorized', 'client_ebook_tags', 'client_ebook_categories')
            ->withTimestamps();
    }

    /* ---------------- Atributos calculados ---------------- */

    /** Logo: URL http(s) o ruta relativa a /public; nunca esquemas raros como javascript: */
    protected function logoUrl(): Attribute
    {
        return Attribute::get(function () {
            $value = trim((string) $this->client_logo);

            if ($value === '') {
                return null;
            }

            return preg_match('#^https?://#i', $value) ? $value : asset(ltrim($value, '/'));
        });
    }

    /** Sitio web como enlace seguro: solo http(s); "www.sitio.pe" se completa con https://. */
    protected function webUrl(): Attribute
    {
        return Attribute::get(function () {
            $value = trim((string) $this->client_weburl);

            if ($value === '') {
                return null;
            }

            if (preg_match('#^https?://#i', $value)) {
                return $value;
            }

            return preg_match('#^[a-z0-9.-]+\.[a-z]{2,}(/.*)?$#i', $value) ? 'https://' . $value : null;
        });
    }

    /** Estado de la licencia según client_date_license: etiqueta, color y días restantes. */
    protected function licenseStatus(): Attribute
    {
        return Attribute::get(function (): array {
            if (! $this->client_date_license) {
                return ['label' => 'Sin fecha de vencimiento', 'color' => 'secondary', 'days' => null];
            }

            $days = (int) now()->startOfDay()->diffInDays($this->client_date_license->copy()->startOfDay(), false);

            return match (true) {
                $days < 0 => ['label' => 'Vencida', 'color' => 'danger', 'days' => $days],
                $days === 0 => ['label' => 'Vence hoy', 'color' => 'warning', 'days' => 0],
                $days <= 30 => ['label' => "Vence en {$days} días", 'color' => 'warning', 'days' => $days],
                default => ['label' => 'Vigente', 'color' => 'success', 'days' => $days],
            };
        });
    }
}
