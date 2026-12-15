<?php 
global $theme_uri; 
$fields = @$args['embalagens'];
$calltoaction = @$args['calltoaction'];
?>

<section class="m-embalagens">
  <div class="m-embalagens-wrapper">

    <div class="container">
      <h2 class="m-embalagens-title" id="embalagens">
        EMBALAGEM NÃO É DESIGN.
      </h2>

      <h3 class="m-embalagens-subtitle">
        É comunicação silenciosa.
      </h3> 
    </div>
    
    <div class="m-embalagens-img">
        <img src="<?= $theme_uri ?>/assets/img/embalagens.png" width="375" height="402" alt="Embalagens criadas pela AMXCOM" loading="lazy">
    </div>
    
    <div class="m-embalagens-description">
      Seu produto precisa falar antes mesmo do vendedor.
    </div>

    <div class="m-embalagens-content">
      <p>Na AMXCOM, tratamos cada embalagem como uma <strong>experiência de marca tangível.</strong></p>

      <p><strong class="red upppercase">Ela é a ponte entre o que o cliente vê e o que ele sente.</strong></p>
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
        <div class="swiper-button-next" aria-label="Botão para próximo slide"></div>
        <div class="swiper-button-prev" aria-label="Botão para slide anterior"></div>
      </div>
    <?php endif; ?>

    <ul>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/assets/img/estrategia.png" alt="Estratégia de comunicação visual" loading="lazy"></div>
            <div><strong>Estratégia</strong> de comunicação visual do produto</div>
        </div>
      </li>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/assets/img/ferramentas-de-design.png" alt="Design com propósito" loading="lazy"></div>
          <div><strong>Design</strong> com propósito e storytelling visual</div>
        </div>
      </li>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/assets/img/caixa-de-coracao.png" alt="Embalagens comerciais e sustentáveis" loading="lazy"></div>
            <div>Embalagens <strong>comerciais, premium e sustentáveis</strong></div>
        </div>
      </li>
      <li>
        <div class="m-embalagem-item">
          <div class="m-embalagens-icon"><img src="<?= $theme_uri ?>/assets/img/analise.png" alt="Análise de concorrência" loading="lazy"></div>
            <div><strong>Análise</strong> de concorrência e diferenciação no PDV</div>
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