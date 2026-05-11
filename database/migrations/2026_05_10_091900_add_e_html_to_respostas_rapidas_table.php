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
        Schema::table('respostas_rapidas', function (Blueprint $table) {
            $table->boolean('e_html')->default(true)->after('conteudo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('respostas_rapidas', function (Blueprint $table) {
            $table->dropColumn('e_html');
        });
    }
};
