<?php ob_start(); ?>

<div class="row" style="display:flex; justify-content:space-between; align-items:center;">
    <h1>Gerenciar Clientes Internos</h1>
    <a href="/clients/create" class="btn">Novo Cliente</a>
</div>

<div class="card" style="overflow-x: auto;">
    <form method="GET" style="display:flex; gap:10px; margin-bottom:1rem;">
        <input type="text" name="search" placeholder="Nome, telefone ou e-mail..." value="<?= $_GET['search'] ?? '' ?>" style="flex:1;">
        <button type="submit" class="btn btn-outline">Buscar</button>
    </form>
    
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #eee;">
                <th style="padding:10px; text-align:left;">Nome</th>
                <th style="padding:10px; text-align:left;">Telefone/Zap</th>
                <th style="padding:10px; text-align:left;">E-mail</th>
                <th style="padding:10px; text-align:left;">Cadastrado Em</th>
                <th style="padding:10px; text-align:right;">AÃ§Ãµes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($customers as $client): ?>
            <tr style="border-bottom: 1px solid #f9f9f9;">
                <td style="padding:10px; font-weight:bold;"><?= htmlspecialchars($client['name']) ?></td>
                <td style="padding:10px;"><?= htmlspecialchars($client['phone']) ?></td>
                <td style="padding:10px;"><?= htmlspecialchars($client['email']) ?></td>
                <td style="padding:10px; color:#666; font-size:0.9rem;"><?= date('d/m/Y', strtotime($client['created_at'])) ?></td>
                <td style="padding:10px; text-align:right;">
                    <a href="/clients/edit/<?= $client['id'] ?>" class="btn btn-outline" style="padding: 4px 10px; font-size:0.8rem;">Editar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../../layouts/admin_layout.php'; ?>
