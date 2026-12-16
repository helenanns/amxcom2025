<?php global $theme_uri; ?>

<article class="m-card-blog" itemscope itemtype="https://schema.org/BlogPosting">
    <a href="<?php the_permalink(); ?>" title="Leia mais sobre <?php the_title_attribute(); ?>" aria-label="Leia mais: <?php the_title_attribute(); ?>">
        
        <?php if (has_post_thumbnail()) : ?>
            <div class="m-card-blog__img">
                <?php the_post_thumbnail('medium', [
                    'loading' => 'lazy',
                    'alt'     => get_the_title(),
                    'itemprop' => 'url'
                ]); ?>
            </div>
        <?php endif; ?>

        <span class="date" itemprop="datePublished" content="<?php echo get_the_date('c'); ?>">
            <?php echo get_the_date('d â€¢ m â€¢ Y'); ?>
        </span>

        <h3 class="m-card-blog__title" itemprop="headline"><?php the_title(); ?></h3>

        <div class="m-card-blog__excerpt" itemprop="description">
            <?php the_excerpt(); ?>
        </div>

        <span class="readmore">
            Continue lendo
            <img 
                src="<?= $theme_uri ?>/dist/img/divisa-direita.png" 
                alt="Ãcone de seta" 
                loading="lazy" 
                width="9" height="13"
                role="presentation"
                aria-hidden="true"
            >
        </span>
    </a>
</article>
