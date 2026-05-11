class GerenciadorRespostas {
    constructor() {
        this.respostas = [];
        this.cache = null;
        this.ultimaAtualizacao = null;
    }

    async carregar() {
        const agora = Date.now();
        
        if (this.cache && this.ultimaAtualizacao && (agora - this.ultimaAtualizacao) < 300000) {
            return this.cache;
        }

        try {
            const response = await clienteAPI.listarRespostasRapidas();
            this.respostas = response.respostas || [];
            this.cache = this.respostas;
            this.ultimaAtualizacao = agora;
            
            return this.respostas;
        } catch (error) {
            console.error('Erro ao carregar respostas:', error);
            return this.cache || [];
        }
    }

    buscarPorAtalho(atalho) {
        return this.respostas.find(r => r.atalho === atalho);
    }

    buscarPorTitulo(termo) {
        const termoLower = termo.toLowerCase();
        return this.respostas.filter(r => 
            r.titulo.toLowerCase().includes(termoLower) ||
            r.atalho.toLowerCase().includes(termoLower)
        );
    }

    async inserirResposta(respostaId) {
        const resposta = this.respostas.find(r => r.id === respostaId);
        
        if (!resposta) {
            alert('Resposta não encontrada');
            return false;
        }

        const contexto = provedorWebmail.obterContexto();
        const conteudoFinal = substituirVariaveis(resposta.conteudo, contexto);

        return provedorWebmail.inserirConteudo(conteudoFinal);
    }
}

const gerenciadorRespostas = new GerenciadorRespostas();
