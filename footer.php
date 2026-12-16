<?php global $theme_uri;
$facebook = get_field("facebook", "options");
$instagram = get_field("instagram", "options");
$linkedin = get_field("linkedin", "options");
$youtube = get_field("youtube", "options");
$whatsapp = get_field("whatsapp", "options");
$telefone = get_field("telefone", "options");
$email = get_field("email", "options");

$calltoaction = get_field("calltoaction", "options");
?>
</main>

<footer class="m-footer" id="contato" role="contentinfo" aria-label="RodapÃ©">

    <div class="container">
        
<a href="<?= home_url() ?>" class="m-header__main__logo" title="Voltar para a Home">
    <?php if (is_front_page()): ?>
        <img
            src="<?= $theme_uri ?>/dist/img/logo-footer.png"
            width="146"
            height="94"
            alt="<?php echo get_bloginfo("name"); ?>"
            class="m-footer-logo"
            data-pagespeed-no-transform
        >
    <?php else: ?>
        <img
            src="<?= $theme_uri ?>/dist/img/logo.png"
            width="146"
            height="94"
            alt="<?php echo get_bloginfo("name"); ?>"
            class="m-footer-logo"
            data-pagespeed-no-transform
        >
    <?php endif; ?>
</a>

        
        <div class="m-footer-wrapper">
            <ul class="m-footer-social">
                <?php if ($facebook): ?>
                <li>
                    <a href="<?= $facebook ?>" aria-label="Acessar facebook" target="_blank">
                        <img src="<?= $theme_uri ?>/dist/img/icons/facebook.svg" width="28" height="28" alt="Facebook">
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($instagram): ?>
                <li>
                    <a href="<?= $instagram ?>" aria-label="Acessar instagram" target="_blank">
                        <img src="<?= $theme_uri ?>/dist/img/icons/instagram.svg" width="28" height="28" alt="Instagram">
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($youtube): ?>
                <li>
                    <a href="<?= $youtube ?>" aria-label="Acessar youtube" target="_blank">
                        <img src="<?= $theme_uri ?>/dist/img/icons/youtube.svg" width="28" height="28" alt="YouTube">
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($linkedin): ?>
                <li>
                    <a href="<?= $linkedin ?>" aria-label="Acessar linkedin" target="_blank">
                        <img src="<?= $theme_uri ?>/dist/img/icons/linkedin.svg" width="28" height="28" alt="LinkedIn">
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <div class="m-footer-telefone"><?= $telefone ?: "" ?></div>
            
            <div class="m-footer-email"><?= $email ?: "" ?></div>

            <div class="m-footer-endereco">Av Rafael Vitta, 1100 SALA 4 <br> SÃ£o Domingos, Americana - SP</div>
        </div>

    </div>

    <?php get_template_part(
      "/template-parts/layouts/footer-copyright",
      "copyright",
      []
    ); ?>
    
    <?php if ($calltoaction): ?>
        <?php get_template_part(
          "/template-parts/modules/whatsapp-badge",
          "whatsapp",
          [
            "whatsapp" => $calltoaction,
          ]
        ); ?>
    <?php endif; ?>

</footer>


<script async defer crossorigin="anonymous" src="https://connect.facebook.net/pt_BR/sdk.js#xfbml=1&version=v15.0" nonce="BGQ1UMHJ"></script>

<?php wp_footer(); ?>
</body>
</html>
<!--

â–ˆâ–‘â–ˆ â–ˆâ–‘â–‘ â–ˆâ–„â–‘â–ˆ â–ˆâ–„â–‘â–ˆ â–ˆâ–„â–‘â–ˆ â–ˆâ–€
â–ˆâ–€â–ˆ â–ˆâ–„â–„ â–ˆâ–‘â–€â–ˆ â–ˆâ–‘â–€â–ˆ â–ˆâ–‘â–€â–ˆ â–„â–ˆ
Æ¸ÌµÌ¡ÓœÌµÌ¨Ì„Æ· ð—ð–¾ð—…ð–¾ð—‡ð–ºð—‡ð—‡ð—Œ ð–½ð–¾ð—
-->