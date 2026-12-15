<?php 

$whatsapp  = $args['whatsapp'] ?? '';
$theme_uri = $theme_uri ?? get_template_directory_uri();

if($whatsapp) :
?>
<a
  class="m-whatsapp"
  href="<?php echo $whatsapp; ?>"
  target="_blank"
  rel="noopener noreferrer"
  title="Conversar no WhatsApp"
  aria-label="Abrir conversa no WhatsApp"
  data-action="click"
  data-category="whatsapp"
  data-label="Whatsapp Flutuante"
  data-value=""
>
  <img
    src="<?= esc_url($theme_uri) ?>/assets/img/icons/whatsapp-white.svg"
    width="34"
    height="34"
    alt="Ícone do WhatsApp"
    loading="lazy"
    decoding="async"
  >
</a>
<?php endif; ?>