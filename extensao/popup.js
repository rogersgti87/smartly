// URL da API vem do arquivo config.js
const API_BASE_URL = CONFIG.API_BASE_URL;

let respostasCache = [];
let quillEditor = null;

document.addEventListener('DOMContentLoaded', async () => {
    const statusElement = document.getElementById('status');
    const alertasElement = document.getElementById('alertas');
    
    // Áreas
    const areaLogin = document.getElementById('areaLogin');
    const areaConectado = document.getElementById('areaConectado');
    const areaGerenciar = document.getElementById('areaGerenciar');
    const areaFormulario = document.getElementById('areaFormulario');
    
    const userInfo = document.getElementById('userInfo');
    
    // Botões de navegação
    const inputEmail = document.getElementById('inputEmail');
    const inputSenha = document.getElementById('inputSenha');
    const btnLogin = document.getElementById('btnLogin');
    const btnSincronizar = document.getElementById('btnSincronizar');
    const btnSair = document.getElementById('btnSair');
    const btnGerenciar = document.getElementById('btnGerenciar');
    const btnVoltar = document.getElementById('btnVoltar');
    const btnNova = document.getElementById('btnNova');
    
    // Formulário
    const formResposta = document.getElementById('formResposta');
    const tituloFormulario = document.getElementById('tituloFormulario');
    const btnVariables = document.getElementById('btnVariables');
    const variablesDropdown = document.getElementById('variablesDropdown');
    const respostaId = document.getElementById('respostaId');
    const inputTitulo = document.getElementById('inputTitulo');
    const inputAtalho = document.getElementById('inputAtalho');
    const inputConteudo = document.getElementById('inputConteudo');
    const inputConteudoTexto = document.getElementById('inputConteudoTexto');
    const inputConteudoHTML = document.getElementById('inputConteudoHTML');
    const inputHtml = document.getElementById('inputHtml');
    const inputAtivo = document.getElementById('inputAtivo');
    const btnSalvar = document.getElementById('btnSalvar');
    const btnCancelar = document.getElementById('btnCancelar');
    const btnVoltarForm = document.getElementById('btnVoltarForm');
    
    
    const listaRespostas = document.getElementById('listaRespostas');

    function mostrarAlerta(mensagem, tipo = 'info') {
        alertasElement.innerHTML = `<div class="alert alert-${tipo}">${mensagem}</div>`;
        setTimeout(() => {
            alertasElement.innerHTML = '';
        }, 5000);
    }

    function mostrarTela(tela) {
        areaLogin.classList.add('hidden');
        areaConectado.classList.add('hidden');
        areaGerenciar.classList.add('hidden');
        areaFormulario.classList.add('hidden');
        
        if (tela === 'login') areaLogin.classList.remove('hidden');
        if (tela === 'conectado') areaConectado.classList.remove('hidden');
        if (tela === 'gerenciar') areaGerenciar.classList.remove('hidden');
        if (tela === 'formulario') areaFormulario.classList.remove('hidden');
    }

    async function verificarStatus() {
        const dados = await chrome.storage.local.get(['token', 'usuario', 'empresa']);
        
        if (dados.token && dados.usuario) {
            const nomeUsuario = dados.usuario.nome || dados.usuario.name || 'Usuário';
            const nomeEmpresa = dados.empresa?.nome || dados.empresa?.name || '';
            
            statusElement.textContent = `✅ Conectado`;
            statusElement.className = 'status conectado';
            
            userInfo.innerHTML = `
                <strong>${nomeUsuario}</strong>
                ${nomeEmpresa ? `<small>${nomeEmpresa}</small>` : ''}
            `;
            
            mostrarTela('conectado');
        } else {
            statusElement.textContent = '⚠️ Faça login';
            statusElement.className = 'status desconectado';
            mostrarTela('login');
        }
    }

    // Login
    btnLogin.addEventListener('click', async () => {
        const email = inputEmail.value.trim();
        const senha = inputSenha.value.trim();

        if (!email || !senha) {
            mostrarAlerta('Preencha e-mail e senha', 'error');
            return;
        }

        try {
            btnLogin.textContent = 'Entrando...';
            btnLogin.disabled = true;

            const response = await fetch(`${API_BASE_URL}/autenticacao/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: email,
                    password: senha
                })
            });

            const data = await response.json();

            if (response.ok && data.token) {
                await chrome.storage.local.set({
                    token: data.token,
                    usuario: data.usuario,
                    empresa: data.empresa,
                    empresaId: data.empresa?.id
                });

                mostrarAlerta('✅ Login realizado com sucesso!', 'success');
                inputSenha.value = '';
                
                setTimeout(sincronizarRespostas, 1000);
                
                verificarStatus();
            } else {
                mostrarAlerta(data.message || 'Erro ao fazer login', 'error');
            }
        } catch (error) {
            console.error('Erro ao fazer login:', error);
            mostrarAlerta('Erro de conexão. Verifique se o Laravel está rodando.', 'error');
        } finally {
            btnLogin.textContent = 'Entrar';
            btnLogin.disabled = false;
        }
    });

    inputSenha.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            btnLogin.click();
        }
    });

    // Sincronizar respostas
    async function sincronizarRespostas() {
        try {
            btnSincronizar.textContent = '🔄 Sincronizando...';
            btnSincronizar.disabled = true;

            const dados = await chrome.storage.local.get(['token']);
            
            if (!dados.token) {
                mostrarAlerta('Token não encontrado. Faça login novamente.', 'error');
                await chrome.storage.local.clear();
                verificarStatus();
                return;
            }

            const response = await fetch(`${API_BASE_URL}/respostas-rapidas`, {
                headers: {
                    'Authorization': `Bearer ${dados.token}`,
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                const data = await response.json();
                const respostas = data.respostas || data.data || [];
                
                await chrome.storage.local.set({ 
                    respostas: respostas,
                    ultimaSincronizacao: Date.now()
                });
                
                respostasCache = respostas;
                
                mostrarAlerta(`✅ ${respostas.length} respostas sincronizadas!`, 'success');
                btnSincronizar.textContent = '✅ Sincronizado!';
            } else if (response.status === 401) {
                mostrarAlerta('Sessão expirada. Faça login novamente.', 'error');
                await chrome.storage.local.clear();
                verificarStatus();
            } else {
                throw new Error('Erro ao sincronizar');
            }

            setTimeout(() => {
                btnSincronizar.textContent = '🔄 Sincronizar';
                btnSincronizar.disabled = false;
            }, 2000);
        } catch (error) {
            console.error('Erro ao sincronizar:', error);
            mostrarAlerta('Erro ao sincronizar respostas', 'error');
            btnSincronizar.textContent = '🔄 Sincronizar';
            btnSincronizar.disabled = false;
        }
    }

    btnSincronizar.addEventListener('click', sincronizarRespostas);

    // Gerenciar respostas
    btnGerenciar.addEventListener('click', async () => {
        mostrarTela('gerenciar');
        await carregarRespostas();
    });

    btnVoltar.addEventListener('click', () => {
        mostrarTela('conectado');
    });

    // Carregar e renderizar respostas
    async function carregarRespostas() {
        try {
            const dados = await chrome.storage.local.get(['token', 'respostas']);
            
            if (!dados.token) {
                mostrarAlerta('Sessão expirada. Faça login novamente.', 'error');
                await chrome.storage.local.clear();
                verificarStatus();
                return;
            }

            // Buscar da API
            const response = await fetch(`${API_BASE_URL}/respostas-rapidas`, {
                headers: {
                    'Authorization': `Bearer ${dados.token}`,
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                const data = await response.json();
                respostasCache = data.respostas || data.data || [];
                
                await chrome.storage.local.set({ 
                    respostas: respostasCache 
                });
                
                renderizarRespostas();
            } else if (response.status === 401) {
                mostrarAlerta('Sessão expirada. Faça login novamente.', 'error');
                await chrome.storage.local.clear();
                verificarStatus();
            } else {
                respostasCache = dados.respostas || [];
                renderizarRespostas();
            }
        } catch (error) {
            console.error('Erro ao carregar respostas:', error);
            const dados = await chrome.storage.local.get(['respostas']);
            respostasCache = dados.respostas || [];
            renderizarRespostas();
        }
    }

    function renderizarRespostas() {
        if (respostasCache.length === 0) {
            listaRespostas.innerHTML = `
                <div class="empty-state">
                    <div>📭</div>
                    <div>Nenhuma resposta cadastrada</div>
                </div>
            `;
            return;
        }

        listaRespostas.innerHTML = respostasCache.map(resposta => {
            const conteudoTruncado = (resposta.conteudo || '').substring(0, 100);
            const isHtml = resposta.e_html || resposta.eHtml || false;
            const isAtivo = resposta.ativo !== false;
            
            return `
                <div class="resposta-item" data-id="${resposta.id}">
                    <div class="resposta-header">
                        <div class="resposta-titulo">${resposta.titulo}</div>
                        <div class="resposta-atalho">${resposta.atalho}</div>
                    </div>
                    <div class="resposta-badges">
                        ${isHtml ? '<span class="badge badge-html">HTML</span>' : ''}
                        ${isAtivo ? '<span class="badge badge-ativo">Ativo</span>' : '<span class="badge badge-inativo">Inativo</span>'}
                    </div>
                    <div class="resposta-conteudo">${conteudoTruncado}${resposta.conteudo.length > 100 ? '...' : ''}</div>
                    <div class="resposta-acoes">
                        <button class="btn btn-primary btn-sm btn-editar" data-id="${resposta.id}">✏️ Editar</button>
                        <button class="btn btn-danger btn-sm btn-excluir" data-id="${resposta.id}">🗑️ Excluir</button>
                    </div>
                </div>
            `;
        }).join('');

        // Adicionar event listeners
        document.querySelectorAll('.btn-editar').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const id = parseInt(e.currentTarget.dataset.id);
                editarResposta(id);
            });
        });

        document.querySelectorAll('.btn-excluir').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const id = parseInt(e.currentTarget.dataset.id);
                excluirResposta(id);
            });
        });
    }

    // Inicializar Quill Editor
    function inicializarQuill() {
        if (quillEditor) {
            return quillEditor;
        }
        
        const editorElement = document.getElementById('editorQuill');
        if (!editorElement) {
            console.error('Elemento #editorQuill não encontrado!');
            return null;
        }
        
        
        try {
            quillEditor = new Quill('#editorQuill', {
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
            return quillEditor;
        } catch (error) {
            console.error('❌ Erro ao inicializar Quill:', error);
            return null;
        }
    }

    // Botão de variáveis
    if (btnVariables) {
        btnVariables.addEventListener('click', () => {
            if (variablesDropdown) {
                variablesDropdown.classList.toggle('active');
            }
        });
    }

    // Inserir variável no editor
    document.querySelectorAll('.variable-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const variable = e.currentTarget.dataset.variable;
            if (quillEditor && variable) {
                const selection = quillEditor.getSelection();
                const position = selection ? selection.index : quillEditor.getLength();
                
                quillEditor.insertText(position, variable);
                quillEditor.setSelection(position + variable.length);
                
                // Fechar dropdown
                if (variablesDropdown) {
                    variablesDropdown.classList.remove('active');
                }
                
                // Focar no editor
                quillEditor.focus();
            }
        });
    });

    // Fechar dropdown ao clicar fora
    document.addEventListener('click', (e) => {
        if (variablesDropdown && btnVariables) {
            if (!variablesDropdown.contains(e.target) && e.target !== btnVariables) {
                variablesDropdown.classList.remove('active');
            }
        }
    });


    // Nova resposta
    btnNova.addEventListener('click', () => {
        
        tituloFormulario.textContent = 'Nova Resposta';
        formResposta.reset();
        respostaId.value = '';
        inputAtivo.checked = true;
        
        mostrarTela('formulario');
        
        // Aguardar um momento antes de inicializar Quill
        setTimeout(() => {
            const editor = inicializarQuill();
            if (editor) {
                editor.setText('');
            }
        }, 150);
    });

    // Editar resposta
    function editarResposta(id) {
        
        const resposta = respostasCache.find(r => r.id === id);
        if (!resposta) {
            console.error('Resposta não encontrada:', id);
            return;
        }


        tituloFormulario.textContent = 'Editar Resposta';
        respostaId.value = resposta.id;
        inputTitulo.value = resposta.titulo;
        inputAtalho.value = resposta.atalho;
        inputAtivo.checked = resposta.ativo !== false;
        
        const conteudo = resposta.conteudo || '';
        
        mostrarTela('formulario');
        
        // Aguardar um momento antes de manipular o Quill
        setTimeout(() => {
            const editor = inicializarQuill();
            
            if (editor) {
                // Carregar conteúdo (HTML ou texto)
                editor.root.innerHTML = conteudo;
            }
        }, 150);
    }

    // Obter conteúdo do editor
    function obterConteudoEditor() {
        if (!quillEditor) {
            console.error('Editor Quill não inicializado');
            return { conteudo: '', e_html: true };
        }
        
        const html = quillEditor.root.innerHTML;
        
        return {
            conteudo: html,
            e_html: true
        };
    }

    // Salvar resposta
    formResposta.addEventListener('submit', async (e) => {
        e.preventDefault();

        const id = respostaId.value;
        const editorData = obterConteudoEditor();
        
        const dados = {
            titulo: inputTitulo.value.trim(),
            atalho: inputAtalho.value.trim(),
            conteudo: editorData.conteudo,
            e_html: editorData.e_html,
            ativo: inputAtivo.checked
        };

        if (!dados.titulo || !dados.atalho || !dados.conteudo) {
            mostrarAlerta('Preencha todos os campos obrigatórios', 'error');
            return;
        }

        try {
            btnSalvar.textContent = 'Salvando...';
            btnSalvar.disabled = true;

            const storage = await chrome.storage.local.get(['token']);
            
            if (!storage.token) {
                mostrarAlerta('Sessão expirada. Faça login novamente.', 'error');
                await chrome.storage.local.clear();
                verificarStatus();
                return;
            }

            const url = id 
                ? `${API_BASE_URL}/respostas-rapidas/${id}`
                : `${API_BASE_URL}/respostas-rapidas`;
            
            const method = id ? 'PUT' : 'POST';

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Authorization': `Bearer ${storage.token}`,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(dados)
            });

            const data = await response.json();

            if (response.ok) {
                mostrarAlerta(`✅ Resposta ${id ? 'atualizada' : 'criada'} com sucesso!`, 'success');
                await carregarRespostas();
                await sincronizarRespostas();
                mostrarTela('gerenciar');
            } else {
                mostrarAlerta(data.message || 'Erro ao salvar resposta', 'error');
            }
        } catch (error) {
            console.error('Erro ao salvar resposta:', error);
            mostrarAlerta('Erro de conexão ao salvar resposta', 'error');
        } finally {
            btnSalvar.textContent = 'Salvar';
            btnSalvar.disabled = false;
        }
    });

    // Cancelar formulário
    btnCancelar.addEventListener('click', () => {
        mostrarTela('gerenciar');
    });

    btnVoltarForm.addEventListener('click', () => {
        mostrarTela('gerenciar');
    });

    // Excluir resposta
    async function excluirResposta(id) {
        const resposta = respostasCache.find(r => r.id === id);
        if (!resposta) return;

        if (!confirm(`Deseja realmente excluir a resposta "${resposta.titulo}"?`)) {
            return;
        }

        try {
            const storage = await chrome.storage.local.get(['token']);
            
            if (!storage.token) {
                mostrarAlerta('Sessão expirada. Faça login novamente.', 'error');
                await chrome.storage.local.clear();
                verificarStatus();
                return;
            }

            const response = await fetch(`${API_BASE_URL}/respostas-rapidas/${id}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': `Bearer ${storage.token}`,
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                mostrarAlerta('✅ Resposta excluída com sucesso!', 'success');
                await carregarRespostas();
                await sincronizarRespostas();
            } else {
                const data = await response.json();
                mostrarAlerta(data.message || 'Erro ao excluir resposta', 'error');
            }
        } catch (error) {
            console.error('Erro ao excluir resposta:', error);
            mostrarAlerta('Erro de conexão ao excluir resposta', 'error');
        }
    }

    // Sair
    btnSair.addEventListener('click', async () => {
        if (confirm('Deseja realmente sair?')) {
            try {
                const dados = await chrome.storage.local.get(['token']);
                
                if (dados.token) {
                    try {
                        await fetch(`${API_BASE_URL}/autenticacao/sair`, {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${dados.token}`,
                                'Accept': 'application/json'
                            }
                        });
                    } catch (e) {
                        // Ignorar erro de logout na API
                    }
                }
                
                await chrome.storage.local.clear();
                mostrarAlerta('Logout realizado com sucesso', 'success');
                verificarStatus();
            } catch (error) {
                console.error('Erro ao sair:', error);
            }
        }
    });

    // Verificar status inicial
    verificarStatus();
});
