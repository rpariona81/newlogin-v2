<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 't_users';

    // 'enabled', 'approval_status' y 'client_id' NO son asignables en masa a propósito:
    // se cambian solo con métodos explícitos (approve, reject, enable, disable).
    protected $fillable = [
        'firstname',
        'lastname',
        'username',
        'email',
        'password',
        'email_subscribed',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // se hashea solo: NO uses Hash::make() al asignarla
            'enabled' => 'boolean',
            'email_subscribed' => 'boolean',
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /* ---------------- Relaciones ---------------- */

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 't_role_user', 'user_id', 'role_id')
            ->withPivot('verified')
            ->withTimestamps();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reviewed_by');
    }

    /* ---------------- Scopes ---------------- */

    public function scopeOfClient(Builder $query, ?string $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeWithRole(Builder $query, string $roleName): Builder
    {
        return $query->whereHas('roles', fn (Builder $q) => $q->where('rolename', $roleName));
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('approval_status', self::STATUS_PENDING);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('approval_status', self::STATUS_APPROVED);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('approval_status', self::STATUS_REJECTED);
    }

    public function scopeSearch(Builder $query, ?string $text): Builder
    {
        if (blank($text)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($text) {
            $like = '%' . $text . '%';
            $q->whereLike('firstname', $like, caseSensitive: false)
                ->orWhereLike('lastname', $like, caseSensitive: false)
                ->orWhereLike('email', $like, caseSensitive: false);
        });
    }

    /* ---------------- Atributos calculados ---------------- */

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim($this->firstname . ' ' . $this->lastname));
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->approval_status) {
            self::STATUS_PENDING => 'Nueva solicitud',
            self::STATUS_REJECTED => 'No aceptado',
            default => $this->enabled ? 'Activo' : 'Suspendido',
        });
    }

    /** Color de badge de Metronic/Bootstrap para el estado */
    protected function statusColor(): Attribute
    {
        return Attribute::get(fn () => match ($this->approval_status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_REJECTED => 'secondary',
            default => $this->enabled ? 'success' : 'danger',
        });
    }

    /* ---------------- Roles ---------------- */

    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('rolename', $roleName)->exists();
    }

    /** Guard/prefijo de ruta del primer rol (admin, user) */
    public function guardName(): ?string
    {
        return $this->roles->first()?->guard_name;
    }

    /* ---------------- Acciones de estado ---------------- */

    public function approve(self $reviewer): bool
    {
        return $this->forceFill([
            'approval_status' => self::STATUS_APPROVED,
            'enabled' => true,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewer->id,
        ])->save();
    }

    public function reject(self $reviewer): bool
    {
        return $this->forceFill([
            'approval_status' => self::STATUS_REJECTED,
            'enabled' => false,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewer->id,
        ])->save();
    }

    /** Reactiva el acceso de un usuario ya aprobado */
    public function enable(): bool
    {
        return $this->forceFill(['enabled' => true])->save();
    }

    /** Suspende el acceso sin perder su historial de aprobación */
    public function disable(): bool
    {
        return $this->forceFill(['enabled' => false])->save();
    }

    /**
     * Get the user's initials.
     */
    public function initials(): string
    {
        return Str::of($this->shortName())
            ->explode(' ')
            ->filter()
            ->map(fn (string $name) => Str::of($name)->substr(0, 1)->upper())
            ->implode('');
    }

    /**
     * Get the user's short name (first name and first last name).
     */
    public function shortName(): string
    {
        $first = explode(' ', trim((string) $this->firstname))[0] ?? '';
        $last = explode(' ', trim((string) $this->lastname))[0] ?? '';

        return trim($first.' '.$last);
    }
}
