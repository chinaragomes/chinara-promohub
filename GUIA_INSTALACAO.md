# 🚀 Guia Passo a Passo - Como Rodar o Chinara PromoHub

Este guia detalhado vai te ajudar a configurar e rodar o projeto do zero.

---

## 📋 Pré-requisitos

Antes de começar, certifique-se de ter instalado:

### 1. PHP 8.0 ou superior
**Windows:**
- Baixe em: https://windows.php.net/download/
- Ou use XAMPP: https://www.apachefriends.org/
- Adicione o PHP ao PATH do sistema

**Verificar instalação:**
```bash
php -v
```

### 2. Composer
**Windows:**
- Baixe em: https://getcomposer.org/download/
- Instale o instalador Windows (.exe)

**Verificar instalação:**
```bash
composer --version
```

### 3. MySQL 8.0 ou superior
**Windows:**
- Baixe em: https://dev.mysql.com/downloads/installer/
- Ou use XAMPP (inclui MySQL)

**Verificar instalação:**
```bash
mysql --version
```

---

## 📦 Passo 1: Preparar o Projeto

### 1.1. Navegar até a pasta do projeto
```bash
cd d:\csgpromo
```

### 1.2. Verificar estrutura
Certifique-se de que a estrutura está completa:
```
csgpromo/
├── app/
├── config/
├── database/
├── public/
├── routes/
├── composer.json
└── seed.php
```

---

## 🔧 Passo 2: Instalar Dependências

### 2.1. Instalar pacotes do Composer
```bash
composer install
```

Isso vai instalar:
- `vlucas/phpdotenv` - Gerenciamento de variáveis de ambiente
- `google/apiclient` - Cliente Google OAuth

**Aguarde a instalação terminar.** Você verá uma pasta `vendor/` sendo criada.

---

## ⚙️ Passo 3: Configurar Variáveis de Ambiente

### 3.1. Criar arquivo .env

**Windows (PowerShell):**
```powershell
Copy-Item .env.example .env
```

**Ou manualmente:**
1. Crie um arquivo chamado `.env` na raiz do projeto
2. Copie o conteúdo abaixo:

```ini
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

# Google OAuth Configuration (Opcional para começar)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

# Upload Configuration
UPLOAD_MAX_SIZE=5242880
UPLOAD_ALLOWED_TYPES=jpg,jpeg,png,gif,webp
```

### 3.2. Editar o arquivo .env

Abra o arquivo `.env` e configure:

**Banco de Dados:**
```ini
DB_HOST=127.0.0.1          # Host do MySQL (geralmente localhost)
DB_PORT=3306               # Porta do MySQL (padrão 3306)
DB_DATABASE=chinara_promohub  # Nome do banco (será criado)
DB_USERNAME=root           # Seu usuário MySQL
DB_PASSWORD=sua_senha      # Sua senha MySQL (deixe vazio se não tiver)
```

**Aplicação:**
```ini
APP_URL=http://localhost:8000  # URL base da aplicação
APP_DEBUG=true                  # true para desenvolvimento, false para produção
```

**Google OAuth (Opcional - pode configurar depois):**
```ini
GOOGLE_CLIENT_ID=seu_client_id_aqui
GOOGLE_CLIENT_SECRET=seu_client_secret_aqui
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

---

## 🗄️ Passo 4: Configurar Banco de Dados

### 4.1. Iniciar MySQL

**Se usar XAMPP:**
- Abra o XAMPP Control Panel
- Clique em "Start" no MySQL

**Se usar MySQL standalone:**
- Certifique-se de que o serviço MySQL está rodando

### 4.2. Criar o Banco de Dados

**Opção 1: Via linha de comando**
```bash
mysql -u root -p
```

Depois execute:
```sql
CREATE DATABASE chinara_promohub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Opção 2: Via phpMyAdmin (XAMPP)**
1. Acesse: http://localhost/phpmyadmin
2. Clique em "Novo" (New)
3. Nome do banco: `chinara_promohub`
4. Collation: `utf8mb4_unicode_ci`
5. Clique em "Criar"

### 4.3. Executar Script de Seed

Este script vai:
- Criar todas as tabelas necessárias
- Criar o usuário administrador padrão

```bash
php seed.php
```

**Saída esperada:**
```
Tables created successfully.
Admin user created: admin@admin.com / admin
```

**Se der erro:**
- Verifique se o MySQL está rodando
- Verifique as credenciais no arquivo `.env`
- Verifique se o banco de dados foi criado

---

## 🚀 Passo 5: Iniciar o Servidor

### 5.1. Iniciar Servidor PHP Built-in

**Windows (PowerShell ou CMD):**
```bash
php -S localhost:8000 -t public
```

