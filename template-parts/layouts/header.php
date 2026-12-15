<?php global $theme_uri; ?>

<header class="m-header">

    <section class="fixo">
        <div class="container">
             <a href="/#" class="logo" title="Voltar para a Home">
                <picture>
                    <img src="<?= $theme_uri ?>/assets/img/logo.png" width="237" fetchpriority="high" height="219" alt="<?php echo get_bloginfo('name'); ?>">
                </picture>
            </a>

            <?php wp_nav_menu([
            'menu' => 'header',
                'menu_class' => 'header-nav',
            ]); ?>
        </div>
    </section>

    <section class="m-header__main">
        <div class="container">
            <a href="/#" class="m-header__main__logo" title="Voltar para a Home">
                <picture>
                    <img src="<?= $theme_uri ?>/assets/img/logo.png" width="146" fetchpriority="high" height="94" alt="<?php echo get_bloginfo('name'); ?>" data-pagespeed-no-transform>
                </picture>
            </a>
            <button class="m-button-hamburger desktop-none JS__toggle-menu" aria-label="Abrir menu de navegação">
                <span class="m-button-hamburger-inner"></span>
            </button>
        </div>
        
        <div class="m-header__menu JS__header-menu">
            <?php wp_nav_menu([
                'menu' => 'header',
                'menu_class' => 'm-header__menu__nav',
            ]); ?>
        </div>
    </section>
</header>


