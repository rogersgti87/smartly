<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('slug')->unique();
            $table->decimal('valor', 10, 2);
            $table->integer('limite_usuarios')->default(1);
            $table->integer('limite_respostas')->default(20);
            $table->integer('limite_assinaturas_email')->default(3);
            $table->boolean('permite_respostas_compartilhadas')->default(false);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planos');
    }
};
