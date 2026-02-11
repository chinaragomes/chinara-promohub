<?php ob_start(); ?>

<div class="row" style="display:flex; justify-content:space-between; align-items:center;">
    <h1>Gerenciar PromoÃ§Ãµes</h1>
    <a href="/promotions/create" class="btn">Nova PromoÃ§Ã£o</a>
</div>

<div class="card" style="overflow-x: auto;">
    <form method="GET" style="display:flex; gap:10px; margin-bottom:1rem;">
        <input type="text" name="search" placeholder="Buscar promoÃ§Ã£o..." value="<?= $_GET['search'] ?? '' ?>" style="flex:1;">
        <select name="status">
            <option value="">Status...</option>
            <option value="active">Ativa</option>
            <option value="draft">Rascunho</option>
            <option value="paused">Pausada</option>
            <option value="expired">Expirada</option>
        </select>
        <button type="submit" class="btn btn-outline">Filtrar</button>
    </form>
    
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #eee;">
                <th style="text-align:left; padding:10px;">TÃ­tulo</th>
                <th style="text-align:left; padding:10px;">Start</th>
                <th style="text-align:left; padding:10px;">End</th>
                <th style="text-align:left; padding:10px;">Status</th>
                <th style="text-align:right; padding:10px;">AÃ§Ãµes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($promotions as $promo): ?>
            <tr style="border-bottom: 1px solid #f9f9f9;">
                <td style="padding:10px; font-weight:bold;"><?= htmlspecialchars($promo['title']) ?></td>
                <td style="padding:10px; font-size:0.9rem; color:#666;"><?= date('d/m/Y', strtotime($promo['start_date'])) ?></td>
                <td style="padding:10px; font-size:0.9rem; color:#666;"><?= date('d/m/Y', strtotime($promo['end_date'])) ?></td>
                <td style="padding:10px;">
                    <span style="padding:4px 8px; border-radius:4px; font-size:0.8rem; background: <?= $promo['status'] === 'active' ? '#dff0d8' : ($promo['status'] === 'draft' ? '#fcf8e3' : '#f2dede') ?>; color: <?= $promo['status'] === 'active' ? '#3c763d' : ($promo['status'] === 'draft' ? '#8a6d3b' : '#a94442') ?>;">
                        <?= ucfirst($promo['status']) ?>
                    </span>
                    <?php if($promo['is_public']): ?>
                        <span style="font-size:0.8rem; margin-left:5px;">ðŸ‘ Helper</span>
                    <?php endif; ?>
                </td>
                <td style="text-align:right; padding:10px;">
                    <a href="/promotions/edit/<?= $promo['id'] ?>" class="btn btn-outline" style="padding: 4px 10px; font-size:0.8rem;">Editar</a>
                    <a href="/promo/<?= $promo['slug'] ?>" target="_blank" style="padding: 4px 10px; font-size:0.8rem; color:#666;">Ver</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../../layouts/admin_layout.php'; ?>
