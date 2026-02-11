<?php ob_start(); ?>

<div style="text-align:center; padding: 2rem 0; background: linear-gradient(135deg, var(--secondary-color), white); margin-bottom: 2rem; border-radius: 12px;">
    <h1 style="color: var(--primary-color);">PromoÃ§Ãµes Exclusivas</h1>
    <p style="font-size: 1.1rem; color: #666;">Aproveite nossos tratamentos e pacotes especiais.</p>
</div>

<div class="grid">
    <?php if(empty($promotions)): ?>
        <div style="grid-column: 1 / -1; text-align: center; color: #888;">
            <p>Nenhuma promoÃ§Ã£o ativa no momento. Fique ligada!</p>
        </div>
    <?php else: ?>
        <?php foreach($promotions as $promo): ?>
            <div class="card">
                <?php if($promo['image_url']): ?>
                    <img src="<?= htmlspecialchars($promo['image_url']) ?>" alt="<?= htmlspecialchars($promo['title']) ?>" style="width:100%; height:200px; object-fit:cover; border-radius: 8px;">
                <?php else: ?>
                    <div style="width:100%; height:200px; background: #eee; border-radius: 8px; display:flex; align-items:center; justify-content:center; color:#999;">
                        Sem imagem
                    </div>
                <?php endif; ?>
                
                <div style="padding: 1rem 0;">
                    <?php if($promo['is_highlighted']): ?>
                        <span style="background: var(--accent-color); color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase;">Destaque</span>
                    <?php endif; ?>
                    <h3 style="margin-top: 0.5rem;"><a href="/promo/<?= htmlspecialchars($promo['slug']) ?>"><?= htmlspecialchars($promo['title']) ?></a></h3>
                    <p style="color: #666; font-size: 0.9rem; mb-2"><?= substr(strip_tags($promo['description']), 0, 100) ?>...</p>
                    <div style="margin-top: 1rem;">
                        <a href="/promo/<?= htmlspecialchars($promo['slug']) ?>" class="btn btn-outline" style="width:100%; display:block; text-align:center;">Ver Detalhes</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/main.php'; ?>
