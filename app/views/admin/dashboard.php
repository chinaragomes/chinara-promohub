<?php ob_start(); ?>

<h1 style="color: var(--primary-color); margin-bottom: 2rem;">Dashboard</h1>

<div class="dashboard-stats">
    <div class="stat-card fade-in">
        <span class="stat-number"><?= $stats['active_promotions'] ?></span>
        <p>PromoÃ§Ãµes Ativas</p>
    </div>
    <div class="stat-card fade-in">
        <span class="stat-number"><?= $stats['total_customers'] ?? 0 ?></span>
        <p>Clientes Cadastrados</p>
    </div>
    <div class="stat-card fade-in">
        <span class="stat-number" style="color: #666; font-size: 2rem;"><?= $stats['total_promotions'] ?></span>
        <p>Total PromoÃ§Ãµes</p>
    </div>
</div>

<div class="card fade-in" style="margin-top: 2rem;">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h3>AÃ§Ãµes RÃ¡pidas</h3>
        <a href="/promotions/create" class="btn btn-outline" style="font-size: 0.9rem;">+ Nova PromoÃ§Ã£o</a>
    </div>
    
    <div style="margin-top: 1rem; color: #666;">
        <p>Bem-vinda de volta!</p>
        <p>Gerencie promoÃ§Ãµes, visualize clientes ou atualize conteÃºdos do site.</p>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../../layouts/admin_layout.php'; ?>
