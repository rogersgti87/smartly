@extends('painel.layout')

@section('title', 'Sem Empresa')

@section('content')
<div class="card" style="text-align: center; padding: 60px 20px;">
    <div style="font-size: 64px; margin-bottom: 20px;">⚠️</div>
    <h1 style="font-size: 24px; color: #333; margin-bottom: 15px;">Você não está vinculado a nenhuma empresa</h1>
    <p style="color: #666; margin-bottom: 30px;">
        Entre em contato com o administrador do sistema para vincular sua conta a uma empresa.
    </p>
    
    <form method="POST" action="{{ route('painel.logout') }}">
        @csrf
        <button type="submit" style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer;">
            Sair
        </button>
    </form>
</div>
@endsection
