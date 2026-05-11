@echo off
echo ========================================
echo  INSTALACAO SMARTLY - LARAVEL 12
echo ========================================
echo.

echo [1/7] Instalando dependencias do Composer...
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe C:\laragon\bin\composer\composer.phar install --no-interaction
if %errorlevel% neq 0 (
    echo ERRO: Falha ao instalar dependencias
    pause
    exit /b 1
)

echo.
echo [2/7] Copiando arquivo .env...
if not exist .env (
    copy .env.example .env
)

echo.
echo [3/7] Gerando chave da aplicacao...
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan key:generate --force

echo.
echo [4/7] Criando diretorios necessarios...
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"

echo.
echo [5/7] Configurando permissoes...
icacls "storage" /grant Everyone:(OI)(CI)F /T
icacls "bootstrap\cache" /grant Everyone:(OI)(CI)F /T

echo.
echo ========================================
echo IMPORTANTE: Configure o banco de dados
echo ========================================
echo.
echo 1. Abra o Laragon
echo 2. Clique em Database ^> Open
echo 3. Crie um banco chamado: smartly
echo 4. Edite o arquivo .env e configure:
echo    DB_DATABASE=smartly
echo    DB_USERNAME=root
echo    DB_PASSWORD=
echo.
echo Depois execute:
echo    artisan.bat migrate
echo    artisan.bat db:seed
echo.
echo ========================================
echo  INSTALACAO BASICA CONCLUIDA!
echo ========================================
echo.
echo Para iniciar o servidor:
echo   artisan.bat serve
echo.
echo Ou use o Laragon (recomendado):
echo   URL: http://smartly.test
echo.
pause
