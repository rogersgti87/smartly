<?php

namespace App\Services;

use App\Models\Assinatura;
use App\Models\Empresa;
use App\Models\Plano;
use App\Models\PagamentoAsaas;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AssinaturaServico
{
    public function ativarAssinatura(PagamentoAsaas $pagamento): void
    {
        $assinatura = $pagamento->assinatura;

        if (!$assinatura) {
            Log::warning('Pagamento sem assinatura vinculada', [
                'pagamento_id' => $pagamento->id,
            ]);
            return;
        }

        $dataInicio = Carbon::now();
        $dataFim = $dataInicio->copy()->addMonth();
        $proximoVencimento = $dataFim->copy();

        $assinatura->update([
            'status' => 'ativa',
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
            'proximo_vencimento' => $proximoVencimento,
        ]);

        Log::info('Assinatura ativada', [
            'assinatura_id' => $assinatura->id,
            'empresa_id' => $assinatura->empresa_id,
            'pagamento_id' => $pagamento->id,
        ]);
    }

    public function vencerAssinatura(Assinatura $assinatura): void
    {
        $assinatura->update([
            'status' => 'vencida',
        ]);

        Log::info('Assinatura vencida', [
            'assinatura_id' => $assinatura->id,
            'empresa_id' => $assinatura->empresa_id,
        ]);
    }

    public function cancelarAssinatura(Assinatura $assinatura): void
    {
        $assinatura->update([
            'status' => 'cancelada',
        ]);

        Log::info('Assinatura cancelada', [
            'assinatura_id' => $assinatura->id,
            'empresa_id' => $assinatura->empresa_id,
        ]);
    }

    public function criarOuAtualizarAssinatura(Empresa $empresa, Plano $plano): Assinatura
    {
        $assinaturaExistente = $empresa->assinaturaAtiva()->first();

        if ($assinaturaExistente && $assinaturaExistente->plano_id === $plano->id) {
            return $assinaturaExistente;
        }

        if ($assinaturaExistente) {
            $assinaturaExistente->update(['status' => 'cancelada']);
        }

        return Assinatura::create([
            'empresa_id' => $empresa->id,
            'plano_id' => $plano->id,
            'status' => 'pendente',
        ]);
    }
}
