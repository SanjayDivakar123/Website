<?php
if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
    $parent_version = wp_get_theme('hello-elementor')->get('Version');
    wp_enqueue_style('hello-elementor', get_template_directory_uri() . '/style.css', [], $parent_version);
    wp_enqueue_style('hello-elementor-child', get_stylesheet_directory_uri() . '/assets/css/custom.css', ['hello-elementor'], wp_get_theme()->get('Version'));
    wp_enqueue_script('hello-elementor-child', get_stylesheet_directory_uri() . '/assets/js/custom.js', ['jquery'], wp_get_theme()->get('Version'), true);
});

// Permitir upload de SVG
add_filter('upload_mimes', function ($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});

// Corrigir verificação de tipo de arquivo no WordPress 5.8+
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);

    if ($ext === 'svg') {
        $data['ext'] = 'svg';
        $data['type'] = 'image/svg+xml';
    }

    return $data;
}, 10, 4);

add_filter('language_attributes', function($output){
  $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
  $is_chrome = (strpos($ua, 'Chrome/') !== false) 
            && (strpos($ua, 'Edg/') === false) 
            && (strpos($ua, 'OPR/') === false);
  if ($is_chrome) {
    // adiciona classe no <html>
    $output .= ' class="is-chromium"';
  }
  return $output;
});




function jc_post_tags_pills_shortcode($atts = []) {
    $atts = shortcode_atts([
        'label' => '',
        'show_label' => 'false',
    ], $atts);

    $post_id = get_the_ID();
    if (!$post_id) return '';

    $tags = get_the_tags($post_id);
    if (empty($tags) || is_wp_error($tags)) return '';

   $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H5a2 2 0 0 0-2 2v4.59A2 2 0 0 0 3.83 11l9.59 9.59a2 2 0 0 0 2.83 0l4.34-4.34a2 2 0 0 0 0-2.83ZM7.5 8A1.5 1.5 0 1 1 9 6.5 1.5 1.5 0 0 1 7.5 8Z"/></svg>';

    $out = '<div class="jc-tags-wrap">';

    if ($atts['show_label'] === 'true' && $atts['label']) {
        $out .= '<span class="jc-tag-label">' . $icon . '<span>' . esc_html($atts['label']) . '</span></span>';
    }

    foreach ($tags as $tag) {
        $out .= '<span class="jc-tag-pill">';
        $out .= $icon . '<span>' . esc_html($tag->name) . '</span>';
        $out .= '</span>';
    }

    $out .= '</div>';

    return $out;
}
add_shortcode('post_tags_pills', 'jc_post_tags_pills_shortcode');


add_action('elementor/query/featured', function($query) {
    $query->set('post_type', 'post');
    $query->set('posts_per_page', 1);
    $query->set('category_name', 'featured');
});

