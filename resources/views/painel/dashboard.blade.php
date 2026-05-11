@extends('painel.layout')

@section('title', 'Dashboard')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .stat-label {
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 8px;
    }
    
    .stat-value {
        font-size: 36px;
        font-weight: 700;
    }
    
    .welcome-text {
        font-size: 28px;
        color: #333;
        margin-bottom: 10px;
    }
    
    .welcome-subtitle {
        color: #666;
        margin-bottom: 30px;
    }
    
    .quick-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .quick-link {
        display: block;
        padding: 20px;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        text-decoration: none;
        color: #333;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s;
    }
    
    .quick-link:hover {
        border-color: #667eea;
        color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }
</style>

<div class="card">
    <h1 class="welcome-text">Olá, {{ $user->name }}! 👋</h1>
    <p class="welcome-subtitle">Empresa: <strong>{{ $empresa->nome }}</strong></p>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total de Respostas</div>
            <div class="stat-value">{{ $stats['total_respostas'] }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Respostas Ativas</div>
            <div class="stat-value">{{ $stats['respostas_ativas'] }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Compartilhadas</div>
            <div class="stat-value">{{ $stats['respostas_compartilhadas'] }}</div>
        </div>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Acesso Rápido</h2>
    
    <div class="quick-links">
        <a href="{{ route('painel.respostas') }}" class="quick-link">
            📝 Minhas Respostas
        </a>
        <a href="{{ route('painel.empresa') }}" class="quick-link">
            🏢 Minha Empresa
        </a>
    </div>
</div>

<div class="card">
    <h2 class="card-title">Como Usar</h2>
    <ol style="line-height: 2; color: #666;">
        <li>Instale a extensão do Chrome</li>
        <li>Faça login na extensão com seu e-mail e senha</li>
        <li>Crie suas respostas rápidas aqui no painel</li>
        <li>Use <code style="background: #f5f5f5; padding: 2px 6px; border-radius: 4px;">Ctrl + Espaço</code> no Gmail para inserir respostas</li>
    </ol>
</div>
@endsection
