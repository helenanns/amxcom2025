<?php global $theme_uri;
$calltoaction = @$args['calltoaction'];
?>

<section class="m-resultados">
  
  <div class="m-resultados-hero">
    <picture>
      <source media="(min-width: 1024px)" 
      srcset="<?= $theme_uri ?>/assets/img/resultados-bg.png">
      <img src="<?= $theme_uri ?>/assets/img/resultados-bg.jpg" alt="" width="1080" height="600" loading="lazy">
    </picture>
    <div class="container">
      <h2 class="m-resultados-title">
        RESULTADOS NÃO SE PROMETEM.
      </h2>

      <h3 class="m-resultados-subtitle">
        Se entregam.
      </h3> 

      <p>Cada projeto é uma história de transformação.</p>
    </div>
  </div>

  <div class="container">
    <div class="m-resultados-content">
      <p>Empresas que nos escolheram não apenas cresceram, <strong>mudaram a forma de pensar o marketing.</strong></p>

      <p>Ajudamos negócios de diversos segmentos a ganharem clareza, valor e resultados sustentáveis.</p>

      <div class="m-button">
         <a href="<?= esc_url( $calltoaction ); ?>" target="_blank" rel="noopener noreferrer">
              <span>Quero entender como a AMXCOM pode transformar meu negócio</span>
          </a>
      </div>

    </div>
  </div>
</section>