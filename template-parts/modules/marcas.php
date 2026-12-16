<?php
global $theme_uri;
$fields = @$args["marcas"];
$calltoaction = @$args["calltoaction"];

if ($fields): ?>

<section class="m-marcas" role="region" aria-label="SeÃ§Ã£o de marcas">

  <!-- Background -->
  <picture class="m-marcas-bg">
      <img src="<?= $theme_uri ?>/dist/img/logo-grid2.png" width="146" height="94" alt="" loading="lazy" decoding="async">
  </picture>

  <div class="container">
    <?php if (!empty($fields["titulo_principal"])): ?>
      <h2 class="m-marcas-title" id="marcas">
        <?= esc_html($fields["titulo_principal"]) ?>
      
        <?php if (!empty($fields["titulo_destaque"])): ?>
          <span>
              <?= esc_html($fields["titulo_destaque"]) ?>
          </span>
      <?php endif; ?>
      </h2>
    <?php endif; ?>

    

    <?php if (!empty($fields["descricao"])): ?>
        <p class="m-marcas-descricao">
            <?= esc_html($fields["descricao"]) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($fields["texto"])): ?>
        <div class="m-marcas-texto1">
            <?= wp_kses_post($fields["texto"]) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($fields["texto_2"])): ?>
        <div class="m-marcas-texto2">
            <?= wp_kses_post($fields["texto_2"]) ?>
        </div>
    <?php endif; ?>
  </div>
      
  <!-- Carousel de marcas -->
  <?php if (!empty($fields["carrossel"])): ?>
    <div class="m-marcas-carousel">
      <div class="swiper container" role="region" aria-label="Carousel de marcas" aria-live="polite">
        <div class="swiper-wrapper">
            <?php foreach ($fields["carrossel"] as $item): ?>
                <?php if (!empty($item["imagem"]["url"])): ?>
                    <div class="swiper-slide">
                        <article class="m-marcas-card">
                          <div class="image-wrapper">
                            <span class="loader"></span>
                            <img  
                                data-src="<?= $item["imagem"]["url"] ?>" 
                                alt="<?= esc_attr(
                                  amxcom_get_image_alt(
                                    $item["imagem"],
                                    "Marca em destaque da AMXCOM"
                                  )
                                ) ?>"
                                loading="lazy"
                                decoding="async"
                            >
                          </div>
                        </article>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
      </div>
      <div class="swiper-button-prev" aria-label="BotÃ£o para slide anterior"></div>
      <div class="swiper-button-next" aria-label="BotÃ£o para prÃ³ximo slide"></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($fields["topicos"])): ?>
    <div class="m-marcas-topics">
      <ul>
        <?php foreach ($fields["topicos"] as $topic): ?>
          <li class="item">
            <div class="item-container">   
              <img src="<?php echo esc_url($topic["imagem"]["url"]); ?>" 
                   alt="<?= esc_attr(
                     $topic["imagem"]["alt"] ?? "Ãcone representativo" . " " . $topic["conteudo"]
                   ) ?>" loading="lazy">
              <?php if (!empty($topic["conteudo"])): ?>
                  <span><?= esc_html($topic["conteudo"]) ?></span>
              <?php endif; ?> 
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="container m-marca-button">
    <div class="m-button">
          <a href="<?= esc_url(
            $calltoaction
          ) ?>" target="_blank" rel="noopener noreferrer">
              <span>Quero Reposicionar Minha Marca</span>
          </a>
      </div>
  </div>

</section>

<?php endif; ?>
