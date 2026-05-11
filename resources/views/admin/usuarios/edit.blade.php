@extends('admin.layout')

@section('title', 'Editar Usuário')

@section('content')
<div class="page-header">
    <h1 class="page-title">Editar Usuário</h1>
    <p class="page-subtitle">{{ $usuario->name }}</p>
</div>

<div class="card">
    <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name" class="form-label">Nome Completo *</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                class="form-control" 
                value="{{ old('name', $usuario->name) }}" 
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
                value="{{ old('email', $usuario->email) }}" 
                required
            >
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Nova Senha</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-control"
                placeholder="Deixe em branco para não alterar"
            >
            @error('password')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex gap-10">
            <button type="submit" class="btn btn-primary">
                Atualizar Usuário
            </button>
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>
    </form>
</div>

<!-- Empresas do Usuário -->
<div class="card" style="margin-top: 20px;">
    <div class="card-title">Empresas Vinculadas</div>
    
    @if($usuario->usuariosEmpresas->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th>Perfil</th>
                    <th>Status</th>
                    <th>Desde</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuario->usuariosEmpresas as $ue)
                <tr>
                    <td>{{ $ue->empresa->nome }}</td>
                    <td><span class="badge badge-success">{{ $ue->perfil }}</span></td>
                    <td>
                        <span class="badge {{ $ue->ativo ? 'badge-success' : 'badge-danger' }}">
                            {{ $ue->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                    <td>{{ $ue->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #999; text-align: center; padding: 20px;">
            Usuário não está vinculado a nenhuma empresa.
        </p>
    @endif
</div>
@endsection
