// console.log('🚀 Smartly Content Script carregado v2.0');

let menuDropdown = null;
let respostasCache = [];
let respostaSelecionada = 0;

// Carregar respostas do storage
async function carregarRespostasDoStorage() {
    try {
        const dados = await chrome.storage.local.get(['respostas', 'token']);
        
        // console.log('📦 Dados do storage:', dados);
        
        if (!dados.token) {
            console.warn('⚠️ Token não encontrado');
            return [];
        }
        
        if (dados.respostas && Array.isArray(dados.respostas)) {
            respostasCache = dados.respostas;
            // console.log(`✅ ${respostasCache.length} respostas carregadas:`, respostasCache);
            return respostasCache;
        }
        
        console.warn('⚠️ Nenhuma resposta encontrada no storage');
        return [];
    } catch (error) {
        console.error('❌ Erro ao carregar respostas:', error);
        return [];
    }
}

// Obter editor do Gmail/Webmail
function obterEditor() {
    const seletores = [
        // Gmail
        'div[contenteditable="true"][aria-label*="corpo"]',
        'div[contenteditable="true"][aria-label*="Corpo"]',
        'div[contenteditable="true"][role="textbox"]',
        'div.Am.Al.editable',
        // Outlook
        'div[contenteditable="true"][aria-label*="Corpo"]',
        // Genérico
        'textarea',
        '[contenteditable="true"]'
    ];

    for (const seletor of seletores) {
        const elementos = document.querySelectorAll(seletor);
        for (const elemento of elementos) {
            if (elemento.isContentEditable || elemento.tagName === 'TEXTAREA') {
                return elemento;
            }
        }
    }

    console.warn('⚠️ Editor não encontrado');
    return null;
}

// Criar menu dropdown
function criarMenuDropdown(x, y) {
    
    fecharMenuDropdown();
    
    if (respostasCache.length === 0) {
        alert('⚠️ Nenhuma resposta disponível.\n\n1. Configure o token na extensão\n2. Clique em "Sincronizar Dados"\n3. Tente novamente');
        return;
    }

    menuDropdown = document.createElement('div');
    menuDropdown.id = 'smartly-menu-dropdown';
    menuDropdown.style.position = 'absolute';
    menuDropdown.style.left = x + 'px';
    menuDropdown.style.top = y + 'px';
    menuDropdown.style.zIndex = '9999999';
    
    respostasCache.forEach((resposta, index) => {
        const item = document.createElement('div');
        item.className = 'smartly-dropdown-item';
        if (index === 0) {
            item.classList.add('smartly-dropdown-item-selecionado');
        }
        
        item.innerHTML = `
            <div class="smartly-dropdown-titulo">${resposta.titulo}</div>
            <div class="smartly-dropdown-atalho">${resposta.atalho}</div>
        `;
        
        item.addEventListener('click', () => {
            inserirResposta(resposta);
            fecharMenuDropdown();
        });
        
        menuDropdown.appendChild(item);
    });
    
    document.body.appendChild(menuDropdown);
}

function fecharMenuDropdown() {
    if (menuDropdown) {
        menuDropdown.remove();
        menuDropdown = null;
        respostaSelecionada = 0;
    }
}

function navegarMenuDropdown(direcao) {
    if (!menuDropdown) return;
    
    const itens = menuDropdown.querySelectorAll('.smartly-dropdown-item');
    if (itens.length === 0) return;
    
    itens[respostaSelecionada].classList.remove('smartly-dropdown-item-selecionado');
    
    if (direcao === 'cima') {
        respostaSelecionada = (respostaSelecionada - 1 + itens.length) % itens.length;
    } else {
        respostaSelecionada = (respostaSelecionada + 1) % itens.length;
    }
    
    itens[respostaSelecionada].classList.add('smartly-dropdown-item-selecionado');
    itens[respostaSelecionada].scrollIntoView({ block: 'nearest' });
    
}

