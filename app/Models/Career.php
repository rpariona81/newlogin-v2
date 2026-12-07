<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Career extends Model
{
    use HasFactory, HasUuids;

    protected $table = 't_careers';

    protected $fillable = [
        'career_name',
        'career_description',
        'career_code',
        'career_alias',
        'career_display',
        'career_related',
    ];

    public function offers(): HasMany
    {
        return $this->hasMany(OfferClient::class, 'career_id');
    }
}
