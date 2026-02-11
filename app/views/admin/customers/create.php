<?php ob_start(); ?>

    <h1>Cadastrar Novo Cliente</h1>
    
    <div class="card">
        <form method="POST" action="/clients/store">
            <?= csrf_field() ?>

            <div class="row">
                <label for="name">Nome Completo *</label>
                <input type="text" name="name" id="name" required placeholder="Nome do cliente">
            </div>

            <div class="row" style="display:flex; gap:1rem; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label for="phone">Telefone / WhatsApp</label>
                    <input type="text" name="phone" id="phone" placeholder="(99) 99999-9999">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" placeholder="cliente@email.com">
                </div>
            </div>

            <div class="row" style="display:flex; gap:1rem; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label for="birth_date">Data de Nascimento</label>
                    <input type="date" name="birth_date" id="birth_date">
                </div>
                <div style="flex:1; min-width:200px;">
                    <label for="cpf_cnpj">CPF (Opcional)</label>
                    <input type="text" name="cpf_cnpj" id="cpf_cnpj">
                </div>
            </div>

            <div class="row">
                <label for="address">EndereÃ§o Completo</label>
                <textarea name="address" id="address" rows="2" placeholder="Rua, NÃºmero, Bairro, Cidade..."></textarea>
            </div>

            <div class="row">
                <label for="observations">ObservaÃ§Ãµes</label>
                <textarea name="observations" id="observations" rows="3" placeholder="RestriÃ§Ãµes, preferÃªncias, histÃ³rico..."></textarea>
            </div>

            <div class="row">
                <label for="tags">Tags (separadas por vÃ­rgula)</label>
                <input type="text" name="tags" id="tags" placeholder="vip, estetica, cabelo...">
            </div>

            <div style="margin-top:2rem;">
                <button type="submit" class="btn">Salvar Cliente</button>
                <a href="/clients" class="btn btn-outline" style="margin-left:1rem;">Cancelar</a>
            </div>
        </form>
    </div>

<?php $content = ob_get_clean(); include __DIR__ . '/../../layouts/admin_layout.php'; ?>
