@extends('admin.layout')

@section('title', 'Nova Empresa')

@section('content')
<div class="page-header">
    <h1 class="page-title">Nova Empresa</h1>
    <p class="page-subtitle">Cadastrar uma nova empresa no sistema</p>
</div>

<div class="card">
    <form action="{{ route('admin.empresas.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nome" class="form-label">Nome da Empresa *</label>
            <input 
                type="text" 
                id="nome" 
                name="nome" 
                class="form-control" 
                value="{{ old('nome') }}" 
                required
            >
            @error('nome')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="cnpj" class="form-label">CNPJ</label>
            <input 
                type="text" 
                id="cnpj" 
                name="cnpj" 
                class="form-control" 
                value="{{ old('cnpj') }}" 
                placeholder="00.000.000/0000-00"
            >
            @error('cnpj')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="plano_id" class="form-label">Plano Inicial *</label>
            <select id="plano_id" name="plano_id" class="form-control" required>
                <option value="">Selecione um plano</option>
                @foreach($planos as $plano)
                    <option value="{{ $plano->id }}" {{ old('plano_id') == $plano->id ? 'selected' : '' }}>
                        {{ $plano->nome }} - R$ {{ number_format($plano->preco_mensal, 2, ',', '.') }}/mês
                    </option>
                @endforeach
            </select>
            @error('plano_id')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex gap-10">
            <button type="submit" class="btn btn-primary">
                Salvar Empresa
            </button>
            <a href="{{ route('admin.empresas.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
