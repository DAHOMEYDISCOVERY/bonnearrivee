<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Statistiques des campagnes publicitaires : affichages et clics, cumulés par
 * campagne, par jour et par page. Aucune donnée personnelle n'est conservée
 * (ni adresse IP, ni identifiant de visiteur) : seulement des compteurs.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_stats')) {
            return;
        }
        Schema::create('ad_stats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ad_campaign_id')->index();
            $table->date('jour')->index();
            $table->string('page', 160)->default('');
            $table->unsignedInteger('vues')->default(0);
            $table->unsignedInteger('clics')->default(0);
            $table->timestamps();
            $table->unique(['ad_campaign_id', 'jour', 'page'], 'ad_stats_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_stats');
    }
};
