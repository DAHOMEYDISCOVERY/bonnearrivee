<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Langue de l'annonceur (fr, en, es, pt, zh) : langue de l'e-mail et du rapport de diffusion.
 * Colonne facultative ; sans valeur, le français est utilisé. Aucune donnée existante n'est modifiée.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('ad_campaigns', 'advertiser_locale')) {
            Schema::table('ad_campaigns', function (Blueprint $table) {
                $table->string('advertiser_locale', 5)->nullable()->after('advertiser_email');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('ad_campaigns', 'advertiser_locale')) {
            Schema::table('ad_campaigns', function (Blueprint $table) {
                $table->dropColumn('advertiser_locale');
            });
        }
    }
};
