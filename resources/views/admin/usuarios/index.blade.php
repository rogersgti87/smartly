@extends('admin.layout')

@section('title', 'Usuários')

@section('content')
<div class="page-header flex justify-between align-center">
    <div>
        <h1 class="page-title">Usuários</h1>
        <p class="page-subtitle">Gerenciar usuários cadastrados</p>
    </div>
    <div>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">
            + Novo Usuário
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-20">
    <form action="{{ route('admin.usuarios.index') }}" method="GET" class="flex gap-10 align-center">
        <div style="flex: 1;">
            <input 
                type="text" 
                name="busca" 
                class="form-control" 
                placeholder="Buscar por nome ou e-mail..."
                value="{{ request('busca') }}"
            >
        </div>
        <div>
            <select name="empresa_id" class="form-control">
                <option value="">Todas as empresas</option>
                @foreach($empresas as $emp)
                    <option value="{{ $emp->id }}" {{ request('empresa_id') == $emp->id ? 'selected' : '' }}>
                        {{ $emp->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
        @if(request()->hasAny(['busca', 'empresa_id']))
            <div>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        @endif
    </form>
</div>

<!-- Lista de Usuários -->
<div class="card">
    @if($usuarios->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Empresas</th>
                    <th>Cadastro</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                <tr>
                    <td>#{{ $usuario->id }}</td>
                    <td><strong>{{ $usuario->name }}</strong></td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        @foreach($usuario->usuariosEmpresas as $ue)
                            <span class="badge badge-success">{{ $ue->empresa->nome }}</span>
                        @endforeach
                    </td>
                    <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <div class="flex gap-10 justify-center">
                            <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-primary btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST" 
                                  onsubmit="return confirm('Deseja realmente excluir este usuário?');" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Excluir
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
            {{ $usuarios->links('pagination::simple-default') }}
        </div>
    @else
        <p style="color: #999; text-align: center; padding: 40px;">
            Nenhum usuário encontrado.
        </p>
    @endif
</div>
@endsection
