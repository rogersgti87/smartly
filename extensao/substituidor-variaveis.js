function substituirVariaveis(conteudo, contexto = {}) {
    const agora = new Date();

    const dataAtual = agora.toLocaleDateString('pt-BR');
    const horaAtual = agora.toLocaleTimeString('pt-BR', {
        hour: '2-digit',
        minute: '2-digit'
    });
    const dataHoraAtual = `${dataAtual} ${horaAtual}`;
    
    const diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
    const diaSemana = diasSemana[agora.getDay()];
    const diaSemanaCaps = diaSemana.charAt(0).toUpperCase() + diaSemana.slice(1);

    const nome = contexto.nome || '';
    const partesNome = nome.trim().split(/\s+/).filter(p => p);

    const primeiroNome = partesNome[0] || '';
    const ultimoNome = partesNome.length > 1 ? partesNome[partesNome.length - 1] : '';

    const substituicoes = {
        // Novas variáveis
        '{primeiro_nome}': primeiroNome,
        '{nome_completo}': nome,
        '{email}': contexto.email || contexto.emailDestinatario || '',
        '{empresa}': contexto.empresa || '',
        '{telefone}': contexto.telefone || '',
        '{data}': dataAtual,
        '{hora}': horaAtual,
        '{dia_semana}': diaSemanaCaps,
        // Aliases antigos (compatibilidade)
        '{nome}': nome,
        '{ultimo_nome}': ultimoNome,
        '{email_remetente}': contexto.emailRemetente || '',
        '{email_destinatario}': contexto.emailDestinatario || '',
        '{data_atual}': dataAtual,
        '{hora_atual}': horaAtual,
        '{data_hora_atual}': dataHoraAtual,
    };

    let resultado = conteudo;

    for (const [variavel, valor] of Object.entries(substituicoes)) {
        resultado = resultado.replaceAll(variavel, valor);
    }

    return resultado;
}
