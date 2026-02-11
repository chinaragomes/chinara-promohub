<?php ob_start(); ?>

    <h1>Editar Cliente: <?= htmlspecialchars($customer['name']) ?></h1>
    
    <div class="card">
        <form method="POST" action="/clients/update/<?= $customer['id'] ?>">
            <?= csrf_field() ?>

            <div class="row">
                <label for="name">Nome Completo *</label>
                <input type="text" name="name" id="name" required value="<?= htmlspecialchars($customer['name']) ?>">
            </div>

            <div class="row" style="display:flex; gap:1rem; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label for="phone">Telefone / WhatsApp</label>
                    <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($customer['phone']) ?>">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" value="<?= htmlspecialchars($customer['email']) ?>">
                </div>
            </div>

            <div class="row" style="display:flex; gap:1rem; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label for="birth_date">Data de Nascimento</label>
                    <input type="date" name="birth_date" id="birth_date" value="<?= $customer['birth_date'] ?>">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label for="cpf_cnpj">CPF (Opcional)</label>
                    <input type="text" name="cpf_cnpj" id="cpf_cnpj" value="<?= htmlspecialchars($customer['cpf_cnpj']) ?>">
                </div>
            </div>

            <div class="row">
                <label for="address">EndereÃ§o Completo</label>
                <textarea name="address" id="address" rows="2"><?= htmlspecialchars($customer['address']) ?></textarea>
            </div>

            <div class="row">
                <label for="observations">ObservaÃ§Ãµes</label>
                <textarea name="observations" id="observations" rows="3"><?= htmlspecialchars($customer['observations']) ?></textarea>
            </div>

            <div class="row">
                <label for="tags">Tags (separadas por vÃ­rgula)</label>
                <input type="text" name="tags" id="tags" value="<?= htmlspecialchars($customer['tags']) ?>">
            </div>

            <div style="margin-top:2rem;">
                <button type="submit" class="btn">Atualizar Cliente</button>
                <a href="/clients" class="btn btn-outline" style="margin-left:1rem;">Cancelar</a>
            </div>
        </form>
    </div>

<?php $content = ob_get_clean(); include __DIR__ . '/../../layouts/admin_layout.php'; ?>
