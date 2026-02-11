<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Studio Chinara Gomes</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; background: linear-gradient(135deg, var(--secondary-color), white); }
        .login-card { background: white; padding: 2.5rem; border-radius: 12px; box-shadow: var(--shadow); width: 100%; max-width: 400px; text-align: center; }
    </style>
</head>
<body>
    <div class="login-card fade-in">
        <h2 style="color: var(--primary-color);">Studio Chinara Gomes</h2>
        <p style="color: #888; margin-bottom: 2rem;">Acesso Gerencial</p>
        
        <?php if(isset($error)): ?>
            <div style="background: #ffe6e6; color: #d9534f; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/staff/login">
            <input type="email" name="email" placeholder="E-mail" required autofocus>
            <input type="password" name="password" placeholder="Senha" required>
            
            <button type="submit" class="btn" style="width: 100%;">Entrar</button>
        </form>
    </div>
</body>
</html>
