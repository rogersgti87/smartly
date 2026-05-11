@extends('painel.layout')

@section('title', 'Editar Empresa')

@section('content')
<style>
    .form-group {
        margin-bottom: 20px;
    }
    
    label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    
    input[type="text"] {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: border 0.3s;
    }
    
    input[type="text"]:focus {
        outline: none;
        border-color: #667eea;
    }
    
    .error {
        color: #e74c3c;
        font-size: 13px;
        margin-top: 5px;
    }
    
    .btn {
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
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
    
    .btn-secondary {
        background: #e0e0e0;
        color: #333;
    }
    
    .btn-secondary:hover {
        background: #d0d0d0;
    }
    
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }
    
    .help-text {
        color: #666;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="card">
    <h1 class="card-title">Editar Empresa</h1>
    
    <form method="POST" action="{{ route('painel.empresa.atualizar') }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nome">Nome da Empresa *</label>
            <input type="text" id="nome" name="nome" value="{{ old('nome', $empresa->nome) }}" required>
            @error('nome')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="dominio">Domínio</label>
            <input type="text" id="dominio" name="dominio" value="{{ old('dominio', $empresa->dominio) }}" placeholder="exemplo.com.br">
            <div class="help-text">Opcional: domínio da empresa para validações</div>
            @error('dominio')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            <a href="{{ route('painel.empresa') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
