<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes_asaas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->string('asaas_cliente_id')->unique();
            $table->string('nome');
            $table->string('email')->nullable();
            $table->string('cpf_cnpj')->nullable();
            $table->string('telefone')->nullable();
            $table->json('resposta_original')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes_asaas');
    }
};
