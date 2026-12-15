<?php global $theme_uri;
$calltoaction = @$args['calltoaction'];
?>

<section class="m-site">

  <div class="container">
    <h2 class="title">
      Seu site não é um cartão de visita.
    </h2>
  </div>

  <picture class="m-site-img">
    <source media="(min-width: 1024px)" 
    srcset="<?= $theme_uri ?>/assets/img/sites-desktop.png">
    <img src="<?= $theme_uri ?>/assets/img/sites.png" alt="Ilustração de sites estratégicos da AMXCOM" loading="lazy">
  </picture>

  <div class="m-site-content">
    <h3 class="subtitle">
      É sua maior <strong>máquina de vendas</strong>
    </h3>

    <p class="description">
      Páginas criadas <span>com propósito,</span> <span class="grey"><span>design e performance para</span> <span>gerar resultados reais.</span></span>
    </p>

    <div class="content">
      <p>NA AMXCOM, NÃO CRIAMOS SITES, <strong>CRIAMOS JORNADAS DE CONVERSÃO.</strong></p>
      <p>Cada página é pensada com storytelling, UX, copywriting e SEO alinhados à estratégia comercial do seu negócio.</p>
    </div>
  </div>

  <div class="m-site-result">

    <div class="m-site-result-wrapper">

      <img src="<?= $theme_uri ?>/assets/img/site-image.png" alt="Mão segurando smartphone com página de vendas exibindo a mensagem 'Transformar sua vida e seu negócio'" loading="lazy">

      <div class="m-site-result-title-wrapper">
        <span class="m-site-result-title">O resultado?</span>
        <span class="m-site-result-subtitle">Sites que encantam, explicam e vendem.</span>
      </div>
      
      <div class="m-site-list">
        
        <div class="container">
          <ul>
            <li>
              Arquitetura de <strong>informação estratégica</strong>
            </li>
            <li>
              <strong>Copywriting</strong> com gatilhos de diferenciação
            </li>
            <li>
              <strong>Otimização</strong> de velocidade, SEO e performance
            </li>
            <li>
              <strong>Integração total</strong> com CRM e automações
            </li>
          </ul>
        </div>
      </div>

      <div class="m-site-button">
        <div class="m-button md">
              <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
                  <span>Quero um site que venda por mim</span>
              </a>
          </div>
      </div>
    </div>

  </div>

</section>



 