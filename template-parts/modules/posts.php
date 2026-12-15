<?php 
global $theme_uri; 
$calltoaction = @$args['calltoaction'];
?>

<section class="m-posts">
  <div class="m-posts-wrapper">
    
    <div class="m-posts-container">

      <h2 class="m-posts-title">
        POSTAR NÃO É ESTRATÉGIA.
      </h2>

      <h3 class="m-posts-subtitle">
        É TÁTICА.
      </h3> 

      <p class="m-posts-descricao">
        <span>A verdadeira presença digital começa com</span>
        <strong>propósito, posicionamento e performance.</strong>
      </p>
    </div>

    <div class="m-posts-img">
      <img src="<?= $theme_uri ?>/assets/img/celular.png" width="375" height="402" alt="Smartphone com a presença digital da AMXCOM" loading="lazy">
    </div>

    <div class="m-posts-content">
      <p>Na AMXCOM, a gestão de redes sociais é <strong>inteligente, estratégica e orientada a resultados reais.</strong></p>

      <p>Cada publicação, cada criativo e cada legenda tem um objetivo: <strong>gerar lembrança, desejo e conversão.</strong></p>
    </div>

    <ul>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/assets/img/planejamento.png" alt="Ícone Planejamento Estratégico" loading="lazy"></div>
          Planejamento estratégico de conteúdo
        </div>
      </li>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/assets/img/campanha.png" alt="Conexão comercial e campanhas pagas" loading="lazy"></div>
          Conexão direta com o comercial e campanhas pagas
        </div>
      </li>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/assets/img/relatorio.png" alt="Relatórios de desempenho" loading="lazy"></div>
          Relatórios de performance e indicadores de engajamento e ROI
        </div>
      </li>
      <li>
        <div class="m-post-item">
          <div class="m-posts-icon"><img src="<?= $theme_uri ?>/assets/img/ajuste-de-contraste.png" alt="Acompanhamento e ajustes contínuos" loading="lazy"></div>
          Acompanhamento próximo e ajustes contínuos
        </div>
      </li>
    </ul>

    <div class="m-posts-button">
      <div class="m-button">
          <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
              <span>Quero uma presença digital estratégica</span>
          </a>
      </div>
    </div>
  </div>
</section>