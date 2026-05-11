class ClienteAPI {
    constructor() {
        this.baseURL = CONFIG.API_BASE_URL;
        this.token = null;
        this.empresaId = null;
    }

    async inicializar() {
        const dados = await chrome.storage.local.get(['token', 'empresaId']);
        this.token = dados.token;
        this.empresaId = dados.empresaId;
    }

    async request(method, endpoint, data = null) {
        await this.inicializar();

        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        };

        if (this.token) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        if (this.empresaId) {
            headers['X-Empresa-Id'] = this.empresaId;
        }

        const options = {
            method,
            headers,
        };

        if (data && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(`${this.baseURL}${endpoint}`, options);
        
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.message || 'Erro na requisição');
        }

        return await response.json();
    }

    async login(email, senha) {
        const response = await this.request('POST', '/autenticacao/login', {
            email,
            password: senha,
        });

        this.token = response.token;
        this.empresaId = response.empresa.id;

        await chrome.storage.local.set({
            token: this.token,
            empresaId: this.empresaId,
            usuario: response.usuario,
            empresa: response.empresa,
        });

        return response;
    }

    async sair() {
        try {
            await this.request('POST', '/autenticacao/sair');
        } catch (error) {
            console.error('Erro ao fazer logout:', error);
        }

        await chrome.storage.local.clear();
        this.token = null;
        this.empresaId = null;
    }

    async listarRespostasRapidas() {
        return await this.request('GET', '/respostas-rapidas');
    }

    async criarRespostaRapida(dados) {
        return await this.request('POST', '/respostas-rapidas', dados);
    }

    async atualizarRespostaRapida(id, dados) {
        return await this.request('PUT', `/respostas-rapidas/${id}`, dados);
    }

    async excluirRespostaRapida(id) {
        return await this.request('DELETE', `/respostas-rapidas/${id}`);
    }

    async listarAssinaturasEmail() {
        return await this.request('GET', '/assinaturas-email');
    }

    async criarAssinaturaEmail(dados) {
        return await this.request('POST', '/assinaturas-email', dados);
    }

    async atualizarAssinaturaEmail(id, dados) {
        return await this.request('PUT', `/assinaturas-email/${id}`, dados);
    }

    async excluirAssinaturaEmail(id) {
        return await this.request('DELETE', `/assinaturas-email/${id}`);
    }
}

const clienteAPI = new ClienteAPI();
