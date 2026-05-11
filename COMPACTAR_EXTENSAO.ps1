# Script PowerShell para Compactar a Extensão Chrome
# Uso: .\COMPACTAR_EXTENSAO.ps1

Write-Host "🚀 Compactando Extensão Smartly..." -ForegroundColor Cyan
Write-Host ""

# Definir caminhos
$pastaExtensao = "extensao"
$pastaDistribuicao = "distribuicao"
$nomeArquivo = "smartly-extensao-v1.0.0.zip"
$caminhoZip = Join-Path $pastaDistribuicao $nomeArquivo

# Criar pasta de distribuição se não existir
if (!(Test-Path $pastaDistribuicao)) {
    New-Item -ItemType Directory -Path $pastaDistribuicao | Out-Null
    Write-Host "✅ Pasta 'distribuicao' criada" -ForegroundColor Green
}

# Remover zip anterior se existir
if (Test-Path $caminhoZip) {
    Remove-Item $caminhoZip -Force
    Write-Host "🗑️  Removendo versão anterior..." -ForegroundColor Yellow
}

# Verificar se a pasta da extensão existe
if (!(Test-Path $pastaExtensao)) {
    Write-Host "❌ Pasta 'extensao' não encontrada!" -ForegroundColor Red
    exit 1
}

# Listar arquivos que serão compactados
Write-Host ""
Write-Host "📁 Arquivos a serem incluídos:" -ForegroundColor Cyan
Get-ChildItem -Path $pastaExtensao -Recurse -File | ForEach-Object {
    $relativePath = $_.FullName.Substring((Get-Location).Path.Length + 1)
    Write-Host "   - $relativePath" -ForegroundColor Gray
}

Write-Host ""
Write-Host "📦 Compactando..." -ForegroundColor Cyan

# Compactar usando Compress-Archive
try {
    Compress-Archive -Path "$pastaExtensao\*" -DestinationPath $caminhoZip -Force
    
    $tamanho = (Get-Item $caminhoZip).Length
    $tamanhoMB = [math]::Round($tamanho / 1MB, 2)
    
    Write-Host ""
    Write-Host "✅ Extensão compactada com sucesso!" -ForegroundColor Green
    Write-Host ""
    Write-Host "📄 Arquivo: $caminhoZip" -ForegroundColor White
    Write-Host "📊 Tamanho: $tamanhoMB MB" -ForegroundColor White
    Write-Host ""
    Write-Host "🎯 Próximos Passos:" -ForegroundColor Cyan
    Write-Host "   1. Envie o arquivo ZIP para outros PCs" -ForegroundColor Gray
    Write-Host "   2. Descompacte em uma pasta local" -ForegroundColor Gray
    Write-Host "   3. No Chrome: chrome://extensions/" -ForegroundColor Gray
    Write-Host "   4. Ative 'Modo do desenvolvedor'" -ForegroundColor Gray
    Write-Host "   5. Clique 'Carregar sem compactação'" -ForegroundColor Gray
    Write-Host "   6. Selecione a pasta descompactada" -ForegroundColor Gray
    Write-Host ""
    
    # Abrir pasta de distribuição
    Invoke-Item $pastaDistribuicao
    
} catch {
    Write-Host ""
    Write-Host "❌ Erro ao compactar: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}
