<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    protected $table = 't_roles';

    protected $fillable = [
        'rolename',
        'roledisplay',
        'guard_name',
        'available',
    ];

    protected function casts(): array
    {
        return ['available' => 'boolean'];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 't_role_user', 'role_id', 'user_id')
            ->withPivot('verified')
            ->withTimestamps();
    }
}
