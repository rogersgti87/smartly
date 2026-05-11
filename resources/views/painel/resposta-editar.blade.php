@extends('painel.layout')

@section('title', 'Editar Resposta')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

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
    textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: border 0.3s;
    }
    
    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        border-color: #667eea;
    }
    
    textarea {
        min-height: 200px;
        resize: vertical;
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .checkbox-group input {
        width: auto;
    }
    
    .checkbox-group label {
        margin: 0;
        font-weight: normal;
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
    
    .btn-secondary {
        background: #e0e0e0;
        color: #333;
    }
    
    .btn-secondary:hover {
        background: #d0d0d0;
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
    
    #editor {
        min-height: 300px;
        background: white;
    }
    
    .ql-toolbar {
        border: 2px solid #e0e0e0 !important;
        border-top-left-radius: 8px !important;
        border-top-right-radius: 8px !important;
        background: #f8f9fa !important;
    }
    
    .ql-container {
        border: 2px solid #e0e0e0 !important;
        border-top: none !important;
        border-bottom-left-radius: 8px !important;
        border-bottom-right-radius: 8px !important;
        font-family: inherit !important;
    }
    
    .ql-editor {
        min-height: 300px !important;
        font-size: 14px !important;
    }
    
    .variables-section {
        margin-bottom: 15px;
    }
    
    .btn-variables {
        background: #3498db;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .btn-variables:hover {
        background: #2980b9;
    }
    
    .variables-dropdown {
        display: none;
        position: absolute;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        padding: 15px;
        margin-top: 5px;
        z-index: 1000;
        max-width: 400px;
    }
    
    .variables-dropdown.active {
        display: block;
    }
    
    .variables-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-top: 10px;
    }
    
    .variable-btn {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        text-align: left;
        transition: all 0.2s;
    }
    
    .variable-btn:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    
    .variable-btn code {
        display: block;
        font-weight: 600;
        margin-bottom: 2px;
    }
    
    .variable-btn small {
        color: #666;
        font-size: 11px;
    }
    
    .variable-btn:hover small {
        color: rgba(255, 255, 255, 0.9);
    }
</style>

<div class="card">
    <h1 class="card-title">Editar Resposta Rápida</h1>
    
    <form id="formEditarResposta" method="POST" action="{{ route('painel.respostas.atualizar', $resposta->id) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="titulo">Título *</label>
            <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $resposta->titulo) }}" required>
            <div class="help-text">Um nome descritivo para identificar esta resposta</div>
            @error('titulo')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="atalho">Atalho *</label>
            <input type="text" id="atalho" name="atalho" value="{{ old('atalho', $resposta->atalho) }}" required>
            <div class="help-text">Deve começar com / seguido de letras, números, _ ou - (ex: /obrigado)</div>
            @error('atalho')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="conteudo">Conteúdo *</label>
            
            <div class="variables-section">
                <button type="button" class="btn-variables" onclick="toggleVariables()">
                    + Inserir Variável
                </button>
                
                <div class="variables-dropdown" id="variablesDropdown">
                    <strong style="display: block; margin-bottom: 10px; color: #333;">Variáveis Disponíveis:</strong>
                    <div class="variables-grid">
                        <button type="button" class="variable-btn" onclick="insertVariable('{primeiro_nome}')">
                            <code>{primeiro_nome}</code>
                            <small>Primeiro nome</small>
                        </button>
                        <button type="button" class="variable-btn" onclick="insertVariable('{nome_completo}')">
                            <code>{nome_completo}</code>
                            <small>Nome completo</small>
                        </button>
                        <button type="button" class="variable-btn" onclick="insertVariable('{email}')">
                            <code>{email}</code>
                            <small>E-mail</small>
                        </button>
                        <button type="button" class="variable-btn" onclick="insertVariable('{empresa}')">
                            <code>{empresa}</code>
                            <small>Nome da empresa</small>
                        </button>
                        <button type="button" class="variable-btn" onclick="insertVariable('{data}')">
                            <code>{data}</code>
                            <small>Data atual</small>
                        </button>
                        <button type="button" class="variable-btn" onclick="insertVariable('{hora}')">
                            <code>{hora}</code>
                            <small>Hora atual</small>
                        </button>
                        <button type="button" class="variable-btn" onclick="insertVariable('{dia_semana}')">
                            <code>{dia_semana}</code>
                            <small>Dia da semana</small>
                        </button>
                        <button type="button" class="variable-btn" onclick="insertVariable('{telefone}')">
                            <code>{telefone}</code>
                            <small>Telefone</small>
                        </button>
                    </div>
                </div>
            </div>
            
            <div id="editor"></div>
            <textarea id="conteudo" name="conteudo" required style="display: none;">{{ old('conteudo', $resposta->conteudo) }}</textarea>
            <div class="help-text">Use o editor para formatar o texto. Clique em "Inserir Variável" para adicionar campos dinâmicos</div>
            @error('conteudo')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <div class="checkbox-group">
                <input type="checkbox" id="ativa" name="ativa" value="1" {{ old('ativa', $resposta->ativa) ? 'checked' : '' }}>
                <label for="ativa">Resposta ativa</label>
            </div>
            <div class="help-text">Desmarque para desativar esta resposta temporariamente</div>
        </div>
        
        <input type="hidden" name="e_html" value="1">
        
        <div class="form-actions">
            <button type="button" class="btn btn-primary" onclick="salvarResposta()">Atualizar Resposta</button>
            <a href="{{ route('painel.respostas') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    let quill;
    
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar Quill
        quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Digite ou formate sua resposta aqui...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'color': [] }, { 'background': [] }],
                    ['link'],
                    ['clean']
                ]
            }
        });
        
        // Carregar conteúdo existente
        const textareaConteudo = document.getElementById('conteudo');
        const oldContent = textareaConteudo.value;
        
        if (oldContent) {
            quill.root.innerHTML = oldContent;
        }
        
        // Fechar dropdown ao clicar fora
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('variablesDropdown');
            const button = document.querySelector('.btn-variables');
            
            if (!dropdown.contains(e.target) && e.target !== button) {
                dropdown.classList.remove('active');
            }
        });
    });
    
    function salvarResposta() {
        if (!quill) {
            console.error('❌ Editor não inicializado!');
            alert('Erro: Editor não está pronto. Aguarde um momento e tente novamente.');
            return;
        }
        
        const textareaConteudo = document.getElementById('conteudo');
        const conteudoHtml = quill.root.innerHTML;
        
        // Atualizar textarea
        textareaConteudo.value = conteudoHtml;
        
        // Submeter formulário CORRETO (não o formulário de logout!)
        const form = document.getElementById('formEditarResposta');
        form.submit();
    }
    
    function toggleVariables() {
        const dropdown = document.getElementById('variablesDropdown');
        dropdown.classList.toggle('active');
    }
    
    function insertVariable(variable) {
        const selection = quill.getSelection();
        const position = selection ? selection.index : quill.getLength();
        
        quill.insertText(position, variable);
        quill.setSelection(position + variable.length);
        
        // Fechar dropdown
        document.getElementById('variablesDropdown').classList.remove('active');
        
        // Focar no editor
        quill.focus();
    }
</script>
@endsection
