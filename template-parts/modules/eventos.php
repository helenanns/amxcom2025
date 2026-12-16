<?php global $theme_uri;
$fields = @$args['eventos'];
$calltoaction = @$args['calltoaction'];

if ($fields): 
?>


<section class="m-eventos" id="eventos">

  <div class="m-eventos-wrapper">
    <img src="<?= $theme_uri ?>/dist/img/favoritos.png" width="146" height="94" alt="" class="m-eventos-bg">

    <div class="container">
      <h2 class="m-eventos-title">Sua marca nÃ£o deve apenas aparecer.</h2>

      <h3 class="m-eventos-subtitle">
        <span>Ela precisa </span> <span>ser lembrada.</span>
      </h3>

      <p>Eventos e feiras sÃ£o momentos de <strong>conexÃ£o emocional.</strong></p>

      <p>Por isso, criamos experiÃªncias de marca que encantam e geram networking de alto valor.</p>

      <p>Da cenografia ao material promocional, a AMXCOM cria <strong>presenÃ§as que dominam o ambiente e a mente do pÃºblico.</strong></p>
    </div>

    <?php if ( ! empty( $fields['carrossel'] ) ) : ?>
      <div class="m-eventos-carousel">
        <div class="swiper container">
          <div class="swiper-wrapper">
              <?php foreach ( $fields['carrossel'] as $item ) : ?>
                  <?php if ( ! empty( $item['imagem']['url'] ) ) : ?>
                      <div class="swiper-slide">
                          <div class="m-eventos-card">
                            <a data-gallery="eventos" class="glightbox" href="<?= esc_url( $item['imagem']['url'] ); ?>">
                              <div class="image-wrapper">
                                <span class="loader"></span>
                                <img  
                                    data-src="<?= $item['imagem']['url']; ?>" 
                                    alt="<?= esc_attr( amxcom_get_image_alt( $item['imagem'], 'Projeto de evento desenvolvido pela AMXCOM' ) ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                              </div>
                            </a>
                          </div>
                      </div>
                  <?php endif; ?>
              <?php endforeach; ?>
          </div>

        </div>
        <!-- <div class="swiper-pagination"></div> -->
        <div class="swiper-button-prev" aria-label="BotÃ£o para slide anterior"></div>
        <div class="swiper-button-next" aria-label="BotÃ£o para prÃ³ximo slide"></div>
      </div>
    <?php endif; ?>

    <ul class="m-eventos-list">
      <li>
        <div class="m-eventos-item">
          <div class="m-eventos-icon"><img src="<?= $theme_uri ?>/dist/img/estande-de-feira.png" alt="Planejamento e design de estande" loading="lazy"></div>
          Planejamento e design de estande
        </div>
      </li>
      <li>
        <div class="m-eventos-item">
          <div class="m-eventos-icon"><img src="<?= $theme_uri ?>/dist/img/megafone.png" alt="Materiais promocionais" loading="lazy"></div>
          ProduÃ§Ã£o e gestÃ£o de materiais promocionais
        </div>
      </li>
      <li>
        <div class="m-eventos-item">
          <div class="m-eventos-icon"><img src="<?= $theme_uri ?>/dist/img/gravacao-de-voz.png" alt="AtivaÃ§Ãµes e experiÃªncias sensoriais" loading="lazy"></div>
          AÃ§Ãµes de ativaÃ§Ã£o e experiÃªncias sensoriais
        </div>
      </li>
      <li>
        <div class="m-eventos-item">
          <div class="m-eventos-icon"><img src="<?= $theme_uri ?>/dist/img/gravacao-de-video.png" alt="Cobertura audiovisual" loading="lazy"></div>
          Cobertura fotogrÃ¡fica e audiovisual estratÃ©gica
        </div>
      </li>
      <li>
        <div class="m-eventos-item">
          <div class="m-eventos-icon"><img src="<?= $theme_uri ?>/dist/img/calendarios.png" alt="GestÃ£o de eventos" loading="lazy"></div>
          GestÃ£o de House em Eventos
        </div>
      </li>
    </ul>

    <div class="m-eventos-button">
      <div class="m-button md">
        <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
            <span>Quero levar minha marca para eventos</span>
        </a>
      </div>
    </div>
  </div>

</section>

<?php endif; ?>