<?php

function dcm_toggle_like_ajax() {
    if ( empty($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'toggle_like') ) {
        wp_send_json_error(['message' => 'Requisição inválida.']);
    }

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $type    = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';

    if ( ! $post_id ) {
        wp_send_json_error(['message' => 'Post inválido.']);
    }

    $likes = (int) get_post_meta($post_id, 'post_likes_count', true);
    if ($likes < 0) $likes = 0;

    if ($type === 'like') {
        $likes++;
    } elseif ($type === 'unlike' && $likes > 0) {
        $likes--;
    }

    update_post_meta($post_id, 'post_likes_count', $likes);

    wp_send_json_success(['likes' => $likes]);
}

function dcm_check_like_status_ajax() {
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    if ( ! $post_id ) {
        wp_send_json_error(['message' => 'Post inválido.']);
    }

    $likes = (int) get_post_meta($post_id, 'post_likes_count', true);
    if ($likes < 0) $likes = 0;

    wp_send_json_success([
        'likes' => $likes,
    ]);
}

add_action('wp_ajax_toggle_like', 'dcm_toggle_like_ajax');
add_action('wp_ajax_nopriv_toggle_like', 'dcm_toggle_like_ajax');
add_action('wp_ajax_check_like_status', 'dcm_check_like_status_ajax');
add_action('wp_ajax_nopriv_check_like_status', 'dcm_check_like_status_ajax');
