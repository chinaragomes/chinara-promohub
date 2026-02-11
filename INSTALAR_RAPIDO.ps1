# Script de Instalação Rápida - Chinara PromoHub
# Execute este script no PowerShell como Administrador

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Chinara PromoHub - Instalação Rápida" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Verificar PHP
Write-Host "[1/6] Verificando PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v 2>&1 | Select-String -Pattern "PHP (\d+\.\d+)" | ForEach-Object { $_.Matches.Groups[1].Value }
    if ($phpVersion) {
        Write-Host "✓ PHP $phpVersion encontrado" -ForegroundColor Green
    } else {
        Write-Host "✗ PHP não encontrado. Instale o PHP 8.0+ primeiro." -ForegroundColor Red
        exit 1
    }
} catch {
    Write-Host "✗ PHP não encontrado. Instale o PHP 8.0+ primeiro." -ForegroundColor Red
    exit 1
}

# Verificar Composer
Write-Host "[2/6] Verificando Composer..." -ForegroundColor Yellow
try {
    $composerVersion = composer --version 2>&1
    Write-Host "✓ Composer encontrado" -ForegroundColor Green
} catch {
    Write-Host "✗ Composer não encontrado. Instale o Composer primeiro." -ForegroundColor Red
    exit 1
}

# Instalar dependências
Write-Host "[3/6] Instalando dependências do Composer..." -ForegroundColor Yellow
composer install
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Dependências instaladas" -ForegroundColor Green
} else {
    Write-Host "✗ Erro ao instalar dependências" -ForegroundColor Red
    exit 1
}

# Criar arquivo .env se não existir
Write-Host "[4/6] Configurando arquivo .env..." -ForegroundColor Yellow
if (-Not (Test-Path ".env")) {
    if (Test-Path ".env.example") {
        Copy-Item ".env.example" ".env"
        Write-Host "✓ Arquivo .env criado a partir do .env.example" -ForegroundColor Green
        Write-Host "⚠ IMPORTANTE: Edite o arquivo .env com suas credenciais!" -ForegroundColor Yellow
    } else {
        # Criar .env básico
        $envContent = @"
# Database Configuration
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chinara_promohub
DB_USERNAME=root
DB_PASSWORD=

# Application Configuration
APP_URL=http://localhost:8000
APP_DEBUG=true
APP_ENV=local

# Google OAuth Configuration (Opcional)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

# Upload Configuration
UPLOAD_MAX_SIZE=5242880
UPLOAD_ALLOWED_TYPES=jpg,jpeg,png,gif,webp
"@
        Set-Content -Path ".env" -Value $envContent
        Write-Host "✓ Arquivo .env criado" -ForegroundColor Green
        Write-Host "⚠ IMPORTANTE: Edite o arquivo .env com suas credenciais!" -ForegroundColor Yellow
    }
} else {
    Write-Host "✓ Arquivo .env já existe" -ForegroundColor Green
}

# Criar diretório de uploads
Write-Host "[5/6] Criando diretório de uploads..." -ForegroundColor Yellow
$uploadDir = "public\uploads"
if (-Not (Test-Path $uploadDir)) {
    New-Item -ItemType Directory -Path $uploadDir -Force | Out-Null
    Write-Host "✓ Diretório de uploads criado" -ForegroundColor Green
} else {
    Write-Host "✓ Diretório de uploads já existe" -ForegroundColor Green
}

# Verificar MySQL
Write-Host "[6/6] Verificando conexão MySQL..." -ForegroundColor Yellow
Write-Host "⚠ Certifique-se de que o MySQL está rodando!" -ForegroundColor Yellow
Write-Host ""

# Resumo
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Instalação Concluída!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Próximos passos:" -ForegroundColor Yellow
Write-Host "1. Edite o arquivo .env com suas credenciais do MySQL" -ForegroundColor White
Write-Host "2. Crie o banco de dados: mysql -u root -p" -ForegroundColor White
Write-Host "   Depois execute: CREATE DATABASE chinara_promohub;" -ForegroundColor White
Write-Host "3. Execute: php seed.php" -ForegroundColor White
Write-Host "4. Inicie o servidor: php -S localhost:8000 -t public" -ForegroundColor White
Write-Host "5. Acesse: http://localhost:8000" -ForegroundColor White
Write-Host ""
Write-Host "Credenciais padrão do admin:" -ForegroundColor Yellow
Write-Host "  Email: admin@admin.com" -ForegroundColor White
Write-Host "  Senha: admin" -ForegroundColor White
Write-Host ""
