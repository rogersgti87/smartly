@extends('admin.layout')

@section('title', 'Empresas')

@section('content')
<div class="page-header flex justify-between align-center">
    <div>
        <h1 class="page-title">Empresas</h1>
        <p class="page-subtitle">Gerenciar empresas cadastradas</p>
    </div>
    <div>
        <a href="{{ route('admin.empresas.create') }}" class="btn btn-primary">
            + Nova Empresa
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-20">
    <form action="{{ route('admin.empresas.index') }}" method="GET" class="flex gap-10 align-center">
        <div style="flex: 1;">
            <input 
                type="text" 
                name="busca" 
                class="form-control" 
                placeholder="Buscar por nome ou CNPJ..."
                value="{{ request('busca') }}"
            >
        </div>
        <div>
            <select name="status" class="form-control">
                <option value="">Todos os status</option>
                <option value="ativo" {{ request('status') == 'ativo' ? 'selected' : '' }}>Ativas</option>
                <option value="inativo" {{ request('status') == 'inativo' ? 'selected' : '' }}>Inativas</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
        @if(request()->hasAny(['busca', 'status']))
            <div>
                <a href="{{ route('admin.empresas.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        @endif
    </form>
</div>

<!-- Lista de Empresas -->
<div class="card">
    @if($empresas->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CNPJ</th>
                    <th>Plano</th>
                    <th>Usuários</th>
                    <th>Status</th>
                    <th>Cadastro</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($empresas as $empresa)
                <tr>
                    <td>#{{ $empresa->id }}</td>
                    <td><strong>{{ $empresa->nome }}</strong></td>
                    <td>{{ $empresa->cnpj ?? '-' }}</td>
                    <td>{{ $empresa->assinaturaAtiva->plano->nome ?? 'Sem plano' }}</td>
                    <td>{{ $empresa->usuarios->count() }}</td>
                    <td>
                        <span class="badge {{ $empresa->ativo ? 'badge-success' : 'badge-danger' }}">
                            {{ $empresa->ativo ? 'Ativa' : 'Inativa' }}
                        </span>
                    </td>
                    <td>{{ $empresa->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <div class="flex gap-10 justify-center">
                            <a href="{{ route('admin.empresas.edit', $empresa) }}" class="btn btn-primary btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('admin.empresas.toggle', $empresa) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn {{ $empresa->ativo ? 'btn-danger' : 'btn-success' }} btn-sm">
                                    {{ $empresa->ativo ? 'Desativar' : 'Ativar' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Paginação -->
        <div style="margin-top: 20px; text-align: center;">
            {{ $empresas->links('pagination::simple-default') }}
        </div>
    @else
        <p style="color: #999; text-align: center; padding: 40px;">
            Nenhuma empresa encontrada.
        </p>
    @endif
</div>
@endsection
