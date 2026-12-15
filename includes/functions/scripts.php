<?php

function custom_js()
{
    if ($GLOBALS['pagenow'] === 'wp-login.php' || is_admin()) {
        return;
    }

    $theme_uri  = get_template_directory_uri();
    $theme_path = get_template_directory();

    $json_path = $theme_path . '/assets/assets.json';

    if (!file_exists($json_path)) {
        return;
    }

    $versions = json_decode(file_get_contents($json_path), true);

    if (!empty($versions['vendor.js'])) {
        wp_enqueue_script(
            'vendor',
            $theme_uri . '/assets/js/' . $versions['vendor.js'],
            [],
            null,
            true
        );
    }

    if (!empty($versions['main.js'])) {
        wp_enqueue_script(
            'main',
            $theme_uri . '/assets/js/' . $versions['main.js'],
            ['vendor'],
            null,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'custom_js');


 
function custom_css()
{
    if ($GLOBALS['pagenow'] === 'wp-login.php' || is_admin()) {
        return;
    }

    $theme_uri  = get_template_directory_uri();
    $theme_path = get_template_directory();
    $json_path  = $theme_path . '/assets/assets.json';

    if (!file_exists($json_path)) {
        return;
    }

    $versions = json_decode(file_get_contents($json_path), true);

    wp_enqueue_style('fonts-css', $theme_uri . '/assets/fonts/style.css', [], null);

    wp_enqueue_style(
        'vendor-css',
        $theme_uri . '/assets/css/vendor.css',
        [],
        null
    );

    if (!empty($versions['main.css'])) {
        wp_enqueue_style(
            'main-css',
            $theme_uri . '/assets/css/' . $versions['main.css'],
            [],
            null
        );
    }

     if (is_page_template('template-homepage.php') && !empty($versions['home.css'])) {
        wp_enqueue_style(
            'home-css',
            $theme_uri . '/assets/css/' . $versions['home.css'],
            [],
            null
        );
    }

    if (is_single() && !empty($versions['single.css'])) {
        wp_enqueue_style(
            'single-css',
            $theme_uri . '/assets/css/' . $versions['single.css'],
            [],
            null
        );
    }

    if (is_home() && !empty($versions['blog.css'])) {
        wp_enqueue_style(
            'blog-css',
            $theme_uri . '/assets/css/' . $versions['blog.css'],
            [],
            null
        );
    }

    if (is_page() && !is_page_template('template-homepage.php') && !empty($versions['page.css'])) {
        wp_enqueue_style(
            'page-css',
            $theme_uri . '/assets/css/' . $versions['page.css'],
            [],
            null
        );
    }
}
add_action('wp_enqueue_scripts', 'custom_css');