**Você verá:**
```
PHP 8.x.x Development Server (http://localhost:8000) started
```

### 5.2. Acessar a Aplicação

Abra seu navegador e acesse:
```
http://localhost:8000
```

**Você deve ver a página inicial do Chinara PromoHub!**

---

## 🔑 Passo 6: Acessar Área Administrativa

### 6.1. Fazer Login

1. Acesse: `http://localhost:8000/staff/login`

2. Use as credenciais padrão:
   - **Email:** `admin@admin.com`
   - **Senha:** `admin`

3. Após o login, você será redirecionado para o Dashboard

### 6.2. ⚠️ IMPORTANTE - Alterar Senha

**Recomendado:** Crie um novo usuário admin ou altere a senha do admin padrão após o primeiro login.

---

## 🔐 Passo 7: Configurar Google OAuth (Opcional)

O Google OAuth é necessário apenas se você quiser que clientes façam login com Google.

### 7.1. Criar Projeto no Google Cloud

1. Acesse: https://console.cloud.google.com/
2. Crie um novo projeto ou selecione um existente
3. Vá em **APIs & Services** > **Credentials**

### 7.2. Criar Credenciais OAuth

1. Clique em **Create Credentials** > **OAuth client ID**
2. Configure a tela de consentimento OAuth (se necessário)
3. Tipo: **Web application**
4. Nome: `Chinara PromoHub`
5. **Authorized redirect URIs:**
   ```
   http://localhost:8000/auth/google/callback
   ```
6. Clique em **Create**

### 7.3. Copiar Credenciais

1. Copie o **Client ID**
2. Copie o **Client Secret**
3. Cole no arquivo `.env`:
   ```ini
   GOOGLE_CLIENT_ID=seu_client_id_aqui
   GOOGLE_CLIENT_SECRET=seu_client_secret_aqui
   ```

### 7.4. Reiniciar Servidor

Após alterar o `.env`, reinicie o servidor PHP:
1. Pare o servidor (Ctrl+C)
2. Inicie novamente:
   ```bash
   php -S localhost:8000 -t public
   ```

---

## ✅ Verificação Final

### Checklist:

- [ ] PHP instalado e funcionando (`php -v`)
- [ ] Composer instalado (`composer --version`)
- [ ] MySQL rodando
- [ ] Dependências instaladas (`composer install`)
- [ ] Arquivo `.env` criado e configurado
- [ ] Banco de dados criado
- [ ] Script `seed.php` executado com sucesso
- [ ] Servidor PHP rodando (`php -S localhost:8000 -t public`)
- [ ] Site acessível em `http://localhost:8000`
- [ ] Login administrativo funcionando

---

## 🐛 Solução de Problemas Comuns

### Erro: "Class not found"
**Solução:** Execute `composer install` novamente

### Erro: "Database connection failed"
**Solução:**
- Verifique se MySQL está rodando
- Verifique credenciais no `.env`
- Verifique se o banco existe

### Erro: "Table already exists"
**Solução:** O banco já foi inicializado. Isso é normal se você rodar `seed.php` novamente.

### Erro: "404 Not Found"
**Solução:**
- Certifique-se de estar usando `-t public` no comando do servidor
- Verifique se está acessando `http://localhost:8000` (não `http://localhost:8000/public`)

### Erro: "Permission denied" no upload
**Solução:**
- Certifique-se de que a pasta `public/uploads/` existe
- Dê permissão de escrita na pasta (Windows geralmente não precisa)

### Porta 8000 já em uso
**Solução:** Use outra porta:
```bash
php -S localhost:8080 -t public
```
E atualize `APP_URL` no `.env`

---

## 📱 Testando o PWA

1. Acesse o site no navegador
2. No Chrome/Edge, você verá um ícone de instalação na barra de endereço
3. Clique para instalar como aplicativo
4. O app será instalado e poderá ser aberto como um aplicativo standalone

---

## 🎯 Próximos Passos

1. **Criar sua primeira promoção:**
   - Acesse `/promotions/create`
   - Preencha os dados
   - Faça upload de uma imagem
   - Publique!

2. **Cadastrar clientes:**
   - Acesse `/clients`
   - Adicione clientes manualmente

3. **Personalizar:**
   - Edite os arquivos CSS em `public/assets/css/style.css`
   - Personalize as views em `app/views/`

---

## 📞 Suporte

Se encontrar problemas:
1. Verifique os logs de erro do PHP
2. Verifique o console do navegador (F12)
3. Certifique-se de que todas as dependências estão instaladas
4. Verifique se o MySQL está acessível

---

## 🎉 Pronto!

Seu projeto está rodando! Aproveite o Chinara PromoHub! 🚀
