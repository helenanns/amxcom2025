<?php get_header(); ?>

<main data-slideout-ignore class="main l-404" role="main" aria-labelledby="error-title">
    <div class="l-404__content">
        <p class="l-404__code" aria-hidden="true">404</p>
        <h1 id="error-title">Página não encontrada</h1>
        <p class="l-404__message">
            O endereço pode estar incorreto ou a página não está mais disponível.
        </p>
        <a class="l-404__link" href="<?php echo esc_url(home_url('/')); ?>">
            Voltar para a página inicial
        </a>
    </div>
</main>

<?php get_footer(); ?>
