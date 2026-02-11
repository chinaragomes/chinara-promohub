<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Chinara PromoHub - Studio Chinara Gomes' ?></title>
    
    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#B76E79">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="/assets/img/icon-192.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        h1, h2, h3, .brand { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>

    <header class="header">
        <div class="container" style="display:flex; justify-content:space-between; align-items:center;">
            <a href="/" class="brand">
                <!-- If logo exists, insert img here -->
                <span>Studio Chinara Gomes</span>
            </a>
            
            <nav class="nav-links">
                <?php if(isset($_SESSION['client_id'])): ?>
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <img src="<?= $_SESSION['client_avatar'] ?? '' ?>" alt="User" style="width:32px; height:32px; border-radius:50%;">
                        <span style="display:none; @media(min-width:768px){display:inline;}"><?= explode(' ', $_SESSION['client_name'])[0] ?></span>
                        <a href="/logout" class="btn btn-outline" style="padding:0.25rem 0.5rem; font-size:0.8rem;">Sair</a>
                    </div>
                <?php else: ?>
                    <a href="/auth/google" class="btn btn-secondary">Entrar com Google</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container fade-in" style="min-height: 80vh; padding-top: 2rem;">
        <?php 
        // Display flash messages
        $success = flash('success');
        $error = flash('error');
        if ($success): ?>
            <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #f5c6cb;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($content)) echo $content; ?>
    </main>

    <footer style="background: white; padding: 2rem; text-align: center; margin-top: 2rem; border-top: 1px solid #eee;">
        <p>&copy; <?= date('Y') ?> Studio Chinara Gomes. Todos os direitos reservados.</p>
        <p style="font-size: 0.8rem; color: #888;">Chinara PromoHub</p>
    </footer>

    <!-- PWA Install Prompt -->
    <div id="install-prompt" style="display:none;">
        <div style="display:flex; flex-direction:column; gap:1rem;">
            <h3>Instalar Aplicativo</h3>
            <p>Instale o Chinara PromoHub para acesso rÃ¡pido Ã s promoÃ§Ãµes!</p>
            <button id="install-btn" class="btn">Instalar Agora</button>
            <button onclick="document.getElementById('install-prompt').style.display='none'" class="btn btn-outline">Agora nÃ£o</button>
        </div>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
