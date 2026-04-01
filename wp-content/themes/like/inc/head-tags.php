<?php
/*
 * Head tags — GTM script + Google Site Verification meta.
 * Settings are managed in Theme Settings > Integrations.
 * Option keys: like_gtm_id, like_gsv_token.
 */

// GTM script in <head>
add_action( 'wp_head', function () {
    $gtm_id = trim( get_option( 'like_gtm_id', '' ) );
    if ( empty( $gtm_id ) ) return;
    ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_js( $gtm_id ); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo esc_js( $gtm_id ); ?>');
    </script>
    <?php
}, 1 );

// Google Site Verification meta tag
add_action( 'wp_head', function () {
    $token = trim( get_option( 'like_gsv_token', '' ) );
    if ( ! $token ) return;
    echo '<meta name="google-site-verification" content="' . esc_attr( $token ) . '">' . "\n";
}, 3 );
