<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P6B436G"
    height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>

    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/pt_BR/sdk.js#xfbml=1&version=v7.0&appId=1656737397951187&autoLogAppEvents=1"></script>
    

    <?php get_template_part('/template-parts/layouts/header'); ?>
