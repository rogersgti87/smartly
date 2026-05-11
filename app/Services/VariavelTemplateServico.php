<?php

namespace App\Services;

use Carbon\Carbon;

class VariavelTemplateServico
{
    public function substituirVariaveis(string $conteudo, array $contexto = []): string
    {
        $agora = Carbon::now();

        $nome = $contexto['nome'] ?? '';
        $partesNome = array_filter(explode(' ', trim($nome)));
        
        $primeiroNome = $partesNome[0] ?? '';
        $ultimoNome = count($partesNome) > 1 ? end($partesNome) : '';

        $dataAtual = $agora->format('d/m/Y');
        $horaAtual = $agora->format('H:i');
        $dataHoraAtual = $agora->format('d/m/Y H:i');
        $diaSemana = $agora->locale('pt_BR')->isoFormat('dddd');

        $substituicoes = [
            '{nome}' => $nome,
            '{nome_completo}' => $nome,
            '{primeiro_nome}' => $primeiroNome,
            '{ultimo_nome}' => $ultimoNome,
            '{email}' => $contexto['email'] ?? $contexto['email_destinatario'] ?? '',
            '{email_remetente}' => $contexto['email_remetente'] ?? '',
            '{email_destinatario}' => $contexto['email_destinatario'] ?? '',
            '{empresa}' => $contexto['empresa'] ?? '',
            '{telefone}' => $contexto['telefone'] ?? '',
            '{data}' => $dataAtual,
            '{data_atual}' => $dataAtual,
            '{hora}' => $horaAtual,
            '{hora_atual}' => $horaAtual,
            '{data_hora_atual}' => $dataHoraAtual,
            '{dia_semana}' => ucfirst($diaSemana),
        ];

        return str_replace(
            array_keys($substituicoes),
            array_values($substituicoes),
            $conteudo
        );
    }

    public function obterVariaveisDisponiveis(): array
    {
        return [
            '{primeiro_nome}' => 'Primeiro nome',
            '{nome_completo}' => 'Nome completo',
            '{email}' => 'E-mail',
            '{empresa}' => 'Nome da empresa',
            '{telefone}' => 'Telefone',
            '{data}' => 'Data atual (dd/mm/yyyy)',
            '{hora}' => 'Hora atual (hh:mm)',
            '{dia_semana}' => 'Dia da semana',
            // Aliases antigos mantidos para compatibilidade
            '{nome}' => 'Nome completo (alias)',
            '{ultimo_nome}' => 'Último nome',
            '{email_remetente}' => 'E-mail do remetente',
            '{email_destinatario}' => 'E-mail do destinatário',
            '{data_atual}' => 'Data atual (alias)',
            '{hora_atual}' => 'Hora atual (alias)',
            '{data_hora_atual}' => 'Data e hora atual',
        ];
    }

    public function preview(string $conteudo): string
    {
        return $this->substituirVariaveis($conteudo, [
            'nome' => 'João da Silva',
            'email_remetente' => 'eu@empresa.com',
            'email_destinatario' => 'joao.silva@exemplo.com',
        ]);
    }
}
