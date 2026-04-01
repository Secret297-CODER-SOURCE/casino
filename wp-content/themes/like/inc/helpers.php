<?php
/**
 * Environment helpers
 */

if (!function_exists('cbfu_get_env')) {
    function cbfu_get_env(): string {
        return function_exists('wp_get_environment_type')
            ? wp_get_environment_type()
            : 'production';
    }
}

if (!function_exists('cbfu_is_production')) {
    function cbfu_is_production(): bool {
        return cbfu_get_env() === 'production';
    }
}

if (!function_exists('cbfu_is_local')) {
    function cbfu_is_local(): bool {
        return in_array(cbfu_get_env(), ['local', 'development'], true);
    }
}

if (!function_exists('cbfu_is_staging')) {
    function cbfu_is_staging(): bool {
        return cbfu_get_env() === 'staging';
    }
}

function remove_jquery( ){
    wp_dequeue_script( 'jquery');
    wp_deregister_script( 'jquery');
}

add_action( 'wp_enqueue_scripts', 'like_deregister_styles', 11 );
function like_deregister_styles() {
    wp_dequeue_style( 'menu-icons-extra' );
    wp_dequeue_style( 'YSFA' );

    if ( ! is_user_logged_in() ) {
        wp_deregister_style( 'dashicons' );
    }
}

// remove admin bar on front
// add_filter('show_admin_bar', '__return_false');