<?php
/*
 * Register custom blocks
 */

add_action('init', function () {
    /*
     * logo
     */
    register_block_type('like/logo', [
        'render_callback' => function () {

            $logo = get_option('like_logo');

            if (!$logo) return '';

            return '<a href="' . esc_url( home_url( '/' ) ) . '"><img class="like-logo" src="' . esc_url($logo) . '" alt="Logo"></a>';
        }
    ]);

    /*
     * carousel
     */
    register_block_type( 'like/carousel', [
        'render_callback' => 'like_render_carousel',
    ] );

    /*
    * FAQ block
    */
    register_block_type( 'like/faq', [
        'render_callback' => 'like_render_faq_block',
    ] );

    /*
     * footer copyright
     */
    register_block_type('like/copyright', [
        'render_callback' => function () {
            $copyright = get_option('like_footer_copyright', '© ' . date('Y') . ' ' . get_bloginfo('name'));
            
            return wp_kses_post( $copyright );
        }
    ]);
});