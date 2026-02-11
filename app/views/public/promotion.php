<?php ob_start(); ?>

<div class="container fade-in" style="max-width: 800px; margin: 0 auto; background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow); position: relative;">
    
    <!-- Header with Image -->
    <?php if($promotion['image_url']): ?>
        <img src="<?= htmlspecialchars($promotion['image_url']) ?>" alt="<?= htmlspecialchars($promotion['title']) ?>" 
             style="width:100%; height:400px; object-fit:cover; border-radius: 12px; margin-bottom: 2rem;">
    <?php endif; ?>

    <h1 style="text-align: center; margin-bottom: 1rem; color: var(--primary-color);">
        <?= htmlspecialchars($promotion['title']) ?>
    </h1>

    <div style="text-align: center; color: #666; margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
        <span>VÃ¡lida atÃ©: <strong><?= date('d/m/Y', strtotime($promotion['end_date'])) ?></strong></span>
    </div>

    <!-- Content -->
    <div style="font-size: 1.1rem; line-height: 1.8; color: var(--text-color);">
        <?= nl2br(htmlspecialchars($promotion['description'])) ?>
    </div>

    <!-- Rules / Conditions -->
    <?php if($promotion['rules']): ?>
        <div style="background: var(--bg-color); padding: 1.5rem; border-radius: 8px; margin-top: 2rem; border-left: 4px solid var(--accent-color);">
            <h3 style="margin-top:0; color: var(--accent-color);">CondiÃ§Ãµes e Regras</h3>
            <?= nl2br(htmlspecialchars($promotion['rules'])) ?>
        </div>
    <?php endif; ?>

    <!-- Action Button -->
    <div style="margin-top: 3rem; text-align: center;">
        <?php if(!isset($_SESSION['client_id'])): ?>
            <p style="margin-bottom: 1rem;">Para participar desta promoÃ§Ã£o, faÃ§a login com sua conta Google.</p>
            <a href="/auth/google" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.2rem;">Entrar para Participar</a>
        <?php else: ?>
            <p style="margin-bottom: 1rem; color: green;">VocÃª estÃ¡ logado como <?= $_SESSION['client_name'] ?>.</p>
            <!-- Here you would link to a redeem logic or simply show instructions -->
            <button class="btn btn-primary" onclick="alert('Funcionalidade de resgate serÃ¡ implementada em futuras versÃµes!')">
                Resgatar PromoÃ§Ã£o
            </button>
        <?php endif; ?>
    </div>
    
    <div style="text-align: center; margin-top: 2rem;">
        <a href="/" style="color: #999; text-decoration: underline;">Voltar para todas as promoÃ§Ãµes</a>
    </div>

</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/main.php'; ?>
