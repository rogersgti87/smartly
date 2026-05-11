@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Visão geral do sistema</p>
</div>

<!-- Estatísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_empresas'] }}</div>
        <div class="stat-label">Total de Empresas</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['empresas_ativas'] }}</div>
        <div class="stat-label">Empresas Ativas</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_usuarios'] }}</div>
        <div class="stat-label">Total de Usuários</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_assinaturas'] }}</div>
        <div class="stat-label">Assinaturas Ativas</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['total_respostas'] }}</div>
        <div class="stat-label">Respostas Cadastradas</div>
    </div>
</div>

<!-- Empresas Recentes -->
<div class="card mb-30">
    <div class="card-title">Empresas Recentes</div>
    
    @if($empresasRecentes->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th>CNPJ</th>
                    <th>Plano</th>
                    <th>Status</th>
                    <th>Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($empresasRecentes as $empresa)
                <tr>
                    <td>{{ $empresa->nome }}</td>
                    <td>{{ $empresa->cnpj ?? '-' }}</td>
                    <td>{{ $empresa->assinaturaAtiva->plano->nome ?? 'Sem plano' }}</td>
                    <td>
                        <span class="badge {{ $empresa->ativo ? 'badge-success' : 'badge-danger' }}">
                            {{ $empresa->ativo ? 'Ativa' : 'Inativa' }}
                        </span>
                    </td>
                    <td>{{ $empresa->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.empresas.edit', $empresa) }}" class="btn btn-primary btn-sm">
                            Editar
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #999; text-align: center; padding: 20px;">
            Nenhuma empresa cadastrada ainda.
        </p>
    @endif
    
    <div style="text-align: right; margin-top: 15px;">
        <a href="{{ route('admin.empresas.index') }}" class="btn btn-secondary btn-sm">
            Ver todas →
        </a>
    </div>
</div>

<!-- Usuários Recentes -->
<div class="card">
    <div class="card-title">Usuários Recentes</div>
    
    @if($usuariosRecentes->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Empresas</th>
                    <th>Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuariosRecentes as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->usuariosEmpresas->count() }}</td>
                    <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-primary btn-sm">
                            Editar
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #999; text-align: center; padding: 20px;">
            Nenhum usuário cadastrado ainda.
        </p>
    @endif
    
    <div style="text-align: right; margin-top: 15px;">
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary btn-sm">
            Ver todos →
        </a>
    </div>
</div>
@endsection
