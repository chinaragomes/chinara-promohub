# 📍 Onde Colocar o Endereço do Repositório

## ✅ Arquivo Ajustado

O arquivo `docker-compose.portainer.yml` já foi ajustado para usar o repositório GitHub diretamente.

---

## 🔧 Onde Preencher

### Arquivo: `docker-compose.portainer.yml`

**Linha 6** - Substitua o placeholder:

```yaml
context: https://github.com/SEU_USUARIO/SEU_REPOSITORIO.git#main
```

### Exemplo Real:

Se seu repositório for:
- **Usuário:** `chinaragomes`
- **Repositório:** `csgpromo`
- **Branch:** `main`

Substitua por:
```yaml
context: https://github.com/chinaragomes/csgpromo.git#main
```

---

## 📝 Passo a Passo

1. **Abra o arquivo:** `docker-compose.portainer.yml`

2. **Localize a linha 6:**
   ```yaml
   context: https://github.com/SEU_USUARIO/SEU_REPOSITORIO.git#main
   ```

3. **Substitua:**
   - `SEU_USUARIO` → seu usuário do GitHub
   - `SEU_REPOSITORIO` → nome do seu repositório
   - `#main` → sua branch (geralmente `main` ou `master`)

4. **Salve o arquivo**

5. **Faça commit e push:**
   ```bash
   git add docker-compose.portainer.yml
   git commit -m "Configure GitHub repository in docker-compose"
   git push origin main
   ```

---

## 🚀 Como Usar no Portainer

1. **No Portainer:** Stacks > Add stack
2. **Escolha:** Web editor (não Repository)
3. **Cole o conteúdo** do `docker-compose.portainer.yml` (já com seu repositório)
4. **Configure variáveis de ambiente:**
   - `GOOGLE_CLIENT_ID`
   - `GOOGLE_CLIENT_SECRET`
5. **Deploy the stack**

---

## ⚠️ Importante

- ✅ O repositório deve ser **público** OU você precisa configurar autenticação no Portainer
- ✅ Certifique-se de que a **branch** existe (geralmente `main` ou `master`)
- ✅ O arquivo `Dockerfile` deve estar na **raiz** do repositório
- ✅ O arquivo `docker-compose.portainer.yml` deve estar na **raiz** do repositório

---

## 🔍 Verificação

Após preencher, a linha 6 deve ficar assim:

```yaml
context: https://github.com/chinaragomes/csgpromo.git#main
```

**NÃO deve ter:**
- ❌ `SEU_USUARIO`
- ❌ `SEU_REPOSITORIO`
- ❌ Espaços extras
- ❌ `.git` faltando

---

**Pronto!** Agora é só preencher e fazer push para o GitHub! 🚀
