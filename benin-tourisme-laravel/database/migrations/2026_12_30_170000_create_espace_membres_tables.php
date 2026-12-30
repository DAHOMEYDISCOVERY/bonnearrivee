<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Espace voyageur (« Mon espace ») : comptes des visiteurs du site, distincts des
 * comptes du back-office (table users), leurs demandes (conseiller voyage, régie
 * publicitaire) et les jetons de « mot de passe oublié ». Tables nouvelles :
 * aucune donnée existante n'est modifiée.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('membres')) {
            Schema::create('membres', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('email', 190)->unique();
                $table->string('password');
                $table->string('telephone', 40)->nullable();
                $table->string('pays', 80)->nullable();
                $table->string('langue', 5)->default('fr');
                $table->date('arrivee')->nullable();
                $table->date('depart')->nullable();
                $table->unsignedSmallInteger('voyageurs')->nullable();
                $table->json('interets')->nullable();
                $table->rememberToken();
                $table->timestamp('derniere_connexion')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('membre_password_resets')) {
            Schema::create('membre_password_resets', function (Blueprint $table) {
                $table->string('email', 190)->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('demandes')) {
            Schema::create('demandes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('membre_id')->index();
                $table->string('reference', 24)->nullable()->unique();
                $table->string('type', 20)->index();          // conseiller | regie
                $table->string('statut', 20)->default('nouvelle')->index();
                $table->string('sujet', 160);
                $table->json('details')->nullable();
                $table->text('message');
                $table->text('reponse')->nullable();
                $table->timestamp('repondu_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
        Schema::dropIfExists('membre_password_resets');
        Schema::dropIfExists('membres');
    }
};
