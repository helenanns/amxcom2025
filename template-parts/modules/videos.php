<?php 
global $theme_uri; 
$fields = @$args['videos'];
$calltoaction = @$args['calltoaction'];
?>

<?php 
global $theme_uri; 
$fields = @$args['videos'];
$calltoaction = @$args['calltoaction'];
?>

<section class="m-videos" id="videos" role="region" aria-label="SeÃ§Ã£o de vÃ­deos">

  <!-- Background principal -->
  <picture class="m-videos-bg1">
      <source media="(min-width: 1060px)" srcset="<?= $theme_uri ?>/dist/img/videos/video-bg-1-desktop.png">
      <img src="<?= $theme_uri ?>/dist/img/videos/video-bg-1.jpg" alt="Detalhe grÃ¡fico abstrato em vermelho e preto com formas geomÃ©tricas" loading="lazy">
  </picture>

  <!-- Banner e tÃ­tulo -->
  <div class="m-video-wrapper">
    <div class="video-bg">
      <div class="m-video-container">
        <h2 class="title" id="videos">
          <span>As marcas que</span>
          <span>mais crescem</span>
        </h2>
        <h3 class="subtitle">sÃ£o as que fazem sentir.</h3>
      </div>
    </div>

    <div class="m-videos-banner">
      <picture>
        <source media="(min-width: 1024px)" srcset="<?= $theme_uri ?>/dist/img/videos/camera-desktop.png">
        <img src="<?= $theme_uri ?>/dist/img/videos/camera.png" alt="CÃ¢mera de produÃ§Ã£o audiovisual" width="231" height="360" loading="lazy">
      </picture>

      <div class="content">
        NÃ³s criamos vÃ­deos que 
        <strong>inspiram, conectam e vendem.</strong>
      </div>
    </div>
  </div>

  <!-- ConteÃºdo textual -->
  <div class="m-video-wrapper">
    <div class="video-bg m-video-container">
      <div class="m-video-content">
        <p>O vÃ­deo Ã© a forma mais poderosa de despertar emoÃ§Ã£o e autoridade.</p>
        <p>Na AMXCOM, cada roteiro Ã© construÃ­do com <strong>intenÃ§Ã£o estratÃ©gica e narrativa de marca</strong>, transformando cada segundo em significado.</p>
        <p>Do comercial Ã  produÃ§Ã£o institucional, criamos <strong>audiovisuais que movem pessoas e negÃ³cios.</strong></p>
      </div>
    </div>

    <!-- Carousel de vÃ­deos -->
    <div class="video-bg m-videos-carousel">
      
      <div class="swiper container">
        <div class="swiper-wrapper">
          <?php foreach ( $fields['carrossel'] as $item ) : ?>
                <div class="swiper-slide">
                    <article class="m-videos-card">
                      <div class="lazy-video" data-video="<?php echo $item['url']; ?>">
                        <div class="lazy-poster">
                          <img 
                            class="lazy-poster" 
                            src="<?= esc_url( $item['imagem']['url'] ); ?>" 
                            alt="<?= esc_attr( amxcom_get_image_alt( $item['imagem'], 'VÃ­deo institucional produzido pela AMXCOM' ) ); ?>"
                            decoding="async"
                            loading="lazy"
                          >
                        </div>
                        <button class="lazy-play" aria-label="Tocar vÃ­deo do depoimento">
                          <?php echo file_get_contents($theme_uri . '/dist/img/icons/play.svg'); ?>
                        </button>
                      </div>
                    </article>
                </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
      
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
    </div>
  </div>

  <!-- Lista de benefÃ­cios -->
  <div class="m-videos-list video-bg">
    <ul>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/dist/img/roteiro.png" alt="Ãcone representando roteiro" loading="lazy">
          </div>
          <div class="m-videos-list-content">Roteiro estratÃ©gico com foco em <strong>diferenciaÃ§Ã£o</strong></div>
        </li>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/dist/img/claquete.png" alt="Ãcone representando produÃ§Ã£o" loading="lazy">
          </div>
          <div>ProduÃ§Ã£o e direÃ§Ã£o <strong>criativa</strong></div>
        </li>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/dist/img/edicao-de-filme.png" alt="Ãcone representando ediÃ§Ã£o de vÃ­deo" loading="lazy">
          </div>
          <div>EdiÃ§Ã£o <strong>cinematogrÃ¡fica e storytelling</strong></div>
        </li>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/dist/img/video-player.png" alt="Ãcone representando vÃ­deos comerciais" loading="lazy">
          </div>
          <div>VÃ­deos <strong>comerciais, institucionais</strong> e de <strong>campanha</strong></div>
        </li>
    </ul>

    <div class="m-button">
        <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
            <span>Quero um vÃ­deo que conte a essÃªncia da minha marca</span>
        </a>
    </div>
  </div>

</section>