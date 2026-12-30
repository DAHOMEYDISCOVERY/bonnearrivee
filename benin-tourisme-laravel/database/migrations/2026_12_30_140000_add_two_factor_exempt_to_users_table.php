<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dispense de double authentification pour un compte précis (le développeur).
 * Colonne facultative, désactivée par défaut : aucun compte existant n'est concerné.
 * Elle ne s'active qu'en ligne de commande sur le serveur (php artisan admin:2fa-dispense).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'two_factor_exempt')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('two_factor_exempt')->default(false)->after('two_factor_confirmed_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'two_factor_exempt')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('two_factor_exempt');
            });
        }
    }
};
