<?php ob_start(); ?>

    <h1>Criar Nova PromoÃ§Ã£o</h1>
    
    <div class="card">
        <form method="POST" action="/promotions/store" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <label for="title">TÃ­tulo da PromoÃ§Ã£o *</label>
                <input type="text" name="title" id="title" required placeholder="Ex: Black Friday 2026">
            </div>

            <div class="row">
                <label for="slug">URL AmigÃ¡vel (slug) - Opcional</label>
                <input type="text" name="slug" id="slug" placeholder="ex: black-friday-2026">
                <small>Deixe em branco para gerar automaticamente.</small>
            </div>

            <div class="row">
                <label for="description">DescriÃ§Ã£o Completa</label>
                <textarea name="description" id="description" rows="5" placeholder="Detalhes da promoÃ§Ã£o, benefÃ­cios, etc."></textarea>
            </div>

            <div class="row">
                <label for="rules">Regras e CondiÃ§Ãµes</label>
                <textarea name="rules" id="rules" rows="3" placeholder="Ex: VÃ¡lido apenas para novos clientes..."></textarea>
            </div>

            <div class="row" style="display:flex; gap:1rem;">
                <div style="flex:1;">
                    <label for="start_date">Data InÃ­cio *</label>
                    <input type="date" name="start_date" id="start_date" required>
                </div>
                <div style="flex:1;">
                    <label for="end_date">Data Fim *</label>
                    <input type="date" name="end_date" id="end_date" required>
                </div>
            </div>

            <div class="row">
                <label for="image">Imagem de Capa (Banner)</label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>

            <div class="row">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="draft">Rascunho</option>
                    <option value="active">Ativa</option>
                    <option value="paused">Pausada</option>
                </select>
            </div>

            <div class="row" style="margin-top:1rem; display:flex; gap:2rem; align-items:center;">
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="is_highlighted" value="1"> Destaque?
                </label>
                
                <label style="cursor:pointer; display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="is_public" value="1" checked> VisÃ­vel no Site?
                </label>
            </div>

            <div style="margin-top:2rem;">
                <button type="submit" class="btn">Salvar PromoÃ§Ã£o</button>
                <a href="/promotions" class="btn btn-outline" style="margin-left:1rem;">Cancelar</a>
            </div>
        </form>
    </div>

<?php $content = ob_get_clean(); include __DIR__ . '/../../layouts/admin_layout.php'; ?>
