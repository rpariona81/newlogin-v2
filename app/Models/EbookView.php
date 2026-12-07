<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Antes: Viewebook_model (tabla t_ebooks_views). */
class EbookView extends Model
{
    protected $table = 't_ebooks_views';

    protected $fillable = [
        'client_id',
        'ebook_id',
        'user_id',
        'viewed',
    ];

    protected function casts(): array
    {
        return ['viewed' => 'boolean'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function ebook(): BelongsTo
    {
        return $this->belongsTo(Ebook::class, 'ebook_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