// Inserir resposta no editor
function inserirResposta(resposta) {
    
    const editor = obterEditor();
    if (!editor) {
        alert('⚠️ Editor não encontrado.\n\nAbra uma janela de composição de e-mail primeiro.');
        return;
    }

    let conteudo = resposta.conteudo;
    const isHtml = resposta.e_html || resposta.eHtml || false;

    // Substituir variáveis no conteúdo
    conteudo = substituirVariaveis(conteudo, {
        nome: '',
        email: '',
        empresa: '',
        telefone: ''
    });


    try {
        if (editor.tagName === 'TEXTAREA') {
            // Textarea - apenas texto simples
            const posicao = editor.selectionStart || 0;
            const antes = editor.value.substring(0, posicao);
            const depois = editor.value.substring(posicao);
            editor.value = antes + conteudo + depois;
            editor.selectionStart = editor.selectionEnd = posicao + conteudo.length;
        } else {
            // ContentEditable - suporta HTML
            editor.focus();
            
            if (isHtml) {
                // Tentar execCommand primeiro (melhor compatibilidade)
                const comandoFuncionou = document.execCommand('insertHTML', false, conteudo);
                
                if (comandoFuncionou) {
                } else {
                    
                    // Método alternativo: inserir via range
                    const selection = window.getSelection();
                    let range;
                    
                    if (selection.rangeCount > 0) {
                        range = selection.getRangeAt(0);
                    } else {
                        range = document.createRange();
                        range.selectNodeContents(editor);
                        range.collapse(false);
                    }
                    
                    range.deleteContents();
                    
                    // Criar elementos a partir do HTML
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = conteudo;
                    
                    const fragment = document.createDocumentFragment();
                    while (tempDiv.firstChild) {
                        fragment.appendChild(tempDiv.firstChild);
                    }
                    
                    range.insertNode(fragment);
                    range.collapse(false);
                    selection.removeAllRanges();
                    selection.addRange(range);
                    
                }
            } else {
                // Inserir como texto simples
                const selection = window.getSelection();
                let range;
                
                if (selection.rangeCount > 0) {
                    range = selection.getRangeAt(0);
                } else {
                    range = document.createRange();
                    range.selectNodeContents(editor);
                    range.collapse(false);
                }
                
                range.deleteContents();
                
                const linhas = conteudo.split('\n');
                const fragment = document.createDocumentFragment();
                
                linhas.forEach((linha, index) => {
                    fragment.appendChild(document.createTextNode(linha));
                    if (index < linhas.length - 1) {
                        fragment.appendChild(document.createElement('br'));
                    }
                });

                range.insertNode(fragment);
                range.collapse(false);
                selection.removeAllRanges();
                selection.addRange(range);
                
            }
        }

        editor.dispatchEvent(new Event('input', { bubbles: true }));
        editor.dispatchEvent(new Event('change', { bubbles: true }));
        
    } catch (error) {
        console.error('❌ Erro ao inserir:', error);
        alert('Erro ao inserir resposta: ' + error.message);
    }
}

// Detectar Ctrl+Espaço
function detectarCtrlEspaco(e) {
    // console.log('⌨️ Tecla pressionada:', {
    //     key: e.key,
    //     code: e.code,
    //     ctrl: e.ctrlKey,
    //     shift: e.shiftKey,
    //     alt: e.altKey
    // });
    
    // Ctrl + Espaço
    if (e.ctrlKey && e.code === 'Space') {
        e.preventDefault();
        e.stopPropagation();
        
        const editor = obterEditor();
        if (!editor) {
            alert('⚠️ Clique no corpo do e-mail primeiro');
            return;
        }

        if (menuDropdown) {
            fecharMenuDropdown();
        } else {
            // Posição do cursor
            let x = 100, y = 100;
            
            try {
                const selection = window.getSelection();
                if (selection.rangeCount > 0) {
                    const range = selection.getRangeAt(0);
                    const rect = range.getBoundingClientRect();
                    
                    // Se conseguiu pegar a posição do cursor
                    if (rect.left > 0 && rect.top > 0) {
                        x = rect.left + window.scrollX;
                        y = rect.bottom + window.scrollY + 5;
                    } else {
                        // Fallback: posição do editor
                        const editorRect = editor.getBoundingClientRect();
                        x = editorRect.left + window.scrollX + 20;
                        y = editorRect.top + window.scrollY + 60;
                    }
                } else {
                    // Sem seleção: usar posição do editor
                    const editorRect = editor.getBoundingClientRect();
                    x = editorRect.left + window.scrollX + 20;
                    y = editorRect.top + window.scrollY + 60;
                }
                
                // Garantir que não sai da tela
                const maxX = window.innerWidth - 320;
                const maxY = window.innerHeight - 200;
                x = Math.min(x, maxX);
                y = Math.min(y, maxY);
                
            } catch (error) {
                console.error('Erro ao obter posição:', error);
            }
            
            criarMenuDropdown(x, y);
        }
        return;
    }
    
    // Navegação no menu
    if (menuDropdown) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            navegarMenuDropdown('baixo');
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            navegarMenuDropdown('cima');
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (respostasCache[respostaSelecionada]) {
                inserirResposta(respostasCache[respostaSelecionada]);
                fecharMenuDropdown();
            }
        } else if (e.key === 'Escape') {
            e.preventDefault();
            fecharMenuDropdown();
        }
    }
}

