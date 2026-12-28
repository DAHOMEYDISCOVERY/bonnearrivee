<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Une question posée au guide KWAABO (voir App\Http\Controllers\KwaaboController).
 */
class KwaaboQuestion extends Model
{
    protected $table = 'kwaabo_questions';

    protected $fillable = ['locale', 'question', 'origine', 'pages', 'sources', 'duree_ms', 'ip_hash'];

    protected $casts = [
        'pages' => 'array',
        'sources' => 'array',
        'duree_ms' => 'integer',
    ];
}
