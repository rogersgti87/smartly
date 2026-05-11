@extends('painel.layout')

@section('title', 'Minha Empresa')

@section('content')
<style>
    .btn {
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        display: inline-block;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-primary {
        background: #667eea;
        color: white;
    }
    
    .btn-primary:hover {
        background: #5568d3;
    }

    .info-row {
        display: flex;
        padding: 15px 0;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .info-label {
        font-weight: 600;
        color: #333;
        width: 200px;
    }
    
    .info-value {
        color: #666;
        flex: 1;
    }
    
    .status-badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }
    
    .status-ativo {
        background: #d4edda;
        color: #155724;
    }
    
    .status-inativo {
        background: #f8d7da;
        color: #721c24;
    }
</style>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 class="card-title" style="margin-bottom: 0;">🏢 Informações da Empresa</h1>
        @if(in_array($perfilUsuario, ['dono', 'administrador']))
            <a href="{{ route('painel.empresa.editar') }}" class="btn btn-primary">Editar Empresa</a>
        @endif
    </div>
    
    <div class="info-row">
        <div class="info-label">Nome:</div>
        <div class="info-value">{{ $empresa->nome }}</div>
    </div>
    
    <div class="info-row">
        <div class="info-label">Domínio:</div>
        <div class="info-value">{{ $empresa->dominio ?? 'Não definido' }}</div>
    </div>
    
    <div class="info-row">
        <div class="info-label">Status:</div>
        <div class="info-value">
            @if($empresa->ativo)
                <span class="status-badge status-ativo">Ativa</span>
            @else
                <span class="status-badge status-inativo">Inativa</span>
            @endif
        </div>
    </div>
</div>

@if($assinatura)
<div class="card">
    <h2 class="card-title">📋 Assinatura</h2>
    
    <div class="info-row">
        <div class="info-label">Plano:</div>
        <div class="info-value">{{ $assinatura->plano->nome }}</div>
    </div>
    
    <div class="info-row">
        <div class="info-label">Status:</div>
        <div class="info-value">
            @if($assinatura->status === 'ativa')
                <span class="status-badge status-ativo">Ativa</span>
            @else
                <span class="status-badge status-inativo">{{ ucfirst($assinatura->status) }}</span>
            @endif
        </div>
    </div>
    
    <div class="info-row">
        <div class="info-label">Data de Início:</div>
        <div class="info-value">{{ $assinatura->data_inicio->format('d/m/Y') }}</div>
    </div>
    
    @if($assinatura->data_fim)
    <div class="info-row">
        <div class="info-label">Data de Término:</div>
        <div class="info-value">{{ $assinatura->data_fim->format('d/m/Y') }}</div>
    </div>
    @endif
    
    <div class="info-row">
        <div class="info-label">Próximo Vencimento:</div>
        <div class="info-value">{{ $assinatura->proximo_vencimento?->format('d/m/Y') ?? 'Não definido' }}</div>
    </div>
</div>
@else
<div class="card">
    <h2 class="card-title">📋 Assinatura</h2>
    <p style="color: #999; text-align: center; padding: 40px 20px;">
        Nenhuma assinatura ativa encontrada.
    </p>
</div>
@endif
@endsection
