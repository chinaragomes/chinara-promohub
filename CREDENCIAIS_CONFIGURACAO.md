# 🔐 Credenciais e Configurações - Chinara PromoHub

Este documento lista **TODOS** os locais onde você precisa preencher credenciais e configurações no projeto.

---

## 📋 Resumo Rápido

| Local | Obrigatório | Onde Configurar |
|-------|-------------|-----------------|
| **Banco de Dados MySQL** | ✅ Sim | Portainer (variáveis de ambiente) |
| **Google OAuth** | ⚠️ Opcional | Portainer (variáveis de ambiente) |
| **Usuário Admin** | ✅ Sim | Criado automaticamente pelo `seed.php` |
| **Domínio/URL** | ✅ Sim | `docker-compose.portainer.yml` |
| **Senha Admin** | ⚠️ Recomendado | Alterar após primeiro login |

---

## 1. 🗄️ Banco de Dados MySQL

### Onde configurar:
**Arquivo:** `docker-compose.portainer.yml` (linhas 14-18)

### Configurações atuais:
```yaml
environment:
  - DB_HOST=mysql                    # ✅ Já configurado (nome do serviço MySQL)
  - DB_PORT=3306                     # ✅ Já configurado
  - DB_DATABASE=chinara_promohub     # ✅ Já configurado
  - DB_USERNAME=root                 # ✅ Já configurado
  - DB_PASSWORD=3535376AjnnAjnn      # ✅ Já configurado (sua senha MySQL)
```

### ⚠️ Verificar:
- A senha `3535376AjnnAjnn` está correta? (mesma da sua stack MySQL)
- O banco `chinara_promohub` será criado automaticamente pelo `seed.php`

### Se usar `.env` local (desenvolvimento):
```ini
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chinara_promohub
DB_USERNAME=root
DB_PASSWORD=sua_senha_mysql
```

---

## 2. 🔐 Google OAuth 2.0

### Onde configurar:
**Arquivo:** `docker-compose.portainer.yml` (linhas 22-24)  
**No Portainer:** Variáveis de ambiente ao criar a stack

### Configurações necessárias:
```yaml
environment:
  - GOOGLE_CLIENT_ID=${GOOGLE_CLIENT_ID}              # ⚠️ PREENCHER
  - GOOGLE_CLIENT_SECRET=${GOOGLE_CLIENT_SECRET}      # ⚠️ PREENCHER
  - GOOGLE_REDIRECT_URI=https://promo.chinaragomes.com/auth/google/callback  # ✅ Já configurado
```

### Como obter:
1. Acesse: https://console.cloud.google.com/
2. Crie um projeto ou selecione existente
3. Vá em **APIs & Services** > **Credentials**
4. Clique em **Create Credentials** > **OAuth client ID**
5. Tipo: **Web application**
6. **Authorized redirect URIs:**
   ```
   https://promo.chinaragomes.com/auth/google/callback
   ```
7. Copie o **Client ID** e **Client Secret**

### No Portainer:
Ao criar a stack, configure as variáveis:
- `GOOGLE_CLIENT_ID` = seu_client_id_aqui
- `GOOGLE_CLIENT_SECRET` = seu_client_secret_aqui

### ⚠️ Importante:
- Se não configurar, o login com Google não funcionará
- O domínio no `GOOGLE_REDIRECT_URI` deve corresponder ao domínio configurado no Traefik

---

## 3. 🌐 Domínio e URL

### Onde configurar:
**Arquivo:** `docker-compose.portainer.yml` (linhas 19, 24, 33)

### Configurações atuais:
```yaml
environment:
  - APP_URL=https://promo.chinaragomes.com              # ⚠️ ALTERAR se necessário
  - GOOGLE_REDIRECT_URI=https://promo.chinaragomes.com/auth/google/callback  # ⚠️ ALTERAR se necessário

labels:
  - traefik.http.routers.chinara_promo.rule=Host(`promo.chinaragomes.com`)  # ⚠️ ALTERAR se necessário
```

### ⚠️ O que alterar:
1. **Se usar outro domínio:**
   - Altere `promo.chinaragomes.com` para seu domínio
   - Atualize em 3 lugares:
     - `APP_URL`
     - `GOOGLE_REDIRECT_URI`
     - `traefik.http.routers.chinara_promo.rule`

2. **Exemplo com outro domínio:**
   ```yaml
   - APP_URL=https://promocoes.seudominio.com
   - GOOGLE_REDIRECT_URI=https://promocoes.seudominio.com/auth/google/callback
   - traefik.http.routers.chinara_promo.rule=Host(`promocoes.seudominio.com`)
   ```

---

## 4. 👤 Usuário Administrador

### Onde configurar:
**Arquivo:** `seed.php` (linhas 24-25)

### Configurações atuais:
```php
$email = 'admin@admin.com';
$password = 'admin'; // Change this in production
```

