# 🎨 Guia: Gerar Imagens para Chrome Web Store

## ✅ Assets Criados

Todos os templates HTML foram criados em `public/store-assets/`:

1. ✅ **icon-128.html** → Ícone 128x128
2. ✅ **screenshot-1.html** → Tela de Login (1280x800)
3. ✅ **screenshot-2.html** → Lista de Respostas (1280x800)
4. ✅ **screenshot-3.html** → Editor (1280x800)
5. ✅ **screenshot-4.html** → Uso no Gmail (1280x800)
6. ✅ **screenshot-5.html** → Painel Web (1280x800)
7. ✅ **promo-small.html** → Bloco Pequeno (440x280)
8. ✅ **promo-marquee.html** → Bloco Letreiro (1400x560)

## 🚀 Método Mais Rápido: Chrome DevTools

### Passo a Passo:

1. **Abra cada arquivo HTML no Chrome**
   ```
   http://localhost/store-assets/icon-128.html
   http://localhost/store-assets/screenshot-1.html
   ... e assim por diante
   ```

2. **Para cada arquivo:**
   - Pressione `F12` (DevTools)
   - Pressione `Ctrl+Shift+P` (ou `Cmd+Shift+P` no Mac)
   - Digite: `Capture node screenshot`
   - Clique no elemento principal da página
   - A imagem será salva automaticamente

3. **Ou use Capture Full Size:**
   - `Ctrl+Shift+P` → `Capture full size screenshot`

## 📐 Dimensões Necessárias

| Arquivo | Dimensão | Formato |
|---------|----------|---------|
| icon-128 | 128x128 | PNG |
| screenshot-1 a 5 | 1280x800 | PNG/JPEG |
| promo-small | 440x280 | PNG/JPEG |
| promo-marquee | 1400x560 | PNG/JPEG |

## 🛠️ Alternativa: Ferramenta Online

### Usando Screely.com:
1. Acesse: https://www.screely.com
2. Faça upload do screenshot
3. Ajuste as bordas (opcional)
4. Baixe a imagem

### Usando Screenshot.rocks:
1. Acesse: https://screenshot.rocks
2. Cole a URL local
3. Ajuste o tamanho
4. Baixe

## 💻 Método Automatizado (Node.js + Puppeteer)

Se preferir automatizar tudo:

```bash
# 1. Instalar Puppeteer
npm install -g puppeteer

# 2. Criar script de conversão
# Veja o arquivo: convert-to-images.js (criar se necessário)
```

## 📋 Checklist Final

Antes de publicar na Chrome Web Store:

- [ ] icon-128.png (128x128)
- [ ] screenshot-1.png (1280x800)
- [ ] screenshot-2.png (1280x800)
- [ ] screenshot-3.png (1280x800)
- [ ] screenshot-4.png (1280x800)
- [ ] screenshot-5.png (1280x800)
- [ ] promo-small.png (440x280)
- [ ] promo-marquee.png (1400x560)

## 🎯 Onde Salvar as Imagens

Salve todas as imagens convertidas em:
```
public/store-assets/images/
```

Isso facilitará o upload para a Chrome Web Store.

## 📝 Notas Importantes

- **Sem canal alfa**: Use fundo sólido, não transparente
- **24-bit**: PNG ou JPEG (não use PNG-8)
- **Tamanho máximo**: 2MB por imagem
- **Qualidade**: Alta (90% de compressão no mínimo)

## 🔗 Links Úteis

- Chrome Web Store Console: https://chrome.google.com/webstore/devconsole
- Documentação: https://developer.chrome.com/docs/webstore/images/
- Taxa de registro: $5 USD (pagamento único)
