<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Antes: Repository_model (tabla t_client_repository). */
class ClientRepository extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 't_client_repository';

    protected $fillable = [
        'client_id',
        'repo_code',
        'repo_isbn',
        'repo_title',
        'repo_alias',
        'repo_display',
        'repo_type',
        'repo_format',
        'repo_author',
        'repo_editorial',
        'repo_year',
        'repo_pages',
        'repo_front_page',
        'repo_details',
        'repo_url',
        'repo_file',
        'repo_categories',
        'repo_tags',
        'repo_size',
        'repo_available',
    ];

    protected function casts(): array
    {
        return ['repo_available' => 'boolean'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
