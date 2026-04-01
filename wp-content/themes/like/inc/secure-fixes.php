<?php

// Block user enumeration via REST API
add_filter('rest_endpoints', function($endpoints) {
    if (isset($endpoints['/wp/v2/users'])) {
        unset($endpoints['/wp/v2/users']);
    }
    if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) {
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// Block oembed author leakage
add_filter('oembed_response_data', function ($data) {
    unset($data['author_name']);
    unset($data['author_url']);
    return $data;
});

// Block author ID enumeration via redirect
add_action('template_redirect', function () {
    if (is_author()) {
        wp_redirect(home_url(), 301);
        exit;
    }
});

// Generic login error (no username oracle)
add_filter('login_errors', function () {
    return 'Invalid credentials.';
});

# Hide WordPress version
remove_action('wp_head', 'wp_generator');

#  Block version in RSS (optional hardening)
add_filter('the_generator', '__return_empty_string');

# This way admin assets keep their version parameter, frontend doesn't expose it.
// add_filter('style_loader_src', 'remove_wp_version_from_assets');
// add_filter('script_loader_src', 'remove_wp_version_from_assets');

// function remove_wp_version_from_assets($src) {
//     if (!is_admin() && strpos($src, 'ver=')) {
//         $src = remove_query_arg('ver', $src);
//     }
//     return $src;
// }