### ⚠️ IMPORTANTE:
- **Email padrão:** `admin@admin.com`
- **Senha padrão:** `admin`
- **Ação recomendada:** Alterar a senha após o primeiro login
- **Ou alterar antes:** Edite o `seed.php` antes de executar

### Como alterar antes do deploy:
1. Edite `seed.php`:
   ```php
   $email = 'seu_email@exemplo.com';
   $password = 'sua_senha_forte_aqui';
   ```
2. Faça commit e push
3. Execute `php seed.php` no container

### Como alterar após o deploy:
1. Faça login com `admin@admin.com` / `admin`
2. Vá em **Usuários** > **Criar novo usuário** (ou edite o existente)
3. Ou altere a senha do admin atual

---

## 5. 🔧 Configurações da Aplicação

### Onde configurar:
**Arquivo:** `docker-compose.portainer.yml` (linhas 19-21)

### Configurações atuais:
```yaml
environment:
  - APP_URL=https://promo.chinaragomes.com
  - APP_DEBUG=false                    # ✅ Produção (não mostrar erros)
  - APP_ENV=production                 # ✅ Produção
```

### ⚠️ Para desenvolvimento local:
Se rodar localmente, crie `.env`:
```ini
APP_URL=http://localhost:8000
APP_DEBUG=true
APP_ENV=local
```

---

## 6. 📤 Upload de Imagens

### Onde configurar:
**Arquivo:** `config/config.php` (linhas 12-13)

### Configurações atuais:
```php
define('UPLOAD_MAX_SIZE', env('UPLOAD_MAX_SIZE', 5242880)); // 5MB default
define('UPLOAD_ALLOWED_TYPES', explode(',', env('UPLOAD_ALLOWED_TYPES', 'jpg,jpeg,png,gif,webp')));
```

### ⚠️ Se quiser alterar:
Adicione no `docker-compose.portainer.yml`:
```yaml
environment:
  - UPLOAD_MAX_SIZE=10485760  # 10MB
  - UPLOAD_ALLOWED_TYPES=jpg,jpeg,png,gif,webp,svg
```

---

## 📝 Checklist Completo

### Antes do Deploy no Portainer:

- [ ] **MySQL:** Verificar se a senha `3535376AjnnAjnn` está correta
- [ ] **Domínio:** Alterar `promo.chinaragomes.com` se necessário (3 lugares)
- [ ] **Google OAuth:** Obter Client ID e Client Secret
- [ ] **Admin:** Decidir se altera email/senha no `seed.php` antes

### No Portainer (ao criar stack):

- [ ] **Variável:** `GOOGLE_CLIENT_ID` = seu_client_id
- [ ] **Variável:** `GOOGLE_CLIENT_SECRET` = seu_client_secret
- [ ] **Volume:** Criar `chinara_promo_data`
- [ ] **Rede:** Verificar se `minha_rede` existe

### Após o Deploy:

- [ ] **Banco:** Executar `php seed.php` no container
- [ ] **Login:** Testar login admin (`admin@admin.com` / `admin`)
- [ ] **Senha:** Alterar senha do admin
- [ ] **Google OAuth:** Testar login com Google (se configurado)
- [ ] **Domínio:** Verificar se o site está acessível

---

## 🔒 Segurança

### ⚠️ NUNCA commite no GitHub:
- ❌ Arquivos `.env` com credenciais
- ❌ Senhas em texto plano
- ❌ Client Secrets do Google

### ✅ Use:
- ✅ Variáveis de ambiente no Portainer
- ✅ Secrets do Portainer (para produção)
- ✅ `.gitignore` já configurado para ignorar `.env`

---

## 📍 Resumo dos Arquivos

| Arquivo | O que configurar |
|---------|-----------------|
| `docker-compose.portainer.yml` | **Principal:** Todas as variáveis de ambiente |
| `seed.php` | Email e senha do admin (opcional alterar) |
| `config/config.php` | Configurações gerais (já configurado) |
| `.env` (local) | Para desenvolvimento local (não vai para Git) |
| **Portainer** | Variáveis de ambiente ao criar stack |

---

## 🎯 Configuração Mínima para Funcionar

**Mínimo necessário:**
1. ✅ MySQL já configurado (senha no docker-compose)
2. ✅ Domínio configurado (ou usar o padrão)
3. ⚠️ Google OAuth (opcional - pode configurar depois)

**Recomendado:**
- ✅ Alterar senha do admin após primeiro login
- ✅ Configurar Google OAuth para login de clientes

---

## 📞 Suporte

Se tiver dúvidas sobre alguma configuração, consulte:
- `GUIA_DOCKER_PORTAINER.md` - Guia completo de deploy
- `README.md` - Documentação geral
- `GUIA_INSTALACAO.md` - Guia de instalação local

---

**Última atualização:** 2024
