<?php ob_start(); ?>

<div class="container fade-in" style="max-width: 800px; margin: 0 auto; background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow);">
    <h1 style="color: var(--primary-color); margin-bottom: 2rem;">Política de Privacidade</h1>
    
    <div style="line-height: 1.8; color: var(--text-color);">
        <p><strong>Última atualização:</strong> <?= date('d/m/Y') ?></p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">1. Informações Coletadas</h2>
        <p>Coletamos informações que você nos fornece diretamente, incluindo nome, e-mail e foto de perfil quando você faz login com sua conta Google.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">2. Uso das Informações</h2>
        <p>Utilizamos suas informações para:</p>
        <ul>
            <li>Personalizar sua experiência no aplicativo</li>
            <li>Rastrear visualizações de promoções para análise</li>
            <li>Melhorar nossos serviços</li>
        </ul>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">3. Compartilhamento</h2>
        <p>Não compartilhamos suas informações pessoais com terceiros, exceto quando necessário para fornecer nossos serviços ou quando exigido por lei.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">4. Segurança</h2>
        <p>Implementamos medidas de segurança para proteger suas informações pessoais contra acesso não autorizado.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">5. Contato</h2>
        <p>Para questões sobre esta política de privacidade, entre em contato conosco através do Studio Chinara Gomes.</p>
    </div>
    
    <div style="margin-top: 2rem; text-align: center;">
        <a href="/" class="btn btn-outline">Voltar</a>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/main.php'; ?>
