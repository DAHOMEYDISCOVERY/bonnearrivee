<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adresse e-mail de l'annonceur : sert à lui envoyer le lien de son rapport de diffusion.
 * Colonne facultative ; aucune donnée existante n'est modifiée.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('ad_campaigns', 'advertiser_email')) {
            Schema::table('ad_campaigns', function (Blueprint $table) {
                $table->string('advertiser_email', 190)->nullable()->after('advertiser');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('ad_campaigns', 'advertiser_email')) {
            Schema::table('ad_campaigns', function (Blueprint $table) {
                $table->dropColumn('advertiser_email');
            });
        }
    }
};
