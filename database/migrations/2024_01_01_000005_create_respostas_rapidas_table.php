<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respostas_rapidas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('titulo');
            $table->string('atalho', 80);
            $table->longText('conteudo');
            $table->boolean('compartilhada')->default(false);
            $table->boolean('ativa')->default(true);
            $table->integer('ordem')->default(0);
            $table->timestamps();

            $table->index(['empresa_id', 'user_id']);
            $table->index(['empresa_id', 'atalho']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respostas_rapidas');
    }
};
