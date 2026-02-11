# ⚡ Comandos Rápidos - Chinara PromoHub

Guia rápido de comandos essenciais para trabalhar com o projeto.

---

## 🚀 Iniciar o Projeto

### Servidor de Desenvolvimento
```bash
php -S localhost:8000 -t public
```

### Servidor em outra porta
```bash
php -S localhost:8080 -t public
```

---

## 📦 Gerenciamento de Dependências

### Instalar dependências
```bash
composer install
```

### Atualizar dependências
```bash
composer update
```

### Verificar dependências
```bash
composer show
```

---

## 🗄️ Banco de Dados

### Criar banco de dados
```sql
CREATE DATABASE chinara_promohub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Executar seed (criar tabelas e admin)
```bash
php seed.php
```

### Conectar ao MySQL
```bash
mysql -u root -p
```

### Backup do banco
```bash
mysqldump -u root -p chinara_promohub > backup.sql
```

### Restaurar banco
```bash
mysql -u root -p chinara_promohub < backup.sql
```

---

## 🔧 Configuração

### Criar arquivo .env
```bash
# Windows PowerShell
Copy-Item .env.example .env

# Linux/Mac
cp .env.example .env
```

### Editar .env
Use seu editor favorito:
```bash
# Windows
notepad .env

# Linux/Mac
nano .env
# ou
vim .env
```

---

## 🧹 Limpeza

### Limpar cache do Composer
```bash
composer clear-cache
```

### Remover vendor e reinstalar
```bash
rm -rf vendor
composer install
```

### Limpar uploads antigos
```bash
# Windows PowerShell
Remove-Item public\uploads\* -Recurse -Force

# Linux/Mac
rm -rf public/uploads/*
```

---

## 🔍 Verificações

### Verificar versão do PHP
```bash
php -v
```

### Verificar versão do Composer
```bash
composer --version
```

### Verificar extensões PHP necessárias
```bash
php -m | findstr -i "pdo mysql mbstring"
```

### Verificar se MySQL está rodando
```bash
# Windows
netstat -an | findstr :3306

# Linux/Mac
netstat -an | grep :3306
```

---

## 🐛 Debug

### Ver erros do PHP
No arquivo `.env`, certifique-se de ter:
```ini
APP_DEBUG=true
```

### Ver logs do servidor
Os erros aparecem no terminal onde o servidor está rodando.

### Testar conexão com banco
```bash
php -r "require 'vendor/autoload.php'; require 'app/core/Database.php'; use App\Core\Database; try { \$db = Database::getInstance()->getConnection(); echo 'Conexão OK!'; } catch (Exception \$e) { echo 'Erro: ' . \$e->getMessage(); }"
```

---

## 📱 URLs Importantes

### Públicas
- **Home:** http://localhost:8000/
- **Promoção:** http://localhost:8000/promo/nome-da-promocao
- **Login Google:** http://localhost:8000/auth/google

### Administrativas
- **Login:** http://localhost:8000/staff/login
- **Dashboard:** http://localhost:8000/dashboard
- **Promoções:** http://localhost:8000/promotions
- **Clientes:** http://localhost:8000/clients
- **Usuários:** http://localhost:8000/users

---

## 🔑 Credenciais Padrão

### Admin
- **Email:** admin@admin.com
- **Senha:** admin

⚠️ **Altere após o primeiro login!**

---

## 📝 Estrutura de Comandos por Tarefa

### Primeira Instalação
```bash
# 1. Instalar dependências
composer install

# 2. Criar .env
Copy-Item .env.example .env  # Windows
# ou
cp .env.example .env  # Linux/Mac

# 3. Editar .env (configure banco de dados)

# 4. Criar banco no MySQL
mysql -u root -p
CREATE DATABASE chinara_promohub;

# 5. Executar seed
php seed.php

# 6. Iniciar servidor
php -S localhost:8000 -t public
```

### Desenvolvimento Diário
```bash
# Iniciar servidor
php -S localhost:8000 -t public

# Em outro terminal, se necessário:
# Ver logs, fazer backup, etc.
```

### Deploy/Produção
```bash
# 1. Atualizar dependências
composer install --no-dev --optimize-autoloader

# 2. Configurar .env para produção
APP_DEBUG=false
APP_ENV=production

# 3. Configurar servidor web (Apache/Nginx)
# Ver documentação do servidor web
```

---

## 💡 Dicas

### Parar o servidor
Pressione `Ctrl+C` no terminal onde o servidor está rodando.

### Rodar em background (Linux/Mac)
```bash
php -S localhost:8000 -t public > server.log 2>&1 &
```

### Verificar porta em uso
```bash
# Windows
netstat -ano | findstr :8000

# Linux/Mac
lsof -i :8000
```

---

## 🆘 Problemas Comuns

### Porta já em uso
```bash
# Use outra porta
php -S localhost:8080 -t public
```

### Erro de permissão (Linux/Mac)
```bash
chmod -R 755 public/uploads
```

### Composer não encontrado
```bash
# Reinstale o Composer ou adicione ao PATH
```

---

**Dica:** Mantenha este arquivo salvo para referência rápida! 📌
