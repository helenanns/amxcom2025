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

<section class="m-videos" id="videos" role="region" aria-label="Seção de vídeos">

  <!-- Background principal -->
  <picture class="m-videos-bg1">
      <source media="(min-width: 1060px)" srcset="<?= $theme_uri ?>/assets/img/videos/video-bg-1-desktop.png">
      <img src="<?= $theme_uri ?>/assets/img/videos/video-bg-1.jpg" alt="Detalhe gráfico abstrato em vermelho e preto com formas geométricas" loading="lazy">
  </picture>

  <!-- Banner e título -->
  <div class="m-video-wrapper">
    <div class="video-bg">
      <div class="m-video-container">
        <h2 class="title" id="videos">
          <span>As marcas que</span>
          <span>mais crescem</span>
        </h2>
        <h3 class="subtitle">são as que fazem sentir.</h3>
      </div>
    </div>

    <div class="m-videos-banner">
      <picture>
        <source media="(min-width: 1024px)" srcset="<?= $theme_uri ?>/assets/img/videos/camera-desktop.png">
        <img src="<?= $theme_uri ?>/assets/img/videos/camera.png" alt="Câmera de produção audiovisual" width="231" height="360" loading="lazy">
      </picture>

      <div class="content">
        Nós criamos vídeos que 
        <strong>inspiram, conectam e vendem.</strong>
      </div>
    </div>
  </div>

  <!-- Conteúdo textual -->
  <div class="m-video-wrapper">
    <div class="video-bg m-video-container">
      <div class="m-video-content">
        <p>O vídeo é a forma mais poderosa de despertar emoção e autoridade.</p>
        <p>Na AMXCOM, cada roteiro é construído com <strong>intenção estratégica e narrativa de marca</strong>, transformando cada segundo em significado.</p>
        <p>Do comercial à produção institucional, criamos <strong>audiovisuais que movem pessoas e negócios.</strong></p>
      </div>
    </div>

    <!-- Carousel de vídeos -->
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
                            alt="<?= esc_attr( amxcom_get_image_alt( $item['imagem'], 'Vídeo institucional produzido pela AMXCOM' ) ); ?>"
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
        <div class="swiper-pagination"></div>
      </div>
      
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
    </div>
  </div>

  <!-- Lista de benefícios -->
  <div class="m-videos-list video-bg">
    <ul>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/assets/img/roteiro.png" alt="Ícone representando roteiro" loading="lazy">
          </div>
          <div class="m-videos-list-content">Roteiro estratégico com foco em <strong>diferenciação</strong></div>
        </li>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/assets/img/claquete.png" alt="Ícone representando produção" loading="lazy">
          </div>
          <div>Produção e direção <strong>criativa</strong></div>
        </li>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/assets/img/edicao-de-filme.png" alt="Ícone representando edição de vídeo" loading="lazy">
          </div>
          <div>Edição <strong>cinematográfica e storytelling</strong></div>
        </li>
        <li>
          <div class="m-videos-list-icon">
            <img src="<?= $theme_uri ?>/assets/img/video-player.png" alt="Ícone representando vídeos comerciais" loading="lazy">
          </div>
          <div>Vídeos <strong>comerciais, institucionais</strong> e de <strong>campanha</strong></div>
        </li>
    </ul>

    <div class="m-button">
        <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
            <span>Quero um vídeo que conte a essência da minha marca</span>
        </a>
    </div>
  </div>

</section>