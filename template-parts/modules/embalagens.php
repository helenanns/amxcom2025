<?php 
global $theme_uri; 
$fields = @$args['embalagens'];
$calltoaction = @$args['calltoaction'];
?>

<section class="m-embalagens">
  <div class="m-embalagens-wrapper">

    <div class="container">
      <h2 class="m-embalagens-title" id="embalagens">
        EMBALAGEM NÃƒO Ã‰ DESIGN.
      </h2>

      <h3 class="m-embalagens-subtitle">
        Ã‰ comunicaÃ§Ã£o silenciosa.
      </h3> 
    </div>
    
    <div class="m-embalagens-img">
        <img src="<?= $theme_uri ?>/dist/img/embalagens.png" width="375" height="402" alt="Embalagens criadas pela AMXCOM" loading="lazy">
    </div>
    
    <div class="m-embalagens-description">
      Seu produto precisa falar antes mesmo do vendedor.
    </div>

    <div class="m-embalagens-content">
      <p>Na AMXCOM, tratamos cada embalagem como uma <strong>experiÃªncia de marca tangÃ­vel.</strong></p>

      <p><strong class="red upppercase">Ela Ã© a ponte entre o que o cliente vÃª e o que ele sente.</strong></p>
    </div>

    
    

    <?php if ( ! empty( $fields['carrossel'] ) ) : ?>
      <div class="m-embalagens-carousel">
        <div class="swiper container">
          <div class="swiper-wrapper">
              <?php foreach ( $fields['carrossel'] as $item ) : ?>
                  <?php if ( ! empty( $item['imagem']['url'] ) ) : ?>
                      <div class="swiper-slide">
                          <div class="m-embalagens-card">
                            <a data-gallery="embalagens" class="glightbox"  href="<?= esc_url( $item['imagem']['url'] ); ?>">
                              <div class="image-wrapper">
                                <span class="loader"></span>
                                <img  
                                    data-src="<?= $item['imagem']['url']; ?>" 
                                    alt="<?= esc_attr( amxcom_get_image_alt( $item['imagem'], 'Projeto de embalagem desenvolvido pela AMXCOM' ) ); ?>"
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
        <div class="swiper-button-next" aria-label="BotÃ£o para prÃ³ximo slide"></div>
        <div class="swiper-button-prev" aria-label="BotÃ£o para slide anterior"></div>
      </div>
    <?php endif; ?>

    <ul>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/dist/img/estrategia.png" alt="EstratÃ©gia de comunicaÃ§Ã£o visual" loading="lazy"></div>
            <div><strong>EstratÃ©gia</strong> de comunicaÃ§Ã£o visual do produto</div>
        </div>
      </li>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/dist/img/ferramentas-de-design.png" alt="Design com propÃ³sito" loading="lazy"></div>
          <div><strong>Design</strong> com propÃ³sito e storytelling visual</div>
        </div>
      </li>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/dist/img/caixa-de-coracao.png" alt="Embalagens comerciais e sustentÃ¡veis" loading="lazy"></div>
            <div>Embalagens <strong>comerciais, premium e sustentÃ¡veis</strong></div>
        </div>
      </li>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/dist/img/analise.png" alt="AnÃ¡lise de concorrÃªncia" loading="lazy"></div>
            <div><strong>AnÃ¡lise</strong> de concorrÃªncia e diferenciaÃ§Ã£o no PDV</div>
        </div>
      </li>
    </ul>

    <div class="m-embalagens-button">
      <div class="m-button">
            <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
                <span>Quero transformar minha embalagem em desejo</span>
            </a>
        </div>
    </div>
  </div>
</section>