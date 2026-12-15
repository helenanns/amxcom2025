<?php get_header(); ?>

<main class="l-page l-main">

    <?php
    if (!empty($hero)):
        get_template_part('/template-parts/modules/banners/banner-hero', 'banner-hero', [
            'banners' => $hero,
        ]);
    endif; ?> 

    <div class="container">

        <h1><?php the_title();?></h1>

        <?php the_content(); ?>

    </div>

<?php get_footer(); ?>
