<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartlyText - Respostas Inteligentes para seu E-mail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary: #667eea;
            --primary-dark: #5568d3;
            --secondary: #764ba2;
            --text-dark: #1a202c;
            --text-gray: #4a5568;
            --text-light: #718096;
            --bg-light: #f7fafc;
            --white: #ffffff;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Header */
        .header {
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 30px;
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
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            color: white;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .header-nav {
            display: flex;
            gap: 30px;
            align-items: center;
        }
        
        .header-nav > a:not(.btn) {
            color: var(--text-gray);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .header-nav > a:not(.btn):hover {
            color: var(--primary);
        }
        
        .btn {
            padding: 12px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white !important;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
            color: white !important;
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -100px;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -100px;
            left: -50px;
        }
        
        .hero-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .hero h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero .subtitle {
            font-size: 22px;
            margin-bottom: 15px;
            opacity: 0.95;
            font-weight: 500;
        }
        
        .hero .description {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-white {
            background: white;
            color: var(--primary);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
        }
        
        /* Features Section */
        .section {
            padding: 80px 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .section-title p {
            font-size: 18px;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }
        
        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
        }
        
        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-dark);
        }
        
        .feature-card p {
            color: var(--text-light);
            line-height: 1.8;
        }
        
        /* How it Works */
        .how-it-works {
            background: var(--bg-light);
        }
        
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .step {
            text-align: center;
            position: relative;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .step h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
        }
        
        .step p {
            color: var(--text-light);
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 80px 30px;
            text-align: center;
        }
        
        .cta-section h2 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.95;
        }
        
        /* Footer */
        .footer {
            background: #1a202c;
            color: white;
            padding: 60px 30px 30px;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .footer-section p,
        .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: white;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .social-link:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }
        
        .footer-bottom a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        
        .footer-bottom a:hover {
            text-decoration: underline;
        }
        
        /* Download Section */
        .download-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 30px;
            color: white;
        }
        
        .download-container {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }
        
        .download-container h2 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .download-container > p {
            font-size: 18px;
            opacity: 0.95;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .download-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
        }
        
        .btn-download {
            background: white;
            color: var(--primary);
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .btn-download:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        }
        
        .install-steps {
            text-align: left;
            margin-top: 30px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 30px;
        }
        
        .install-steps h3 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .install-steps ol {
            margin: 0;
            padding-left: 25px;
        }
        
        .install-steps li {
            font-size: 16px;
            line-height: 2;
            margin-bottom: 15px;
            opacity: 0.95;
        }
        
        .install-steps li strong {
            font-weight: 700;
        }
        
        .browsers-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            font-size: 32px;
        }
        
        /* Mobile Menu */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-dark);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }
            
            .header-nav.active {
                display: flex;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .hero .subtitle {
                font-size: 18px;
            }
            
            .hero .description {
                font-size: 16px;
            }
            
            .section-title h2 {
                font-size: 32px;
            }
            
            .cta-section h2 {
                font-size: 32px;
            }
            
            .features-grid,
            .steps {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <a href="/" class="logo-container">
                <div class="logo">ST</div>
                <span class="logo-text">SmartlyText</span>
            </a>
            
            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
            
            <nav class="header-nav" id="headerNav">
                <a href="#recursos">Recursos</a>
                <a href="#como-funciona">Como Funciona</a>
                <a href="#download">Download</a>
                <a href="#contato">Contato</a>
                <a href="{{ route('painel.login') }}" class="btn btn-primary">Acessar Painel</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <h1>Respostas Inteligentes para seu E-mail</h1>
            <p class="subtitle">Aumente sua produtividade em até 10x</p>
            <p class="description">
                SmartlyText é a solução completa para automatizar suas respostas de e-mail. 
                Crie templates personalizados, insira com um clique e economize horas do seu dia.
            </p>
            <div class="hero-buttons">
                <a href="{{ route('painel.login') }}" class="btn btn-white">Começar Gratuitamente</a>
                <a href="#como-funciona" class="btn btn-outline">Ver Como Funciona</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="recursos">
        <div class="section-title">
            <h2>Recursos Poderosos</h2>
            <p>Tudo que você precisa para gerenciar suas respostas rápidas de forma eficiente</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Respostas Instantâneas</h3>
                <p>Digite um atalho ou use Ctrl+Espaço para inserir respostas prontas em segundos. Funciona em Gmail, Outlook e qualquer webmail.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🎨</div>
                <h3>Editor Visual HTML</h3>
                <p>Crie respostas formatadas com negrito, cores, listas e links usando nosso editor visual intuitivo. Sem código necessário.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔄</div>
                <h3>Variáveis Dinâmicas</h3>
                <p>Personalize suas mensagens automaticamente com variáveis como nome, empresa, data e muito mais.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Compartilhamento em Equipe</h3>
                <p>Crie respostas compartilhadas para toda a equipe manter a padronização da comunicação da empresa.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>100% Seguro</h3>
                <p>Seus dados são criptografados e armazenados com segurança. Conforme LGPD e melhores práticas de segurança.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Painel Gerencial</h3>
                <p>Acompanhe o uso das respostas, gerencie sua empresa e controle permissões através de um painel intuitivo.</p>
            </div>
        </div>
    </section>

    <!-- How it Works -->
    <section class="section how-it-works" id="como-funciona">
        <div class="section-title">
            <h2>Como Funciona</h2>
            <p>Em apenas 3 passos simples você já está economizando tempo</p>
        </div>
        
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Instale a Extensão</h3>
                <p>Baixe nossa extensão gratuita para Chrome/Edge e faça login com sua conta</p>
            </div>
            
            <div class="step">
                <div class="step-number">2</div>
                <h3>Crie suas Respostas</h3>
                <p>Use o editor visual para criar templates de respostas e defina atalhos personalizados</p>
            </div>
            
            <div class="step">
                <div class="step-number">3</div>
                <h3>Use no seu E-mail</h3>
                <p>Pressione Ctrl+Espaço no Gmail ou digite o atalho para inserir a resposta instantaneamente</p>
            </div>
        </div>
    </section>

    <!-- Download Extension Section -->
    <section class="download-section" id="download">
        <div class="download-container">
            <h2>📥 Baixe a Extensão</h2>
            <p>Instale nossa extensão para Chrome/Edge e comece a usar respostas rápidas em qualquer webmail!</p>
            
            <div class="download-box">
                <a href="{{ asset('downloads/extensao-smartly-prod.zip') }}" class="btn-download" download>
                    ⬇️ Baixar Extensão SmartlyText
                </a>
                
                <div class="browsers-icons">
                    <span title="Google Chrome">🌐</span>
                    <span title="Microsoft Edge">🔷</span>
                </div>
                
                <div class="install-steps">
                    <h3>📋 Como Instalar</h3>
                    <ol>
                        <li><strong>Baixe</strong> o arquivo <code>extensao-smartly.zip</code> clicando no botão acima</li>
                        <li><strong>Extraia</strong> o arquivo ZIP em uma pasta no seu computador</li>
                        <li>Abra o navegador <strong>Chrome</strong> ou <strong>Edge</strong></li>
                        <li>Digite na barra de endereços:
                            <br><code style="background: rgba(0,0,0,0.2); padding: 5px 10px; border-radius: 5px; display: inline-block; margin-top: 5px;">chrome://extensions</code> (Chrome) ou 
                            <code style="background: rgba(0,0,0,0.2); padding: 5px 10px; border-radius: 5px; display: inline-block; margin-top: 5px;">edge://extensions</code> (Edge)
                        </li>
                        <li>Ative o <strong>"Modo de desenvolvedor"</strong> no canto superior direito</li>
                        <li>Clique em <strong>"Carregar sem compactação"</strong></li>
                        <li>Selecione a pasta onde você extraiu os arquivos</li>
                        <li><strong>Pronto!</strong> A extensão está instalada. Faça login e comece a usar! 🎉</li>
                    </ol>
                </div>
            </div>
            
            <p style="margin-top: 30px; font-size: 14px; opacity: 0.8;">
                💡 <strong>Dica:</strong> Após instalar, clique no ícone da extensão e faça login com suas credenciais para sincronizar suas respostas.
            </p>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Pronto para Aumentar sua Produtividade?</h2>
        <p>Junte-se a centenas de profissionais que já economizam horas por dia</p>
        <a href="{{ route('painel.login') }}" class="btn btn-white">Começar Agora - É Grátis</a>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contato">
        <div class="footer-container">
            <div class="footer-section">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                    <div class="logo">ST</div>
                    <span class="logo-text" style="-webkit-text-fill-color: white;">SmartlyText</span>
                </div>
                <p style="font-style: italic; font-size: 15px; opacity: 0.9;">"Escreva menos, produza mais"</p>
                <p style="margin-top: 15px; font-size: 14px; line-height: 1.7;">
                    A solução definitiva para profissionais que valorizam seu tempo. 
                    Transforme a forma como você se comunica por e-mail.
                </p>
            </div>
            
            <div class="footer-section">
                <h4>Navegação</h4>
                <a href="#recursos">Recursos</a>
                <a href="#como-funciona">Como Funciona</a>
                <a href="#download">Download</a>
                <a href="{{ route('painel.login') }}">Acessar Painel</a>
                <a href="{{ route('politica.privacidade') }}">Política de Privacidade</a>
            </div>
            
            <div class="footer-section">
                <h4>Contato</h4>
                <a href="mailto:contato@integreai.com.br">📧 contato@integreai.com.br</a>
                <a href="https://wa.me/5522988280129" target="_blank">💬 WhatsApp: (22) 98828-0129</a>
                <a href="https://instagram.com/integreai" target="_blank">📸 @integreai</a>
                
                <div class="social-links">
                    <a href="https://wa.me/5522988280129" target="_blank" class="social-link">💬</a>
                    <a href="mailto:contato@integreai.com.br" class="social-link">📧</a>
                    <a href="https://instagram.com/integreai" target="_blank" class="social-link">📸</a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>© 2026 SmartlyText. Todos os direitos reservados.</p>
            <p style="margin-top: 10px;">
                Desenvolvido com ❤️ por <a href="https://integreai.com.br" target="_blank">IntegreAI</a>
            </p>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const nav = document.getElementById('headerNav');
            nav.classList.toggle('active');
        }
        
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