// Detectar /atalho + Tab
function detectarAtalhoTab(e) {
    if (e.key !== 'Tab') return;
    
    
    const editor = obterEditor();
    if (!editor) return;

    let texto = '';

    try {
        if (editor.tagName === 'TEXTAREA') {
            const posicao = editor.selectionStart;
            const textoAntes = editor.value.substring(0, posicao);
            const palavras = textoAntes.split(/\s+/);
            texto = palavras[palavras.length - 1];
        } else {
            const selection = window.getSelection();
            if (selection.rangeCount > 0) {
                const range = selection.getRangeAt(0);
                const textoCompleto = range.startContainer.textContent || '';
                const palavras = textoCompleto.substring(0, range.startOffset).split(/\s+/);
                texto = palavras[palavras.length - 1];
            }
        }

        console.log('🔍 Texto antes do Tab:', texto);

        if (texto.startsWith('/')) {
            const resposta = respostasCache.find(r => r.atalho === texto);
            
            if (resposta) {
                e.preventDefault();
                
                // Remover atalho e inserir resposta
                if (editor.tagName === 'TEXTAREA') {
                    const posicao = editor.selectionStart;
                    const antes = editor.value.substring(0, posicao - texto.length);
                    const depois = editor.value.substring(posicao);
                    editor.value = antes + resposta.conteudo + depois;
                    editor.selectionStart = editor.selectionEnd = antes.length + resposta.conteudo.length;
                } else {
                    const selection = window.getSelection();
                    const range = selection.getRangeAt(0);
                    range.setStart(range.startContainer, range.startOffset - texto.length);
                    range.deleteContents();
                    
                    const linhas = resposta.conteudo.split('\n');
                    linhas.forEach((linha, index) => {
                        range.insertNode(document.createTextNode(linha));
                        if (index < linhas.length - 1) {
                            range.insertNode(document.createElement('br'));
                        }
                    });
                }
                
                editor.dispatchEvent(new Event('input', { bubbles: true }));
            } else {
            }
        }
    } catch (error) {
        console.error('❌ Erro ao detectar atalho:', error);
    }
}

// Inicializar
async function inicializar() {
    // console.log('🚀 Inicializando Smartly...');
    
    await carregarRespostasDoStorage();
    
    // Adicionar listeners
    document.addEventListener('keydown', detectarCtrlEspaco, true);
    document.addEventListener('keydown', detectarAtalhoTab, true);
    
    // Fechar ao clicar fora
    document.addEventListener('click', (e) => {
        if (menuDropdown && !menuDropdown.contains(e.target)) {
            fecharMenuDropdown();
        }
    }, true);
    
    // console.log('✅ Smartly inicializado!');
    // console.log('💡 Respostas disponíveis:', respostasCache.length);
    // console.log('📖 Use Ctrl+Espaço ou /atalho+Tab');
}

// Aguardar DOM e inicializar
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', inicializar);
} else {
    setTimeout(inicializar, 1000);
}

// Recarregar quando storage mudar
chrome.storage.onChanged.addListener((changes) => {
    if (changes.respostas) {
        carregarRespostasDoStorage();
    }
});
