<?php
get_header();

if ( have_posts() ) :
  while ( have_posts() ) : the_post();

    $post_id    = get_the_ID();
    $post_url   = urlencode( get_permalink() );
    $post_title = urlencode( get_the_title() );
?>

<main class="l-single l-main">
  <div class="container l-single-wrapper">
    <section>
      <div class="l-single__content">
        <h1><?php the_title(); ?></h1>

        <div class="l-single__infos">
          <span class="tag post-date">
            <img src="<?= esc_url( $theme_uri ); ?>/assets/img/cronograma.png" alt="<?= esc_attr( get_bloginfo('name') ); ?>">
            <?php echo esc_html( get_the_date('d/m/Y') ); ?>
          </span>

          <div class="post-icons">
            <div class="post-views">
              <svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" data-tag-assistant-prod-present="pending:1759428604168" viewBox="0 0 512 512">
                <path d="M508.9 243C460.7 149 365.3 85.3 256 85.3S51.3 149 3.1 243c-4.1 8.2-4.1 17.8 0 25.9C51.3 363 146.7 426.7 256 426.7S460.7 363 508.9 269c4.1-8.2 4.1-17.8 0-26zM256 384c-70.7 0-128-57.3-128-128s57.3-128 128-128 128 57.3 128 128-57.2 128-127.9 128h-.1zm0-213.3c-7.6.1-15.2 1.2-22.5 3.4 13.9 18.9 9.9 45.5-9 59.5-15 11-35.4 11-50.4 0-12.3 45.4 14.5 92.1 59.9 104.5s92.1-14.5 104.5-59.9c12.3-45.4-14.5-92.1-59.9-104.5-7.4-2.1-15-3.1-22.6-3z"/>
              </svg>
              <span><?php echo do_shortcode('[post-views id="'.$post_id.'"]'); ?></span>
            </div>

            <?php if ( function_exists( 'heart_this_hearts' ) ) { heart_this_hearts( $post_id ); } ?>
          </div>
        </div>

        <div class="l-single-thumbnail">
          <?php the_post_thumbnail('', [
              'loading' => 'lazy',
              'alt'     => get_the_title(),
              'itemprop' => 'url'
          ]); ?>
        </div>

        <?php the_content(); ?>
      </div>

      <div class="l-single-footer">
        <div class="m-share">
          <span class="m-share__title">Gostou? Compartilhe:</span>

          <ul class="m-share__wrapper">
            <li>
              <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $post_url ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no Facebook">
                <img src="<?= esc_url( $theme_uri ); ?>/assets/img/icons/facebook-176-svgrepo-com.svg" height="18" alt="" role="presentation">
              </a>
            </li>
            <li>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $post_url ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no LinkedIn">
                <img src="<?= esc_url( $theme_uri ); ?>/assets/img/icons/linkedin-svgrepo-com.svg" height="28" alt="" role="presentation">
              </a>
            </li>
            <li>
              <a href="https://api.whatsapp.com/send?text=<?= $post_title ?>%20<?= $post_url ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no WhatsApp">
                <img src="<?= esc_url( $theme_uri ); ?>/assets/img/icons/whatsapp-svgrepo-com.svg" height="28" alt="" role="presentation">
              </a>
            </li>
          </ul>
        </div>
      </div>

    </section>

    
    <aside class="sidebar" role="complementary">
      <div class="title">MAIS RECENTES</div>

      <div class="most-viewed">
        <?php
        $mv_args = [
        	'post_type' => 'post',
        	'posts_per_page' => 3,
        	'order' => 'DESC',
        ];
        $mv = new WP_Query($mv_args);
        if ($mv->have_posts()):
        	while ($mv->have_posts()):
        		$mv->the_post(); ?>
            <div class="mv-item">
              <a class="mv-thumb" href="<?php the_permalink(); ?>">
                <?php if (has_post_thumbnail()) {
                	the_post_thumbnail('thumbnail');
                } ?>
              </a>
              <div>
                <p class="mv-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
                <span class="post-date"><img src="<?= $theme_uri ?>/assets/img/cronograma.png" alt="Data da publicação"> <?php echo get_the_date('d/m/Y'); ?></span>
              </div>
            </div>
          <?php
        	endwhile;
        else:
        	echo '<p>Sem posts.</p>';
        endif;
        wp_reset_postdata();
        ?>
      </div>

    </aside>
  </div>
</main>

<?php
  endwhile;
endif;

get_footer();
