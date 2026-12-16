<?php get_header();
global $theme_uri;
global $wpdb;
?>

<main data-slideout-ignore role="main" class="m-blog">

  <div class="container">
    <h2 class="m-blog-title">BLOG</h2>
  </div>

  <div class="home-wrapper container">
    <section class="posts-list">
      <?php
      $paged = max(1, get_query_var('paged'), get_query_var('page'));

      $args = [
      	'post_type' => 'post',
      	'posts_per_page' => get_option('posts_per_page'),
      	'paged' => $paged,
      ];
      $query = new WP_Query($args);

      if ($query->have_posts()):
      	while ($query->have_posts()): $query->the_post(); 
          $post_id = get_the_ID();
        ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
              <div class="post-card-wrapper">

                <a href="<?php the_permalink(); ?>">
                  <div class="thumb">
                    <?php if (has_post_thumbnail()) {
                      the_post_thumbnail('large');
                    } ?>
                  </div>

                  <div class="post-content">
                      <span class="post-date tag">
                          <img src="<?= $theme_uri ?>/dist/img/cronograma.png" alt="Data da publicaÃ§Ã£o" height="13" width="13">
                          <?php echo get_the_date('d/m/Y'); ?>
                        </span>
                      <h2 class="title"><?php the_title(); ?></h2>
                      <div class="post-excerpt"><?php echo get_the_excerpt(); ?></div>
                  </div>
                </a>

                <div class="post-info">
                    <span class="post-date tag">
                      <img src="<?= $theme_uri ?>/dist/img/cronograma.png" alt="Data da publicaÃ§Ã£o">
                      <?php echo get_the_date('d/m/Y'); ?>
                    </span>

                    <div class="post-icons">
                      <div class="post-views">
                          <svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" data-tag-assistant-prod-present="pending:1759428604168" viewBox="0 0 512 512">
                            <path d="M508.9 243C460.7 149 365.3 85.3 256 85.3S51.3 149 3.1 243c-4.1 8.2-4.1 17.8 0 25.9C51.3 363 146.7 426.7 256 426.7S460.7 363 508.9 269c4.1-8.2 4.1-17.8 0-26zM256 384c-70.7 0-128-57.3-128-128s57.3-128 128-128 128 57.3 128 128-57.2 128-127.9 128h-.1zm0-213.3c-7.6.1-15.2 1.2-22.5 3.4 13.9 18.9 9.9 45.5-9 59.5-15 11-35.4 11-50.4 0-12.3 45.4 14.5 92.1 59.9 104.5s92.1-14.5 104.5-59.9c12.3-45.4-14.5-92.1-59.9-104.5-7.4-2.1-15-3.1-22.6-3z"/>
                          </svg>
                          <span><?php echo do_shortcode('[post-views id="'.$post_id.'"]'); ?></span>
                      </div>
                      <?php if ( function_exists( 'heart_this_hearts' ) ) { heart_this_hearts($post_id); } ?>
                    </div>
                    
                    <a class="read-more tag" href="<?php the_permalink(); ?>">LEIA MAIS
                      <img src="<?= $theme_uri ?>/dist/img/arrow.png" alt="Leia mais" height="11" width="7">
                    </a>
                </div>
              </div>
            </article>
      <?php
      	endwhile; ?>

        <div class="pagination">
          <?php echo paginate_links([
          	'total' => $query->max_num_pages,
          	'current' => $paged,
          	'prev_text' => 'â€¹',
          	'next_text' => 'â€º',
          	'format' => 'page/%#%',
          	'base' => get_pagenum_link(1) . '%_%',
          ]); ?>
        </div>
        
      <?php
      else:
      	echo '<p>Nenhum post encontrado.</p>';
      endif;
      wp_reset_postdata();
      ?>

    </section>

    <aside class="sidebar" role="complementary">
      <div class="title">MAIS VISTOS</div>

      <div class="most-viewed">
        <?php
        $mv_args = [
        	'post_type' => 'post',
        	'posts_per_page' => 3,
        	'orderby' => 'views',
        	'order' => 'asc',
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
                <span class="post-date"><img src="<?= $theme_uri ?>/dist/img/cronograma.png" alt="Data da publicaÃ§Ã£o"> <?php echo get_the_date('d/m/Y'); ?></span>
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

  </section>

</main>

<?php get_footer(); ?>
