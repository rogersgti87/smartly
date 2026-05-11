<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assinaturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('plano_id')->constrained('planos')->restrictOnDelete();
            $table->string('status')->default('pendente');
            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();
            $table->date('proximo_vencimento')->nullable();
            $table->string('asaas_cliente_id')->nullable();
            $table->string('asaas_assinatura_id')->nullable();
            $table->timestamps();

            $table->index(['empresa_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assinaturas');
    }
};
