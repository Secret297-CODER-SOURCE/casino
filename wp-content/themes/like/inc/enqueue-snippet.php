<?php
/**
 * Enqueue compiled Vite assets
 * Add this to your theme's functions.php
 */
function like_enqueue_assets(): void {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();

    $version = getenv('DEPLOY_VERSION') ?: '0.3.0';

    // echo $version;
    // die;

    // wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    // wp_dequeue_style('wp-block-library');
    // wp_deregister_style('wp-block-library');

    // Compiled SCSS → CSS
    wp_enqueue_style(
        'like-style',
        $uri . '/dist/css/style.css',
        [],
        $version
    );

    // Vendor / plain CSS
//    wp_enqueue_style(
//        'like-vendor',
//        $uri . '/dist/css/vendor.css',
//        [ 'like-style' ],
//        file_exists( $dir . '/dist/css/vendor.css' )
//            ? filemtime( $dir . '/dist/css/vendor.css' )
//            : null
//    );

    // ES6+ JS bundle
    wp_enqueue_script(
       'like-app',
       $uri . '/dist/js/main.js',
       [],
       $version,
       true // load in footer
   );

//    wp_enqueue_script(
//        'like-faq-js',
//        $uri . '/assets/js/modules/faq-block.js',
//        [],
//        file_exists( $dir . '/assets/js/modules/faq-block.js' )
//            ? filemtime( $dir . '/assets/js/modules/faq-block.js' )
//            : null,
//        true // load in footer
//    );
}
add_action( 'wp_enqueue_scripts', 'like_enqueue_assets' );
