<?php

namespace App\Models;

use App\Notifications\ManagerResetPassword;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** Super administrador de la plataforma (guard "manager", tabla t_managers). */
class Manager extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    protected $table = 't_managers';

    // 'enabled' no es asignable en masa: se cambia solo con enable() / disable().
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
        ];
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

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim($this->firstname . ' ' . $this->lastname));
    }

    /**
     * Get the user's initials.
     */
    public function initials(): string
    {
        $first = trim((string) $this->firstname);
        $last = trim((string) $this->lastname);
        $name = trim(($first ? $first[0] : '') . ' ' . ($last ? $last[0] : ''));

        return collect(explode(' ', $name))
            ->filter()
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    /**
     * Get the user's short name (first name and first last name).
     */
    public function shortName(): string
    {
        $first = explode(' ', trim((string) $this->firstname))[0] ?? '';
        $last = explode(' ', trim((string) $this->lastname))[0] ?? '';

        return trim($first . ' ' . $last);
    }

    public function enable(): bool
    {
        return $this->forceFill(['enabled' => true])->save();
    }

    public function disable(): bool
    {
        return $this->forceFill(['enabled' => false])->save();
    }

    /** El enlace del correo debe apuntar a /manager/reset-password, no al de los usuarios. */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ManagerResetPassword($token));
    }
}
