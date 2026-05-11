@extends('admin.layout')

@section('title', 'Editar Empresa')

@section('content')
<div class="page-header">
    <h1 class="page-title">Editar Empresa</h1>
    <p class="page-subtitle">{{ $empresa->nome }}</p>
</div>

<div class="card mb-30">
    <form action="{{ route('admin.empresas.update', $empresa) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nome" class="form-label">Nome da Empresa *</label>
            <input 
                type="text" 
                id="nome" 
                name="nome" 
                class="form-control" 
                value="{{ old('nome', $empresa->nome) }}" 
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
                value="{{ old('cnpj', $empresa->cnpj) }}"
            >
            @error('cnpj')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="ativo" value="1" {{ $empresa->ativo ? 'checked' : '' }}>
                Empresa ativa
            </label>
        </div>

        <div class="flex gap-10">
            <button type="submit" class="btn btn-primary">
                Atualizar Empresa
            </button>
            <a href="{{ route('admin.empresas.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>
    </form>
</div>

<!-- Informações Adicionais -->
<div class="card mb-30">
    <div class="card-title">Assinatura Atual</div>
    @if($empresa->assinaturaAtiva)
        <p><strong>Plano:</strong> {{ $empresa->assinaturaAtiva->plano->nome }}</p>
        <p><strong>Valor:</strong> R$ {{ number_format($empresa->assinaturaAtiva->plano->preco_mensal, 2, ',', '.') }}/mês</p>
        <p><strong>Status:</strong> 
            <span class="badge {{ $empresa->assinaturaAtiva->ativo ? 'badge-success' : 'badge-danger' }}">
                {{ $empresa->assinaturaAtiva->ativo ? 'Ativa' : 'Inativa' }}
            </span>
        </p>
        <p><strong>Próximo vencimento:</strong> {{ $empresa->assinaturaAtiva->proximo_vencimento->format('d/m/Y') }}</p>
    @else
        <p style="color: #999;">Nenhuma assinatura ativa.</p>
    @endif
</div>

<!-- Usuários da Empresa -->
<div class="card">
    <div class="card-title">Usuários ({{ $empresa->usuarios->count() }})</div>
    
    @if($empresa->usuarios->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Perfil</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($empresa->usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->pivot->perfil }}</td>
                    <td>
                        <span class="badge {{ $usuario->pivot->ativo ? 'badge-success' : 'badge-danger' }}">
                            {{ $usuario->pivot->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #999; text-align: center; padding: 20px;">
            Nenhum usuário vinculado a esta empresa.
        </p>
    @endif
</div>
@endsection
