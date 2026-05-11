@extends('admin.layout')

@section('title', 'Novo Usuário')

@section('content')
<div class="page-header">
    <h1 class="page-title">Novo Usuário</h1>
    <p class="page-subtitle">Cadastrar um novo usuário no sistema</p>
</div>

<div class="card">
    <form action="{{ route('admin.usuarios.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Nome Completo *</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                class="form-control" 
                value="{{ old('name') }}" 
                required
            >
            @error('name')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">E-mail *</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="form-control" 
                value="{{ old('email') }}" 
                required
            >
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Senha *</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-control" 
                required
                placeholder="Mínimo 6 caracteres"
            >
            @error('password')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="empresa_id" class="form-label">Empresa *</label>
            <select id="empresa_id" name="empresa_id" class="form-control" required>
                <option value="">Selecione uma empresa</option>
                @foreach($empresas as $empresa)
                    <option value="{{ $empresa->id }}" {{ old('empresa_id') == $empresa->id ? 'selected' : '' }}>
                        {{ $empresa->nome }}
                    </option>
                @endforeach
            </select>
            @error('empresa_id')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="perfil" class="form-label">Perfil *</label>
            <select id="perfil" name="perfil" class="form-control" required>
                <option value="usuario" {{ old('perfil') == 'usuario' ? 'selected' : '' }}>Usuário</option>
                <option value="admin" {{ old('perfil') == 'admin' ? 'selected' : '' }}>Admin (Empresa)</option>
            </select>
            @error('perfil')
                <div class="error-msg">{{ $message }}</div>
            @enderror
            <small style="color: #666; font-size: 12px;">
                Admin da empresa pode gerenciar outros usuários da mesma empresa
            </small>
        </div>

        <div class="flex gap-10">
            <button type="submit" class="btn btn-primary">
                Salvar Usuário
            </button>
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
