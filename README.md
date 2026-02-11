# Chinara PromoHub

Bem-vindo ao **Chinara PromoHub**, a aplicação oficial de gerenciamento de promoções e clientes do **Studio Chinara Gomes**.

Esta aplicação foi desenvolvida sob medida para oferecer uma experiência "mobile-first", elegante e funcional, permitindo que o estúdio gerencie suas promoções e que as clientes acessem ofertas exclusivas de forma rápida e segura.

## 🚀 Tecnologias Utilizadas

*   **Backend:** PHP 8.2+ (Moderno, Orientado a Objetos, sem frameworks pesados)
*   **Banco de Dados:** MySQL 8+ (PDO para segurança)
*   **Frontend:** HTML5, CSS3 (Variáveis CSS, CSS Grid/Flexbox), JavaScript Vanilla
*   **Autenticação:** Google OAuth 2.0 (para clientes) + Sessão PHP segura (para staff)
*   **PWA (Progressive Web App):** Instalável no Android, iOS e Desktop

## 📋 Pré-requisitos

Certifique-se de ter instalado em sua máquina:
*   PHP >= 8.0
*   Composer (Gerenciador de dependências PHP)
*   MySQL Server
*   Servidor Web (Apache/Nginx) ou PHP Built-in Server

## ⚙️ Instalação e Configuração

### 🚀 Instalação Rápida (Windows)

1. **Execute o script de instalação:**
   ```powershell
   .\INSTALAR_RAPIDO.ps1
   ```

2. **Siga os passos indicados pelo script**

### 📖 Instalação Manual

Para um guia detalhado passo a passo, consulte: **[GUIA_INSTALACAO.md](GUIA_INSTALACAO.md)**

**Resumo rápido:**

1.  **Instale as dependências:**
    ```bash
    composer install
    ```

2.  **Configure o ambiente:**
    *   Crie o arquivo `.env` na raiz do projeto
    *   Configure suas credenciais de banco de dados:
    ```ini
    DB_DATABASE=chinara_promohub
    DB_USERNAME=root
    DB_PASSWORD=sua_senha
    APP_URL=http://localhost:8000
    ```

3.  **Inicialize o Banco de Dados:**
    *   Crie o banco de dados `chinara_promohub` no MySQL
    *   Execute o script de seed:
    ```bash
    php seed.php
    ```

4.  **Google OAuth (Opcional):**
    *   Crie um projeto no [Google Cloud Console](https://console.cloud.google.com/)
    *   Configure credenciais OAuth
    *   Adicione `http://localhost:8000/auth/google/callback` nas URIs autorizadas
    *   Adicione as credenciais no arquivo `.env`

## ▶️ Como Rodar

Para rodar localmente usando o servidor embutido do PHP:

```bash
php -S localhost:8000 -t public
```

Acesse: [http://localhost:8000](http://localhost:8000)

## 🔑 Acesso Administrativo

*   **URL:** `/staff/login`
*   **Email:** `admin@admin.com`
*   **Senha:** `admin`

(Recomendamos alterar a senha imediatamente após o primeiro login ou editar o `seed.php` antes de rodar).

## 📱 PWA (Instalação no Celular/PC)

O sistema é um **Progressive Web App**.

*   **No Android (Chrome/Edge):** Ao acessar o site, um aviso "Adicionar Chinara PromoHub à tela inicial" aparecerá. Ou clique no botão "Instalar Agora" no rodapé.
*   **No iOS (Safari):** Toque no botão "Compartilhar" e selecione "Adicionar à Tela de Início".
*   **No Desktop (Chrome/Edge):** Um ícone de instalação (+) aparecerá na barra de endereço.

## 🎨 Design e Branding

O design segue a identidade visual do **Studio Chinara Gomes**:
*   Tons de **Rose Gold (#B76E79)** e **Dourado (#D4AF37)**.
*   Tipografia elegante (**Outfit** e **Playfair Display**).
*   Interface limpa e acolhedora, focada no público feminino.

## 🛠 Estrutura do Projeto

*   `app/` - Contém a lógica (Models, Views, Controllers).
*   `public/` - Arquivos acessíveis via web (CSS, JS, Imagens, index.php).
*   `config/` - Arquivos de configuração.
*   `database/` - Scripts SQL.
*   `routes/` - Definição de rotas.

---

Desenvolvido por **Antigravity** com foco em performance e experiência do usuário.
