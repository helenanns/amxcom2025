<?php global $theme_uri;
$calltoaction = @$args['calltoaction'];
?>

<section class="m-site">

  <div class="container">
    <h2 class="title">
      Seu site nÃ£o Ã© um cartÃ£o de visita.
    </h2>
  </div>

  <picture class="m-site-img">
    <source media="(min-width: 1024px)" 
    srcset="<?= $theme_uri ?>/dist/img/sites-desktop.png">
    <img src="<?= $theme_uri ?>/dist/img/sites.png" alt="IlustraÃ§Ã£o de sites estratÃ©gicos da AMXCOM" loading="lazy">
  </picture>

  <div class="m-site-content">
    <h3 class="subtitle">
      Ã‰ sua maior <strong>mÃ¡quina de vendas</strong>
    </h3>

    <p class="description">
      PÃ¡ginas criadas <span>com propÃ³sito,</span> <span class="grey"><span>design e performance para</span> <span>gerar resultados reais.</span></span>
    </p>

    <div class="content">
      <p>NA AMXCOM, NÃƒO CRIAMOS SITES, <strong>CRIAMOS JORNADAS DE CONVERSÃƒO.</strong></p>
      <p>Cada pÃ¡gina Ã© pensada com storytelling, UX, copywriting e SEO alinhados Ã  estratÃ©gia comercial do seu negÃ³cio.</p>
    </div>
  </div>

  <div class="m-site-result">

    <div class="m-site-result-wrapper">

      <img src="<?= $theme_uri ?>/dist/img/site-image.png" alt="MÃ£o segurando smartphone com pÃ¡gina de vendas exibindo a mensagem 'Transformar sua vida e seu negÃ³cio'" loading="lazy">

      <div class="m-site-result-title-wrapper">
        <span class="m-site-result-title">O resultado?</span>
        <span class="m-site-result-subtitle">Sites que encantam, explicam e vendem.</span>
      </div>
      
      <div class="m-site-list">
        
        <div class="container">
          <ul>
            <li>
              Arquitetura de <strong>informaÃ§Ã£o estratÃ©gica</strong>
            </li>
            <li>
              <strong>Copywriting</strong> com gatilhos de diferenciaÃ§Ã£o
            </li>
            <li>
              <strong>OtimizaÃ§Ã£o</strong> de velocidade, SEO e performance
            </li>
            <li>
              <strong>IntegraÃ§Ã£o total</strong> com CRM e automaÃ§Ãµes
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



 