<?php 
global $theme_uri; 
$calltoaction = @$args['calltoaction'];
?>

<section class="m-posts">
  <div class="m-posts-wrapper">
    
    <div class="m-posts-container">

      <h2 class="m-posts-title">
        POSTAR NÃƒO Ã‰ ESTRATÃ‰GIA.
      </h2>

      <h3 class="m-posts-subtitle">
        Ã‰ TÃTICÐ.
      </h3> 

      <p class="m-posts-descricao">
        <span>A verdadeira presenÃ§a digital comeÃ§a com</span>
        <strong>propÃ³sito, posicionamento e performance.</strong>
      </p>
    </div>

    <div class="m-posts-img">
      <img src="<?= $theme_uri ?>/dist/img/celular.png" width="375" height="402" alt="Smartphone com a presenÃ§a digital da AMXCOM" loading="lazy">
    </div>

    <div class="m-posts-content">
      <p>Na AMXCOM, a gestÃ£o de redes sociais Ã© <strong>inteligente, estratÃ©gica e orientada a resultados reais.</strong></p>

      <p>Cada publicaÃ§Ã£o, cada criativo e cada legenda tem um objetivo: <strong>gerar lembranÃ§a, desejo e conversÃ£o.</strong></p>
    </div>

    <ul>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/dist/img/planejamento.png" alt="Ãcone Planejamento EstratÃ©gico" loading="lazy"></div>
          Planejamento estratÃ©gico de conteÃºdo
        </div>
      </li>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/dist/img/campanha.png" alt="ConexÃ£o comercial e campanhas pagas" loading="lazy"></div>
          ConexÃ£o direta com o comercial e campanhas pagas
        </div>
      </li>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/dist/img/relatorio.png" alt="RelatÃ³rios de desempenho" loading="lazy"></div>
          RelatÃ³rios de performance e indicadores de engajamento e ROI
        </div>
      </li>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/dist/img/ajuste-de-contraste.png" alt="Acompanhamento e ajustes contÃ­nuos" loading="lazy"></div>
          Acompanhamento prÃ³ximo e ajustes contÃ­nuos
        </div>
      </li>
    </ul>

    <div class="m-posts-button">
      <div class="m-button">
          <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
              <span>Quero uma presenÃ§a digital estratÃ©gica</span>
          </a>
      </div>
    </div>
  </div>
</section>