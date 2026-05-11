class ProvedorWebmail {
    detectarProvedor() {
        const hostname = window.location.hostname;

        if (hostname.includes('mail.google.com')) {
            return 'gmail';
        } else if (hostname.includes('outlook')) {
            return 'outlook';
        }

        return 'generico';
    }

    obterEditor() {
        const provedor = this.detectarProvedor();

        let seletores = [];

        if (provedor === 'gmail') {
            seletores = [
                'div[contenteditable="true"][aria-label*="corpo"]',
                'div[contenteditable="true"][role="textbox"]',
                'div.Am.Al.editable',
            ];
        } else if (provedor === 'outlook') {
            seletores = [
                'div[contenteditable="true"][role="textbox"]',
                'div[aria-label*="Corpo"]',
            ];
        } else {
            seletores = [
                'textarea',
                '[contenteditable="true"]',
                '[role="textbox"]',
            ];
        }

        for (const seletor of seletores) {
            const elemento = document.querySelector(seletor);
            if (elemento) {
                return elemento;
            }
        }

        return null;
    }

    obterEmailRemetente() {
        const provedor = this.detectarProvedor();

        if (provedor === 'gmail') {
            const emailElement = document.querySelector('div[email]');
            return emailElement?.getAttribute('email') || '';
        }

        return '';
    }

    obterEmailDestinatario() {
        const provedor = this.detectarProvedor();

        if (provedor === 'gmail') {
            const paraElement = document.querySelector('input[type="text"][name="to"]');
            return paraElement?.value || '';
        }

        return '';
    }

    obterNomeDestinatario() {
        const email = this.obterEmailDestinatario();
        
        if (email && email.includes('@')) {
            const parteLocal = email.split('@')[0];
            return parteLocal.replace(/[._-]/g, ' ');
        }

        return '';
    }

    inserirConteudo(conteudo) {
        const editor = this.obterEditor();

        if (!editor) {
            alert('Editor de e-mail não encontrado');
            return false;
        }

        if (editor.tagName === 'TEXTAREA') {
            const posicao = editor.selectionStart;
            const textoAntes = editor.value.substring(0, posicao);
            const textoDepois = editor.value.substring(posicao);
            editor.value = textoAntes + conteudo + textoDepois;
            editor.selectionStart = editor.selectionEnd = posicao + conteudo.length;
        } else {
            const selection = window.getSelection();
            const range = selection.getRangeAt(0);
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
        }

        editor.dispatchEvent(new Event('input', { bubbles: true }));
        editor.focus();

        return true;
    }

    obterContexto() {
        return {
            nome: this.obterNomeDestinatario(),
            emailRemetente: this.obterEmailRemetente(),
            emailDestinatario: this.obterEmailDestinatario(),
        };
    }
}

const provedorWebmail = new ProvedorWebmail();
