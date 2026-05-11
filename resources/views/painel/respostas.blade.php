@extends('painel.layout')

@section('title', 'Minhas Respostas')

@section('content')
<style>
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
    }
    
    th {
        background: #f5f7fa;
        font-weight: 600;
        color: #333;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-success {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }
    
    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    
    .no-data-icon {
        font-size: 64px;
        margin-bottom: 20px;
    }
    
    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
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
    
    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
    }
    
    .btn-edit {
        background: #3498db;
        color: white;
    }
    
    .btn-edit:hover {
        background: #2980b9;
    }
    
    .btn-delete {
        background: #e74c3c;
        color: white;
    }
    
    .btn-delete:hover {
        background: #c0392b;
    }
    
    .actions {
        display: flex;
        gap: 8px;
    }
</style>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 class="card-title" style="margin-bottom: 0;">Minhas Respostas Rápidas</h1>
        <a href="{{ route('painel.respostas.criar') }}" class="btn btn-primary">+ Nova Resposta</a>
    </div>
    
    @if($respostas->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Atalho</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th style="width: 180px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($respostas as $resposta)
                    <tr>
                        <td>{{ $resposta->titulo }}</td>
                        <td><code style="background: #f5f5f5; padding: 2px 6px; border-radius: 4px;">{{ $resposta->atalho }}</code></td>
                        <td>
                            @if($resposta->e_html)
                                <span style="color: #667eea;">HTML</span>
                            @else
                                <span style="color: #666;">Texto</span>
                            @endif
                        </td>
                        <td>
                            @if($resposta->ativa)
                                <span class="badge badge-success">Ativa</span>
                            @else
                                <span class="badge badge-danger">Inativa</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('painel.respostas.editar', $resposta->id) }}" class="btn btn-edit btn-sm">Editar</a>
                                <form method="POST" action="{{ route('painel.respostas.excluir', $resposta->id) }}" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta resposta?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete btn-sm">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <div class="no-data-icon">📝</div>
            <p>Você ainda não tem respostas rápidas cadastradas.</p>
            <p style="margin-top: 10px; color: #666;">Clique em "Nova Resposta" para criar sua primeira resposta!</p>
        </div>
    @endif
</div>

@endsection
