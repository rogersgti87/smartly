# Build Extensao SmartlyText - PRODUCAO
$extensaoPath = ".\extensao"
$outputZip = ".\public\downloads\extensao-smartly-prod.zip"
$apiUrl = "https://smartly.integreai.com.br/api"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   BUILD PRODUCAO - SMARTLY EXTENSAO" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "API URL: $apiUrl" -ForegroundColor Yellow
Write-Host ""

# Criar config.js para producao
$configContent = @"
// Configuracao da API - PRODUCAO
const CONFIG = {
    API_BASE_URL: '$apiUrl',
    AMBIENTE: 'producao'
};
"@

Set-Content -Path "$extensaoPath\config.js" -Value $configContent -Encoding UTF8
Write-Host "Config gerado para PRODUCAO" -ForegroundColor Green

# Remover arquivo antigo
if (Test-Path $outputZip) {
    Remove-Item $outputZip -Force
}

# Comprimir
Compress-Archive -Path "$extensaoPath\*" -DestinationPath $outputZip -Force

if (Test-Path $outputZip) {
    $fileSize = (Get-Item $outputZip).Length / 1KB
    
    # Copiar tambem para public/downloads para download no site
    $publicZip = ".\public\downloads\extensao-smartly-prod.zip"
    if (-not (Test-Path ".\public\downloads")) {
        New-Item -ItemType Directory -Path ".\public\downloads" -Force | Out-Null
    }
    Copy-Item $outputZip $publicZip -Force
    
    Write-Host ""
    Write-Host "============================================" -ForegroundColor Green
    Write-Host "  SUCESSO! Extensao PRODUCAO gerada!" -ForegroundColor Green
    Write-Host "============================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Local para distribuicao: $outputZip" -ForegroundColor Cyan
    Write-Host "Copiado para site: $publicZip" -ForegroundColor Cyan
    Write-Host "Tamanho: $([math]::Round($fileSize, 2)) KB" -ForegroundColor Cyan
    Write-Host "API: $apiUrl" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Proximo passo:" -ForegroundColor Magenta
    Write-Host "  1. Envie o arquivo da pasta 'distribuicao' para o servidor" -ForegroundColor White
    Write-Host "  2. Ou distribua diretamente aos usuarios" -ForegroundColor White
    Write-Host ""
} else {
    Write-Host "ERRO ao gerar extensao!" -ForegroundColor Red
}
