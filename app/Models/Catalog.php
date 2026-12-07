<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Catalog extends Model
{
    use HasFactory, HasUuids;

    protected $table = 't_catalogs';

    protected $fillable = [
        'catalog_name',
        'catalog_description',
        'catalog_alias',
        'catalog_display',
        'catalog_code',
        'catalog_ico',
    ];

    public function ebooks(): HasMany
    {
        return $this->hasMany(Ebook::class, 'catalog_id');
    }
}
