<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Journal des questions posées à KWAABO : sert à repérer les sujets que le site
 * ne couvre pas encore (origine « web » ou « aucune »). Aucune donnée personnelle :
 * l'adresse IP n'est conservée que sous forme d'empreinte tronquée.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kwaabo_questions')) {
            return;
        }
        Schema::create('kwaabo_questions', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5)->index();
            $table->text('question');
            // site, site+web, web, aucune, salutation, hors_sujet, erreur
            $table->string('origine', 12)->index();
            $table->json('pages')->nullable();
            $table->json('sources')->nullable();
            $table->unsignedInteger('duree_ms')->default(0);
            $table->string('ip_hash', 16)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kwaabo_questions');
    }
};
