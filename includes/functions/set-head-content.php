<?php

add_action('wp_head', 'head_content');
function head_content()
{
	global $theme_uri;

	$default_image = get_template_directory_uri() . '/assets/img/og-default.jpg';
	$og_image = $default_image;
	$title = trim(wp_get_document_title());

	if (is_front_page()) {
		$title = get_bloginfo('name');
	}

	if (is_singular() && !is_front_page()) {
		$description = wp_strip_all_tags(get_the_excerpt());

		if (has_post_thumbnail()) {
			$og_image = get_the_post_thumbnail_url(get_queried_object_id(), 'full');
		}
	} elseif (is_home()) {
		$title = 'Blog AMXCOM | Tecnologia, Inovação e Negócios.';
		$description =
			'Conheça o blog da AMXCOM, Hub de Inovação e Marketing. Conteúdos sobre branding, marketing estratégico, design, comunicação, embalagens e inovação para empresas.';
	} else {
		$description = get_bloginfo('description');
	}

	$description = trim(wp_strip_all_tags($description));
	if (empty($description)) {
		$description =
			'AMXCOM cria marcas fortes, estratégias digitais, embalagens, sites, vídeos e experiências para gerar resultados reais.';
	}

	$canonical = esc_url(home_url(add_query_arg(null, null)));
	?>

    <link rel="preload" as="image" href="https://amxcom.com.br/wp-content/uploads/2026/12/banner-principal-mobile-amxcom.jpg" media="(max-width: 1023px)">
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/barlow/barlow-v13-latin-regular.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/barlow/barlow-v13-latin-500.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/barlow/barlow-v13-latin-600.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/barlow/barlow-v13-latin-700.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/barlow/barlow-v13-latin-300.woff2" as="font" type="font/woff2" crossorigin="anonymous">

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo esc_html($title); ?></title>
    
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $theme_uri; ?>/assets/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $theme_uri; ?>/assets/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $theme_uri; ?>/assets/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?php echo $theme_uri; ?>/assets/img/favicon/site.webmanifest">

    <meta name="description" content="<?php echo esc_attr($description); ?>" />
    <meta property="og:title" content="<?php echo esc_attr($title); ?>" />
    <meta property="og:description" content="<?php echo esc_attr($description); ?>" />
    <meta property="og:url" content="<?php echo esc_url($canonical); ?>" />
    <meta property="og:type" content="<?php echo is_singular() && !is_front_page()
        ? 'article'
        : 'website'; ?>" />
    <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name')); ?>" />
    <meta property="og:image" content="<?php echo esc_url($og_image); ?>" />
    <meta property="og:image:secure_url" content="<?php echo esc_url($og_image); ?>" />
    <meta property="og:logo" content="<?php echo esc_url(
        get_template_directory_uri() . '/assets/img/logo.png'
    ); ?>" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>" />
    <meta name="twitter:description" content="<?php echo esc_attr($description); ?>" />

    <meta name="theme-color" content="#000000" />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <meta http-equiv="Content-Language" content="pt-br" />

    <!-- Preload fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Tag Manager -->
    <script>
    (function(w,d,s,l,i){w[l]=w[l]||[];
    w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});
    var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';
    j.async=true;
    j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
    f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-P6B436G');
    </script>
    <!-- End Google Tag Manager -->

<?php
}
?>