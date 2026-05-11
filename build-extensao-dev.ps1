# Build Extensao SmartlyText - DESENVOLVIMENTO
$extensaoPath = ".\extensao"
$outputZip = ".\public\downloads\extensao-smartly.zip"
$apiUrl = "https://smartly.local:8000/api"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   BUILD DEV - SMARTLY EXTENSAO" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "API URL: $apiUrl" -ForegroundColor Yellow
Write-Host ""

# Criar config.js para dev
$configContent = @"
// Configuracao da API - DESENVOLVIMENTO
const CONFIG = {
    API_BASE_URL: '$apiUrl',
    AMBIENTE: 'desenvolvimento'
};
"@

Set-Content -Path "$extensaoPath\config.js" -Value $configContent -Encoding UTF8
Write-Host "Config gerado para DEV" -ForegroundColor Green

# Remover arquivo antigo
if (Test-Path $outputZip) {
    Remove-Item $outputZip -Force
}

# Comprimir
Compress-Archive -Path "$extensaoPath\*" -DestinationPath $outputZip -Force

if (Test-Path $outputZip) {
    $fileSize = (Get-Item $outputZip).Length / 1KB
    Write-Host ""
    Write-Host "SUCESSO! Extensao DEV gerada!" -ForegroundColor Green
    Write-Host "Local: $outputZip" -ForegroundColor Cyan
    Write-Host "Tamanho: $([math]::Round($fileSize, 2)) KB" -ForegroundColor Cyan
    Write-Host "API: $apiUrl" -ForegroundColor Cyan
} else {
    Write-Host "ERRO ao gerar extensao!" -ForegroundColor Red
}
