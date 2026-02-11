# 🐳 Guia Docker + Portainer - Chinara PromoHub

## 📋 Pré-requisitos

- Portainer instalado e configurado
- Stack MySQL existente (já configurada)
- Traefik configurado
- Rede `minha_rede` existente

## 🚀 Deploy no Portainer

### Passo 1: Criar Volume (se ainda não existe)

1. No Portainer, vá em **Volumes**
2. Clique em **Add volume**
3. Nome: `chinara_promo_data`
4. Clique em **Create the volume**

### Passo 2: Criar Stack via GitHub

1. No Portainer, vá em **Stacks**
2. Clique em **Add stack**
3. Nome da stack: `chinara-promohub`
4. Escolha **Repository** (não Web editor)
5. Preencha:
   - **Repository URL:** `https://github.com/SEU_USUARIO/csgpromo.git`
   - **Compose path:** `docker-compose.portainer.yml`
   - **Branch:** `main` (ou sua branch principal)
   - **Auto-update:** Ative se quiser atualizações automáticas
6. Configure as variáveis de ambiente:
   - `GOOGLE_CLIENT_ID` - Seu Client ID do Google OAuth
   - `GOOGLE_CLIENT_SECRET` - Seu Client Secret do Google OAuth
7. Clique em **Deploy the stack**

### Passo 3: Inicializar Banco de Dados

Após o deploy:

1. Vá em **Containers**
2. Encontre o container `chinara_promo`
3. Clique em **Console** (ou **>_ Exec**)
4. Execute:
   ```bash
   php seed.php
   ```

### Passo 4: Acessar Aplicação

- **URL:** https://promo.chinaragomes.com
- **Admin:** https://promo.chinaragomes.com/staff/login
- **Credenciais padrão:**
  - Email: `admin@admin.com`
  - Senha: `admin`

⚠️ **IMPORTANTE:** Altere a senha do admin após o primeiro login!

## 🔧 Configurações

### Alterar Domínio

Edite o arquivo `docker-compose.portainer.yml` no GitHub e altere:
- `promo.chinaragomes.com` para seu domínio
- `GOOGLE_REDIRECT_URI` para o novo domínio
- Depois faça "Pull and redeploy" no Portainer

### Variáveis de Ambiente

As variáveis podem ser configuradas:
- **No Portainer:** Ao criar/editar a stack (Editor > Environment variables)
- **Via Secrets:** Para maior segurança (recomendado em produção)

### Recursos

Ajuste os recursos (CPU/Memória) no `docker-compose.portainer.yml` conforme necessário.

## 📝 Comandos Úteis

### Ver logs
No Portainer: **Containers** > `chinara_promo` > **Logs**

### Executar comandos
No Portainer: **Containers** > `chinara_promo` > **Console**

### Rebuild da stack
1. **Stacks** > `chinara-promohub` > **Editor**
2. Faça as alterações ou clique em **Pull and redeploy**
3. Clique em **Update the stack**

### Atualizar código do GitHub
1. Faça push das alterações para o GitHub
2. No Portainer: **Stacks** > `chinara-promohub` > **Editor**
3. Clique em **Pull and redeploy**

## 🔒 Segurança

- ✅ Use secrets do Portainer para credenciais sensíveis
- ✅ Altere senhas padrão
- ✅ Configure `APP_DEBUG=false` em produção
- ✅ Use HTTPS (já configurado via Traefik)
- ✅ Não commite arquivos `.env` no GitHub

## 🐛 Troubleshooting

### Container não inicia
- Verifique os logs no Portainer
- Verifique se o volume `chinara_promo_data` existe
- Verifique se a rede `minha_rede` existe

### Erro de conexão com banco
- Verifique se o MySQL está rodando
- Verifique as credenciais no docker-compose
- Verifique se o banco `chinara_promohub` existe
- Teste conexão: `mysql -h mysql -u root -p3535376AjnnAjnn`

### Erro 404 no Traefik
- Verifique se o domínio está correto
- Verifique se o Traefik está configurado corretamente
- Verifique os logs do Traefik
- Verifique se o DNS aponta para o servidor

### Erro de build
- Verifique se o Dockerfile está correto
- Verifique se o repositório GitHub está acessível
- Verifique os logs de build no Portainer

## 📊 Estrutura

```
csgpromo/
├── Dockerfile                    ✅
├── docker-compose.portainer.yml  ✅
├── .dockerignore                ✅
├── .gitignore                   ✅
├── public/
│   └── .htaccess                ✅ (já existe)
└── ... (resto dos arquivos)
```

## ✅ Checklist de Deploy

- [ ] Código enviado para o GitHub
- [ ] Volume `chinara_promo_data` criado no Portainer
- [ ] Stack criada no Portainer usando Repository
- [ ] Variáveis de ambiente configuradas (GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET)
- [ ] Stack deployada com sucesso
- [ ] Banco de dados inicializado (`php seed.php`)
- [ ] Aplicação acessível via domínio
- [ ] Login admin funcionando
- [ ] Senha admin alterada

## 🔄 Fluxo de Atualização

1. **Fazer alterações no código local**
2. **Commit e push para GitHub:**
   ```bash
   git add .
   git commit -m "Descrição das alterações"
   git push origin main
   ```
3. **No Portainer:**
   - Vá em **Stacks** > `chinara-promohub`
   - Clique em **Editor**
   - Clique em **Pull and redeploy**
   - Aguarde o rebuild e restart

---

**Pronto para produção!** 🚀
