<?php

define('LIKE_VERSION', '3.0.4');

require_once __DIR__ . '/inc/faq-meta.php';

require_once __DIR__ . '/inc/secure-fixes.php';
require_once __DIR__ . '/inc/cleanup-wp.php';
require_once __DIR__ . '/inc/admin.php';
require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/head-tags.php';
require_once __DIR__ . '/inc/navigation.php';
require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/admin/theme-carousel-settings.php';
require_once __DIR__ . '/inc/frontend/theme-carousel-render.php';
require_once __DIR__ . '/inc/frontend/popup-render.php';
require_once __DIR__ . '/inc/enqueue-snippet.php';

//require_once __DIR__ . '/inc/options.php';

//require_once __DIR__ . '/inc/image-sizes.php';

add_action('wp_head', function () {

    // WebSite schema (home)
    if (is_front_page() || is_home()) {

        $data = [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => get_bloginfo('name'),
            'url'      => home_url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => home_url('/?s={search_term_string}'),
                'query-input' => 'required name=search_term_string'
            ]
        ];

        echo '<script type="application/ld+json">'
            . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            . '</script>';
        return;
    }

    // Article schema
    if (is_single() && get_post_type() === 'post') {

        global $post;

        $image = '';
        if (has_post_thumbnail($post)) {
            $img = wp_get_attachment_image_src(get_post_thumbnail_id($post), 'full');
            if (!empty($img[0])) $image = $img[0];
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type'    => 'Article',
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id'   => get_permalink($post)
            ],
            'headline' => get_the_title($post),
            'datePublished' => get_the_date(DATE_W3C, $post),
            'dateModified'  => get_the_modified_date(DATE_W3C, $post),
            'author' => [
                '@type' => 'Person',
                'name'  => get_the_author_meta('display_name', $post->post_author)
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name'  => get_bloginfo('name'),
                'url'   => home_url('/')
            ]
        ];

        if ($image) {
            $data['image'] = [$image];
        }

        echo '<script type="application/ld+json">'
            . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            . '</script>';
    }
}, 20);

// Yoast breadcrumbs shortcode: [yoast_breadcrumbs]
add_shortcode('yoast_breadcrumbs', function () {
    if (function_exists('yoast_breadcrumb')) {
        return yoast_breadcrumb('<nav class="cbfu-breadcrumbs" aria-label="Breadcrumbs">', '</nav>', false);
    }
    return '';
});


// add_action('wp_enqueue_scripts', function () {
// 
    // $version = getenv('DEPLOY_VERSION') ?: '0.3.0';
//    wp_enqueue_style('like-style', get_stylesheet_uri(), [], $version);

    // Adjust path if your theme structure differs
    // wp_enqueue_script(
    //     't1-sidebar-toggle',
    //     get_stylesheet_directory_uri() . '/assets/js/sidebar-toggle.js',
    //     [],
    //     '1.0.0',
    //     true
    // );
//
//    wp_enqueue_style(
//        'like-toc',
//        get_theme_file_uri('/assets/css/toc.css'),
//        [],
//        filemtime(get_theme_file_path('/assets/css/toc.css'))
//    );

//    wp_enqueue_style(
//        'like-menu-icon',
//        get_theme_file_uri('/assets/css/menu-icon.css'),
//        [],
//        filemtime(get_theme_file_path('/assets/css/menu-icon.css'))
//    );

//    wp_enqueue_style(
//        'like-faq',
//        get_theme_file_uri('/assets/css/faq.css'),
//        [],
//        filemtime(get_theme_file_path('/assets/css/faq.css'))
//    );

//    wp_enqueue_style(
//        'like-carousel',
//        get_theme_file_uri('/assets/css/carousel.css'),
//        [],
//        filemtime(get_theme_file_path('/assets/css/carousel.css'))
//    );

    // wp_enqueue_script(
    //     't1-carousel',
    //     get_theme_file_uri('/assets/js/carousel.js'),
    //     [],
    //     filemtime(get_theme_file_path('/assets/js/carousel.js')),
    //     true
    // );
// });

//add_action( 'init', 't1_register_carousel_block' );
//
//function t1_register_carousel_block() {
//
//    register_block_type( 't1/carousel', [
//        'render_callback' s=> 't1_render_carousel',
//    ] );
//
//}

/*
 * Limit current breadcrumb item to 3 words
 * */

add_filter('wpseo_breadcrumb_links', function ($links) {

    if (empty($links)) return $links;

    // Get last breadcrumb item (current page)
    $last_index = count($links) - 1;

    if (!isset($links[$last_index]['text'])) return $links;

    $text = $links[$last_index]['text'];

    // Split into words
    $words = preg_split('/\s+/', trim($text));

    if (count($words) > 3) {
        $links[$last_index]['text'] = implode(' ', array_slice($words, 0, 3)) . '…';
    }

    return $links;

});

add_filter('use_block_editor_for_post', '__return_false');
add_filter('use_block_editor_for_post_type', '__return_false');