<?php ob_start(); ?>

<div class="container fade-in" style="max-width: 800px; margin: 0 auto; background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow);">
    <h1 style="color: var(--primary-color); margin-bottom: 2rem;">Termos de Uso</h1>
    
    <div style="line-height: 1.8; color: var(--text-color);">
        <p><strong>Última atualização:</strong> <?= date('d/m/Y') ?></p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">1. Aceitação dos Termos</h2>
        <p>Ao acessar e usar o Chinara PromoHub, você concorda em cumprir e estar vinculado a estes Termos de Uso.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">2. Uso do Serviço</h2>
        <p>Você concorda em usar o serviço apenas para fins legais e de acordo com estes termos. Você não deve:</p>
        <ul>
            <li>Usar o serviço de forma que viole qualquer lei ou regulamento</li>
            <li>Tentar acessar áreas restritas do sistema</li>
            <li>Interferir ou interromper o funcionamento do serviço</li>
        </ul>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">3. Promoções</h2>
        <p>As promoções são oferecidas sujeitas à disponibilidade e podem ser alteradas ou canceladas a qualquer momento sem aviso prévio.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">4. Propriedade Intelectual</h2>
        <p>Todo o conteúdo do aplicativo, incluindo textos, imagens e design, é propriedade do Studio Chinara Gomes e está protegido por leis de direitos autorais.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">5. Limitação de Responsabilidade</h2>
        <p>O Studio Chinara Gomes não se responsabiliza por danos diretos, indiretos ou consequenciais resultantes do uso ou incapacidade de usar o serviço.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">6. Alterações nos Termos</h2>
        <p>Reservamo-nos o direito de modificar estes termos a qualquer momento. As alterações entrarão em vigor imediatamente após a publicação.</p>
        
        <h2 style="color: var(--primary-color); margin-top: 2rem;">7. Contato</h2>
        <p>Para questões sobre estes termos, entre em contato conosco através do Studio Chinara Gomes.</p>
    </div>
    
    <div style="margin-top: 2rem; text-align: center;">
        <a href="/" class="btn btn-outline">Voltar</a>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/main.php'; ?>
