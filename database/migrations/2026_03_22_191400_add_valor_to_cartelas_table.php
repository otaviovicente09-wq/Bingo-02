<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cartelas', function (Blueprint $table) {
        // Verifica se a coluna não existe antes de criar para não dar erro
        if (!Schema::hasColumn('cartelas', 'valor')) {
            $table->decimal('valor', 8, 2)->default(0)->after('numeros');
        }
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cartelas', function (Blueprint $table) {
            //
        });
    }
};
