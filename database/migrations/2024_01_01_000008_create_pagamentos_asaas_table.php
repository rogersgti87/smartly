<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagamentos_asaas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('assinatura_id')->nullable()->constrained('assinaturas')->nullOnDelete();
            $table->string('asaas_pagamento_id')->unique();
            $table->string('asaas_cliente_id')->nullable();
            $table->decimal('valor', 10, 2);
            $table->date('data_vencimento')->nullable();
            $table->string('tipo_cobranca')->default('PIX');
            $table->string('status')->default('PENDENTE');
            $table->text('pix_copia_cola')->nullable();
            $table->text('pix_qrcode_base64')->nullable();
            $table->json('resposta_original')->nullable();
            $table->json('payload_webhook')->nullable();
            $table->timestamps();

            $table->index(['empresa_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagamentos_asaas');
    }
};
