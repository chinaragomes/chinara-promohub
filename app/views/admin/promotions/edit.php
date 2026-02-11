<?php ob_start(); ?>

    <h1>Editar PromoÃ§Ã£o: <?= htmlspecialchars($promotion['title']) ?></h1>
    
    <div class="card">
        <form method="POST" action="/promotions/update/<?= $promotion['id'] ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <label for="title">TÃ­tulo da PromoÃ§Ã£o *</label>
                <input type="text" name="title" id="title" required value="<?= htmlspecialchars($promotion['title']) ?>">
            </div>

            <div class="row">
                <label for="slug">URL AmigÃ¡vel (slug)</label>
                <input type="text" name="slug" id="slug" value="<?= htmlspecialchars($promotion['slug']) ?>">
                <small>Deixe em branco para usar o atual. Se mudar, a antiga URL pode quebrar.</small>
            </div>

            <div class="row">
                <label for="description">DescriÃ§Ã£o Completa</label>
                <textarea name="description" id="description" rows="5"><?= htmlspecialchars($promotion['description']) ?></textarea>
            </div>

            <div class="row">
                <label for="rules">Regras e CondiÃ§Ãµes</label>
                <textarea name="rules" id="rules" rows="3"><?= htmlspecialchars($promotion['rules']) ?></textarea>
            </div>

            <div class="row" style="display:flex; gap:1rem;">
                <div style="flex:1;">
                    <label for="start_date">Data InÃ­cio *</label>
                    <input type="date" name="start_date" id="start_date" required value="<?= $promotion['start_date'] ?>">
                </div>
                <div style="flex:1;">
                    <label for="end_date">Data Fim *</label>
                    <input type="date" name="end_date" id="end_date" required value="<?= $promotion['end_date'] ?>">
                </div>
            </div>

            <div class="row">
                <label for="image">Atualizar Imagem (Opcional)</label>
                <input type="file" name="image" id="image" accept="image/*">
                <?php if($promotion['image_url']): ?>
                    <p>Imagem atual: <a href="<?= $promotion['image_url'] ?>" target="_blank">Ver</a></p>
                <?php endif; ?>
            </div>

            <div class="row">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="draft" <?= $promotion['status'] === 'draft' ? 'selected' : '' ?>>Rascunho</option>
                    <option value="active" <?= $promotion['status'] === 'active' ? 'selected' : '' ?>>Ativa</option>
                    <option value="paused" <?= $promotion['status'] === 'paused' ? 'selected' : '' ?>>Pausada</option>
                    <option value="expired" <?= $promotion['status'] === 'expired' ? 'selected' : '' ?>>Expirada</option>
                    <option value="canceled" <?= $promotion['status'] === 'canceled' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>

            <div class="row" style="margin-top:1rem; display:flex; gap:2rem; align-items:center;">
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="is_highlighted" value="1" <?= $promotion['is_highlighted'] ? 'checked' : '' ?>> Destaque?
                </label>
                
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="is_public" value="1" <?= $promotion['is_public'] ? 'checked' : '' ?>> VisÃ­vel no Site?
                </label>
            </div>

            <div style="margin-top:2rem; display:flex; justify-content:space-between;">
                <div>
                    <button type="submit" class="btn">Atualizar PromoÃ§Ã£o</button>
                    <a href="/promotions" class="btn btn-outline" style="margin-left:1rem;">Voltar</a>
                </div>
            </div>
        </form>
    </div>

<?php $content = ob_get_clean(); include __DIR__ . '/../../layouts/admin_layout.php'; ?>
