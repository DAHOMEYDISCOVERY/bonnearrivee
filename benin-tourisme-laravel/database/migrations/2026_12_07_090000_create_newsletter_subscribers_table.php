<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Inscriptions à la lettre mensuelle (double confirmation). Nouvelle table :
 * aucune donnée existante n'est touchée.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('newsletter_subscribers')) {
            return;
        }
        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email', 190)->unique();
            $table->string('locale', 5)->default('fr');
            $table->string('token', 64)->unique();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->string('source', 120)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Volontairement vide : on ne supprime jamais les inscriptions.
    }
};
