<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * Compteurs d'une campagne pour un jour et une page : affichages (« vues ») et clics.
 */
final class AdStat extends Model
{
    protected $table = 'ad_stats';

    protected $fillable = ['ad_campaign_id', 'jour', 'page', 'vues', 'clics'];

    protected $casts = ['jour' => 'date', 'vues' => 'integer', 'clics' => 'integer'];

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(AdCampaign::class, 'ad_campaign_id');
    }

    /** Ajoute 1 au compteur « vues » ou « clics » de la ligne (campagne, jour, page). */
    public static function compter(int $campagne, string $page, string $colonne): void
    {
        $cle = ['ad_campaign_id' => $campagne, 'jour' => now()->toDateString(), 'page' => $page];
        DB::table('ad_stats')->insertOrIgnore($cle + ['vues' => 0, 'clics' => 0, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('ad_stats')->where($cle)->update([$colonne => DB::raw($colonne.' + 1'), 'updated_at' => now()]);
    }
}
