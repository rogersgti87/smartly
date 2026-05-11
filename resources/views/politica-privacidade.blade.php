<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Privacidade - SmartlyText</title>
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --text-dark: #333;
            --text-light: #666;
            --bg-light: #f5f7fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: var(--bg-light);
        }
        
        .header {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .logo {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 20px;
            font-weight: 900;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .btn-back {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 30px;
        }
        
        .content {
            background: white;
            border-radius: 16px;
            padding: 50px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        h1 {
            font-size: 42px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .last-update {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 40px;
        }
        
        h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin-top: 40px;
            margin-bottom: 20px;
        }
        
        h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-dark);
            margin-top: 30px;
            margin-bottom: 15px;
        }
        
        p {
            color: var(--text-light);
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        ul {
            margin: 15px 0 15px 30px;
            color: var(--text-light);
        }
        
        li {
            margin-bottom: 10px;
        }
        
        .highlight {
            background: #e8f4f8;
            padding: 20px;
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .contact-info {
            background: var(--bg-light);
            padding: 30px;
            border-radius: 12px;
            margin-top: 40px;
        }
        
        .contact-info h3 {
            margin-top: 0;
        }
        
        .footer {
            text-align: center;
            padding: 40px 30px;
            color: var(--text-light);
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .content {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 32px;
            }
            
            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="{{ url('/') }}" class="logo-container">
                <div class="logo">ST</div>
                <span class="logo-text">SmartlyText</span>
            </a>
            <a href="{{ url('/') }}" class="btn-back">← Voltar ao Início</a>
        </div>
    </header>

    <div class="container">
        <div class="content">
            <h1>Política de Privacidade</h1>
            <p class="last-update">Última atualização: {{ date('d/m/Y') }}</p>

            <div class="highlight">
                <p><strong>Em resumo:</strong> Levamos sua privacidade a sério. Coletamos apenas os dados essenciais para o funcionamento do SmartlyText e nunca compartilhamos suas informações com terceiros.</p>
            </div>

            <h2>1. Informações que Coletamos</h2>
            
            <h3>1.1. Informações de Conta</h3>
            <p>Quando você cria uma conta no SmartlyText, coletamos:</p>
            <ul>
                <li>Nome completo</li>
                <li>Endereço de e-mail</li>
                <li>Senha (armazenada de forma criptografada)</li>
                <li>Informações da empresa (se aplicável)</li>
            </ul>

            <h3>1.2. Conteúdo das Respostas Rápidas</h3>
            <p>Armazenamos as respostas rápidas que você cria, incluindo:</p>
            <ul>
                <li>Título das respostas</li>
                <li>Conteúdo das respostas (texto formatado)</li>
                <li>Atalhos personalizados</li>
                <li>Configurações de compartilhamento</li>
            </ul>

            <h3>1.3. Dados de Uso</h3>
            <p>Para melhorar nosso serviço, coletamos informações sobre como você usa o SmartlyText:</p>
            <ul>
                <li>Frequência de uso das respostas</li>
                <li>Data e hora de acesso</li>
                <li>Navegador e sistema operacional</li>
                <li>Endereço IP (para segurança)</li>
            </ul>

            <h2>2. Como Usamos Suas Informações</h2>
            
            <p>Utilizamos suas informações exclusivamente para:</p>
            <ul>
                <li><strong>Fornecer o Serviço:</strong> Processar suas respostas rápidas e sincronizá-las entre dispositivos</li>
                <li><strong>Autenticação:</strong> Manter você conectado de forma segura</li>
                <li><strong>Melhorias:</strong> Analisar o uso para aprimorar funcionalidades</li>
                <li><strong>Suporte:</strong> Responder suas dúvidas e solucionar problemas</li>
                <li><strong>Comunicação:</strong> Enviar atualizações importantes sobre o serviço</li>
            </ul>

            <h2>3. Compartilhamento de Dados</h2>
            
            <div class="highlight">
                <p><strong>Importante:</strong> NÃO vendemos, alugamos ou compartilhamos suas informações pessoais com terceiros para fins de marketing.</p>
            </div>

            <p>Podemos compartilhar dados apenas nas seguintes situações:</p>
            <ul>
                <li><strong>Com sua Empresa:</strong> Se você faz parte de uma equipe, administradores podem ver respostas compartilhadas</li>
                <li><strong>Obrigação Legal:</strong> Se exigido por lei ou ordem judicial</li>
                <li><strong>Proteção de Direitos:</strong> Para proteger nossos direitos legais ou de terceiros</li>
            </ul>

            <h2>4. Segurança dos Dados</h2>
            
            <p>Implementamos medidas de segurança para proteger suas informações:</p>
            <ul>
                <li><strong>Criptografia:</strong> Senhas são armazenadas com hash bcrypt</li>
                <li><strong>HTTPS:</strong> Toda comunicação é criptografada via SSL/TLS</li>
                <li><strong>Tokens:</strong> Autenticação via Laravel Sanctum com tokens seguros</li>
                <li><strong>Acesso Restrito:</strong> Apenas funcionários autorizados têm acesso aos dados</li>
                <li><strong>Backups:</strong> Backups regulares para prevenir perda de dados</li>
            </ul>

            <h2>5. Seus Direitos (LGPD)</h2>
            
            <p>De acordo com a Lei Geral de Proteção de Dados (LGPD), você tem direito a:</p>
            <ul>
                <li><strong>Acesso:</strong> Solicitar uma cópia dos seus dados</li>
                <li><strong>Correção:</strong> Atualizar informações incorretas</li>
                <li><strong>Exclusão:</strong> Solicitar a remoção dos seus dados</li>
                <li><strong>Portabilidade:</strong> Exportar seus dados em formato legível</li>
                <li><strong>Revogação:</strong> Retirar consentimento a qualquer momento</li>
                <li><strong>Oposição:</strong> Opor-se ao processamento dos seus dados</li>
            </ul>

            <h2>6. Cookies e Tecnologias Similares</h2>
            
            <p>Utilizamos cookies e tecnologias similares para:</p>
            <ul>
                <li>Manter você conectado (sessão)</li>
                <li>Lembrar suas preferências</li>
                <li>Melhorar a experiência do usuário</li>
            </ul>
            <p>Você pode desabilitar cookies nas configurações do seu navegador, mas isso pode afetar o funcionamento do serviço.</p>

            <h2>7. Retenção de Dados</h2>
            
            <p>Mantemos seus dados enquanto sua conta estiver ativa ou conforme necessário para:</p>
            <ul>
                <li>Fornecer nossos serviços</li>
                <li>Cumprir obrigações legais</li>
                <li>Resolver disputas</li>
                <li>Fazer cumprir nossos acordos</li>
            </ul>
            <p>Após a exclusão da conta, seus dados são removidos permanentemente em até 30 dias.</p>

            <h2>8. Dados de Menores</h2>
            
            <p>O SmartlyText não é destinado a menores de 18 anos. Não coletamos intencionalmente informações de crianças. Se você acredita que coletamos dados de um menor, entre em contato imediatamente.</p>

            <h2>9. Alterações na Política</h2>
            
            <p>Podemos atualizar esta Política de Privacidade periodicamente. Notificaremos você sobre alterações significativas via e-mail ou aviso no serviço. A data da última atualização será sempre indicada no topo desta página.</p>

            <h2>10. Transferência Internacional de Dados</h2>
            
            <p>Seus dados são armazenados em servidores localizados no Brasil. Não realizamos transferência internacional de dados.</p>

            <h2>11. Extensão do Navegador</h2>
            
            <h3>Permissões da Extensão Chrome/Edge</h3>
            <p>Nossa extensão solicita as seguintes permissões:</p>
            <ul>
                <li><strong>storage:</strong> Para armazenar suas respostas localmente</li>
                <li><strong>activeTab:</strong> Para inserir texto no campo ativo</li>
                <li><strong>scripting:</strong> Para detectar campos de texto em webmails</li>
                <li><strong>host permissions:</strong> Para funcionar em qualquer webmail</li>
            </ul>
            <p><strong>Importante:</strong> A extensão NÃO lê o conteúdo dos seus e-mails. Ela apenas insere o texto que você criou.</p>

            <div class="contact-info">
                <h3>📧 Entre em Contato</h3>
                <p>Se você tiver dúvidas sobre esta Política de Privacidade ou desejar exercer seus direitos:</p>
                <p><strong>E-mail:</strong> contato@integreai.com.br<br>
                <strong>WhatsApp:</strong> (22) 98828-0129<br>
                <strong>Instagram:</strong> @integreai<br>
                <strong>Endereço:</strong> Disponível mediante solicitação</p>
                <p><strong>Encarregado de Proteção de Dados (DPO):</strong> contato@integreai.com.br</p>
            </div>

            <h2>12. Conformidade com a LGPD</h2>
            
            <p>O SmartlyText está em conformidade com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018). Respeitamos todos os princípios estabelecidos pela legislação brasileira de proteção de dados.</p>

            <div class="highlight">
                <p><strong>Consentimento:</strong> Ao usar o SmartlyText, você concorda com esta Política de Privacidade e com o processamento dos seus dados conforme descrito aqui.</p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} SmartlyText. Todos os direitos reservados.</p>
        <p style="margin-top: 10px;">
            Desenvolvido com ❤️ por <a href="https://integreai.com.br" target="_blank" style="color: var(--primary); text-decoration: none; font-weight: 600;">IntegreAI</a>
        </p>
    </footer>
</body>
</html>
