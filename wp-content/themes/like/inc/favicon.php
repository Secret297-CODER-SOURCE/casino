<?php
add_action('wp_head', function () {

    $base = home_url('/');

    echo '
<link rel="icon" type="image/png" sizes="32x32" href="' . $base . 'favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="' . $base . 'favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="' . $base . 'apple-touch-icon.png">
<link rel="manifest" href="' . $base . 'site.webmanifest">
<meta name="theme-color" content="#161616">
';
}, 5);