<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Chinara Gomes</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--white); border-right: 1px solid #eee; padding: 2rem 1rem; }
        .content { flex: 1; padding: 2rem; background: #f8f9fa; }
        .nav-item { display: block; padding: 0.75rem 1rem; color: #666; border-radius: 8px; margin-bottom: 0.5rem; transition: background 0.2s; }
        .nav-item:hover, .nav-item.active { background: var(--secondary-color); color: var(--primary-color); }
        .header-mobile { display: none; padding: 1rem; background: white; border-bottom: 1px solid #eee; align-items: center; justify-content: space-between; }
        
        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }
            .sidebar { display: none; width: 100%; }
            .sidebar.open { display: block; }
            .header-mobile { display: flex; }
        }
    </style>
</head>
<body>

    <div class="header-mobile">
        <span class="brand">Chinara Admin</span>
        <button onclick="document.querySelector('.sidebar').classList.toggle('open')" style="background:none; border:none; font-size:1.5rem;">â˜°</button>
    </div>

    <div class="admin-wrapper">
        <aside class="sidebar">
            <h2 style="margin-bottom: 2rem; padding-left: 1rem; color: var(--primary-color);">Chinara Admin</h2>
            <nav>
                <a href="/dashboard" class="nav-item">Dashboard</a>
                <a href="/promotions" class="nav-item">PromoÃ§Ãµes</a>
                <a href="/clients" class="nav-item">Clientes (Interno)</a>
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="/users" class="nav-item">UsuÃ¡rios do Sistema</a>
                <?php endif; ?>
                <a href="/logout" class="nav-item" style="margin-top: 2rem; color: red;">Sair</a>
            </nav>
        </aside>
        
        <main class="content">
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
    </div>

</body>
</html>
