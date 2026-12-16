<?php
$fields = @$args["banner_principal"];
$calltoaction = @$args["calltoaction"];

if ($fields): ?>
<section class="m-banner-hero">

    <?php if (
      !empty($fields["imagem_desktop"]) ||
      !empty($fields["imagem_mobile"])
    ): ?>
        <div class="m-banner-hero__image">
            <picture>
                <?php if (!empty($fields["imagem_desktop"])): ?>
                    <source 
                        media="(min-width: 1024px)" 
                        srcset="<?= esc_url(
                          $fields["imagem_desktop"]["url"]
                        ) ?>">
                <?php endif; ?>

                <?php if (!empty($fields["imagem_mobile"])): ?>
                    <img fetchpriority="high"
                        src="<?= esc_url($fields["imagem_mobile"]["url"]) ?>" 
                        alt="<?= esc_attr(
                          $fields["titulo_principal"] ?? "Banner"
                        ) ?>"
                        decoding="async"
                        width="1200"
                        height="600">
                <?php endif; ?>
            </picture>
        </div>
    <?php endif; ?>

    <div class="container relative">
        <div class="m-banner-hero__content">
        
            <?php if (!empty($fields["titulo_principal"])): ?>
                <h2 class="m-banner-hero-title">
                    <?= esc_html($fields["titulo_principal"]) ?>

                    <?php if (!empty($fields["titulo_destaque"])): ?>
                        <span class="m-banner-hero-highlight">
                            <?= esc_html($fields["titulo_destaque"]) ?>
                        </span>
                    <?php endif; ?>
                </h2>
            <?php endif; ?>
            
        </div>

        <?php if (!empty($fields["subtitulo"])): ?>
            <div class="m-banner-hero__subtitle">
                <p><?= esc_html($fields["subtitulo"]) ?></p>
            </div>
        <?php endif; ?>

        <div class="m-banner-hero__footer">
            <?php if (!empty($fields["texto_complementar"])): ?>
                <div class="m-banner-hero-text">
                    <?= wp_kses_post($fields["texto_complementar"]) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($fields["botao_texto"])):
              if (empty($fields["botao_link"])) {
                $fields["botao_link"] = $calltoaction;
              } ?>
                <div class="m-button md">
                    <a href="<?= esc_url(
                      $fields["botao_link"]
                    ) ?>" target="_blank" rel="noopener noreferrer">
                        <span><?= esc_html($fields["botao_texto"]) ?></span>
                    </a>
                </div>
            <?php
            endif; ?>
        </div>

    </div>
</section>
<?php endif; ?>
