# 🎨 Assets para Chrome Web Store

Esta pasta contém os templates HTML para gerar as imagens necessárias para publicar a extensão na Chrome Web Store.

## 📋 Assets Necessários

### 1. Ícone da Store
- **Arquivo**: `icon-128.html`
- **Dimensão**: 128x128 pixels
- **Formato**: PNG (24-bit, sem alfa)

### 2. Capturas de Tela (5 imagens)
- **Screenshot 1**: `screenshot-1.html` - Tela de Login
- **Screenshot 2**: `screenshot-2.html` - Lista de Respostas
- **Screenshot 3**: `screenshot-3.html` - Editor de Resposta
- **Screenshot 4**: `screenshot-4.html` - Uso no Gmail
- **Screenshot 5**: `screenshot-5.html` - Painel Web
- **Dimensões**: 1280x800 ou 640x400 pixels
- **Formato**: JPEG ou PNG (24-bit, sem alfa)
- **Máximo**: 5 screenshots

### 3. Bloco Promocional Pequeno
- **Arquivo**: `promo-small.html`
- **Dimensão**: 440x280 pixels
- **Formato**: JPEG ou PNG (24-bit, sem alfa)

### 4. Bloco Promocional de Letreiro (Marquee)
- **Arquivo**: `promo-marquee.html`
- **Dimensão**: 1400x560 pixels
- **Formato**: JPEG ou PNG (24-bit, sem alfa)

## 🔄 Como Converter HTML para PNG/JPEG

### Opção 1: Usar Ferramenta Online
1. Acesse: https://www.screely.com ou https://screenshot.guru
2. Abra o arquivo HTML localmente
3. Capture a tela
4. Salve como PNG/JPEG

### Opção 2: Usar DevTools do Chrome
1. Abra o arquivo HTML no navegador
2. Pressione `F12` para abrir DevTools
3. Pressione `Ctrl+Shift+P` (Windows) ou `Cmd+Shift+P` (Mac)
4. Digite "Capture node screenshot"
5. Clique no elemento principal da página
6. A imagem será salva automaticamente

### Opção 3: Usar Extensão do Chrome
1. Instale "GoFullPage" ou "Awesome Screenshot"
2. Abra o arquivo HTML
3. Use a extensão para capturar
4. Salve no formato desejado

### Opção 4: Usar Ferramenta de Linha de Comando
```bash
# Instale o Puppeteer (Node.js)
npm install -g html-to-image-cli

# Converta cada arquivo
html-to-image icon-128.html icon-128.png --width 128 --height 128
html-to-image screenshot-1.html screenshot-1.png --width 1280 --height 800
# ... repita para todos os arquivos
```

## 📐 Especificações Técnicas

### Ícone (128x128)
- PNG obrigatório
- 24-bit sem canal alfa
- Fundo transparente não permitido para a store
- Use fundo sólido ou gradiente

### Screenshots
- Recomendado: 1280x800 (proporção 16:10)
- Mínimo: 640x400
- PNG ou JPEG
- 24-bit sem canal alfa
- Mostrar funcionalidades reais da extensão

### Promotional Tiles
- Bloco Pequeno: 440x280
- Bloco Marquee: 1400x560
- PNG ou JPEG
- 24-bit sem canal alfa
- Design profissional e atrativo

## ✅ Checklist de Publicação

- [ ] Ícone 128x128 convertido para PNG
- [ ] 5 screenshots convertidos (1280x800)
- [ ] Bloco promocional pequeno (440x280)
- [ ] Bloco promocional marquee (1400x560)
- [ ] Todas as imagens sem canal alfa
- [ ] Tamanhos corretos verificados
- [ ] Imagens otimizadas (< 2MB cada)

## 🚀 Próximos Passos

Após gerar todas as imagens:

1. Acesse: https://chrome.google.com/webstore/devconsole
2. Crie uma nova conta de desenvolvedor (taxa única de $5 USD)
3. Clique em "Novo Item"
4. Faça upload do arquivo `.zip` da extensão
5. Preencha as informações:
   - Nome: **SmartlyText**
   - Descrição curta
   - Descrição completa
   - Categoria: Produtividade
   - Idioma: Português (Brasil)
6. Faça upload de todas as imagens geradas
7. Configure privacidade e permissões
8. Envie para revisão

## 📝 Dicas

- Use imagens de alta qualidade
- Mostre os principais recursos da extensão
- Mantenha consistência visual entre todas as imagens
- Teste em diferentes tamanhos de tela
- Verifique se não há texto cortado

## 🎨 Paleta de Cores Usada

- Primary: `#667eea`
- Secondary: `#764ba2`
- Background: `#f5f7fa`
- Text Dark: `#333`
- Text Light: `#666`
