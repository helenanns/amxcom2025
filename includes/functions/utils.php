<?php

// Remove Admin bar
function remove_admin_bar()
{
    return false;
}
add_filter('show_admin_bar', 'remove_admin_bar');

function amxcom_get_image_alt($image, $fallback = 'Imagem do projeto') {
    $alt = is_array($image) && !empty($image['alt']) ? trim(wp_strip_all_tags($image['alt'])) : '';
    $url = is_array($image) && !empty($image['url']) ? $image['url'] : '';
    $filename = $url !== '' ? basename(parse_url($url, PHP_URL_PATH)) : '';

    if (
        $alt === '' ||
        ($filename !== '' && strcasecmp($alt, $filename) === 0) ||
        preg_match('/\.(?:jpe?g|png|gif|webp|svg)$/i', $alt) ||
        preg_match('/^(?:dsc|img|image|foto|captur[ae]|p(?:hoto)?)[-_ ]?\d+/i', $alt)
    ) {
        return $fallback;
    }

    return $alt;
}

function custom_excerpt_length($excerpt) {
    $limit = 130; 
    if (strlen($excerpt) > $limit) {
        $excerpt = substr($excerpt, 0, $limit) . '(...)';
    }
    return $excerpt;
}
add_filter('the_excerpt', 'custom_excerpt_length'); 


add_filter( 'wp_enqueue_scripts', 'change_default_jquery', PHP_INT_MAX );
function change_default_jquery( ){
    wp_dequeue_script( 'jquery');
    wp_deregister_script( 'jquery');   
}

function remover_classes_de_ancoras_no_menu($classes, $item) {
    if (isset($item->url) && strpos($item->url, '#') !== false && !is_front_page()) {
        $classes = array_diff($classes, ['current-menu-item', 'current_page_item']);
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'remover_classes_de_ancoras_no_menu', 10, 2);


function remove_dashicons_css() {
  if ( ! is_admin() && ! is_user_logged_in() ) {
    wp_deregister_style( 'dashicons' );
    wp_dequeue_style( 'dashicons' );
  }
}
add_action( 'wp_enqueue_scripts', 'remove_dashicons_css', 100 );


// Desativa suporte a comentários
function disable_comments_post_types_support() {
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
}
add_action('init', 'disable_comments_post_types_support');

// Fecha comentários existentes
function disable_comments_status() {
    return false;
}
add_filter('comments_open', 'disable_comments_status', 20, 2);
add_filter('pings_open', 'disable_comments_status', 20, 2);

// Oculta comentários no admin
function disable_comments_admin_menu() {
    remove_menu_page('edit-comments.php');
}
add_action('admin_menu', 'disable_comments_admin_menu');


/**
 * Desativa o sitemap XML do Yoast SEO.
 */
add_filter('wpseo_sitemaps_enabled', '__return_false');


/**
 * Sitemap XML personalizado.
 */
add_action('template_redirect', function () {

    $request_path = untrailingslashit(
        wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
    );

    $sitemap_path = untrailingslashit(
        wp_parse_url(home_url('/sitemap.xml'), PHP_URL_PATH)
    );

    if ($request_path !== $sitemap_path) {
        return;
    }

    // Limpa qualquer saída anterior, como espaços ou <br>.
    while (ob_get_level()) {
        ob_end_clean();
    }

    status_header(200);
    header('Content-Type: application/xml; charset=UTF-8');
    header('X-Robots-Tag: noindex', true);

    $post_types = get_post_types([
        'public' => true,
    ], 'names');

    unset($post_types['attachment']);

    $posts = get_posts([
        'post_type'        => $post_types,
        'post_status'      => 'publish',
        'posts_per_page'   => -1,
        'orderby'          => 'modified',
        'order'            => 'DESC',
        'fields'           => 'ids',
        'suppress_filters' => false,
    ]);

    $urls = [];

    $urls[home_url('/')] = gmdate('c');

    foreach ($posts as $post_id) {

        $url = get_permalink($post_id);

        if (!$url) {
            continue;
        }

        $urls[$url] = get_post_modified_time(
            'c',
            true,
            $post_id
        );
    }

    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    echo "\n";

    foreach ($urls as $url => $lastmod) {

        echo "    <url>\n";
        echo '        <loc>' . esc_url($url) . "</loc>\n";
        echo '        <lastmod>' . esc_html($lastmod) . "</lastmod>\n";
        echo "    </url>\n";
    }

    echo '</urlset>';

    exit;

}, 0);
