@extends('painel.layout')

@section('title', 'Meu Perfil')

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
    
    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: border 0.3s;
    }
    
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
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
    
    .section-divider {
        border-top: 2px solid #e0e0e0;
        margin: 40px 0 30px;
        padding-top: 30px;
    }
</style>

<div class="card">
    <h1 class="card-title">👤 Meu Perfil</h1>
    
    <form method="POST" action="{{ route('painel.perfil.atualizar') }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nome Completo *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="section-divider">
            <h3 style="font-size: 18px; color: #333; margin-bottom: 15px;">Alterar Senha</h3>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Deixe em branco se não deseja alterar a senha</p>
        </div>
        
        <div class="form-group">
            <label for="password">Nova Senha</label>
            <input type="password" id="password" name="password" minlength="6">
            <div class="help-text">Mínimo de 6 caracteres</div>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password_confirmation">Confirmar Nova Senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="6">
            @error('password_confirmation')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </div>
    </form>
</div>
@endsection
