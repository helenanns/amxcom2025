<?php 
global $theme_uri; 
$fields = @$args['depoimentos'];

if ($fields): 
?>

<section class="m-depoimentos"role="region" aria-label="Depoimentos de clientes">
    <div class="m-depoimentos-wrapper-titles" id="depoimentos">
      <h2 class="m-depoimentos-title">O QUE DIZEM</h2>
      <h3 class="m-depoimentos-subtitle">NOSSOS CLIENTES ESPECIALISTAS</h3>
    </div>

    <div class="m-depoimentos-carousel">
      <div class="swiper container">
        <div class="swiper-wrapper">
          <?php foreach ( $fields['carrossel'] as $item ) :  ?>
            <div class="swiper-slide">
                <article class="m-depoimentos-card">
                  
                  <div class="lazy-video" data-video="<?php echo $item['url']; ?>">
                    <div class="lazy-poster">
                      <img 
                        class="lazy-poster" 
                        src="<?= esc_url( $item['imagem']['url'] ); ?>" 
                        alt="<?= esc_attr( amxcom_get_image_alt( $item['imagem'], 'Depoimento de cliente sobre a AMXCOM' ) ); ?>"
                        decoding="async"
                        loading="lazy"
                      >
                    </div>
                    <button class="lazy-play" aria-label="Tocar vídeo do depoimento">
                      <?php echo file_get_contents($theme_uri . '/assets/img/icons/play.svg'); ?>
                    </button>
                  </div>
                  
                </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
    </div>
</section>
<?php endif; ?>
