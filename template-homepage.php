<?php
/** Template Name: Homepage */
global $theme_uri;
get_header();

$fields = get_fields();
$banner_principal  = $fields['banner_principal'];
$marcas  = $fields['marcas'];
$embalagens  = $fields['embalagens'];
$eventos  = $fields['eventos'];
$depoimentos  = $fields['depoimentos'];
$videos  = $fields['videos'];

$calltoaction = get_field('calltoaction', 'options');

?>

<main class="l-main">
    <h1 class="hidden"><?= esc_html(
    	get_bloginfo('name')  ) ?>: estratégia, criatividade e gestão de marketing paa marcas que querem liderar</h1>

    <?php if (!empty($banner_principal)):
    	get_template_part('/template-parts/modules/banners/banner-hero', 'banner-hero', [
    		'banner_principal'     => $banner_principal,
				'calltoaction' => $calltoaction
    	]);
    endif;
    
    if (!empty($marcas)):
    	get_template_part('/template-parts/modules/marcas', 'marcas', [
    		'marcas'     => $marcas,
				'calltoaction' => $calltoaction	
    	]);
    endif;

		get_template_part('/template-parts/modules/posts', '', [
				'calltoaction' => $calltoaction	
		]);	

		get_template_part('/template-parts/modules/sites', '', [
				'calltoaction' => $calltoaction	
		]);	

		get_template_part('/template-parts/modules/embalagens', '', [
			'embalagens' => $embalagens,
			'calltoaction' => $calltoaction	
		]);	

		get_template_part('/template-parts/modules/eventos', '', [
			'eventos' => $eventos,
			'calltoaction' => $calltoaction	
		]);	

		get_template_part('/template-parts/modules/videos', '', [
			'videos' => $videos,
			'calltoaction' => $calltoaction	

		]);	

		get_template_part('/template-parts/modules/depoimentos', '', [
			'depoimentos' => $depoimentos,
			'calltoaction' => $calltoaction	
		]);	

		get_template_part('/template-parts/modules/resultados', '', [
			'calltoaction' => $calltoaction	
		]);	

get_footer(); ?>
