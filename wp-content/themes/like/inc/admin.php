<?php
/*
 * Theme Settings Page — tabbed layout
 */

add_action( 'admin_menu', function () {
    add_menu_page(
        'Theme Settings',
        'Theme Settings',
        'manage_options',
        'like-theme-settings',
        'like_theme_settings_page',
        'dashicons-admin-generic',
        60
    );
} );

require_once __DIR__ . '/admin/logo-settings.php';
require_once __DIR__ . '/admin/seo-settings.php';
require_once __DIR__ . '/admin/footer-settings.php';
require_once __DIR__ . '/admin/popup-settings.php';
require_once __DIR__ . '/admin/banner-settings.php';
require_once __DIR__ . '/admin/integrations-settings.php';
require_once __DIR__ . '/admin/theme-carousel-settings.php';

// ── Tab definitions ───────────────────────────────────────────────────────────

function like_settings_get_tabs(): array {
    return [
        'general'      => __( 'General', 'like-theme' ),
        'popup'        => __( 'Popup', 'like-theme' ),
        'carousel'     => __( 'Carousel', 'like-theme' ),
        'banners'      => __( 'Banners', 'like-theme' ),
        'integrations' => __( 'Integrations', 'like-theme' ),
    ];
}

function like_settings_current_tab(): string {
    $tabs = like_settings_get_tabs();
    $tab  = sanitize_key( $_GET['tab'] ?? 'general' );
    return array_key_exists( $tab, $tabs ) ? $tab : 'general';
}

function like_settings_render_tabs(): void {
    $tabs    = like_settings_get_tabs();
    $current = like_settings_current_tab();
    $base    = admin_url( 'admin.php?page=like-theme-settings' );

    echo '<nav class="nav-tab-wrapper wp-clearfix" style="margin-bottom:20px">';
    foreach ( $tabs as $slug => $label ) {
        $url   = add_query_arg( 'tab', $slug, $base );
        $class = $slug === $current ? 'nav-tab nav-tab-active' : 'nav-tab';
        echo '<a href="' . esc_url( $url ) . '" class="' . esc_attr( $class ) . '">'
           . esc_html( $label ) . '</a>';
    }
    echo '</nav>';
}

// ── Page render ───────────────────────────────────────────────────────────────

function like_theme_settings_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $tab = like_settings_current_tab();
    ?>
    <div class="wrap">
        <h1><?php _e( 'Theme Settings', 'like-theme' ); ?></h1>

        <?php like_settings_render_tabs(); ?>

        <form method="post" action="options.php">
            <?php
            match ( $tab ) {
                'general'      => like_settings_tab_general(),
                'popup'        => like_settings_tab_popup(),
                'carousel'     => like_settings_tab_carousel(),
                'banners'      => like_settings_tab_banners(),
                'integrations' => like_settings_tab_integrations(),
                default        => like_settings_tab_general(),
            };
            ?>
        </form>
    </div>
    <?php
}

// ── Tab renderers ─────────────────────────────────────────────────────────────

function like_settings_tab_general(): void {
    settings_fields( 'like_settings_general' );
    do_settings_sections( 'like-theme-settings-general' );
    submit_button();
}

function like_settings_tab_popup(): void {
    settings_fields( 'like_settings_popup' );
    do_settings_sections( 'like-theme-settings-popup' );
    submit_button();
}

function like_settings_tab_carousel(): void {
    settings_fields( 'like_settings_carousel' );
    do_settings_sections( 'like-theme-settings-carousel' );
    submit_button();
}

function like_settings_tab_banners(): void {
    settings_fields( 'like_settings_banners' );
    do_settings_sections( 'like-theme-settings-banners' );
    submit_button();
}

function like_settings_tab_integrations(): void {
    settings_fields( 'like_settings_integrations' );
    do_settings_sections( 'like-theme-settings-integrations' );
    submit_button();
}
