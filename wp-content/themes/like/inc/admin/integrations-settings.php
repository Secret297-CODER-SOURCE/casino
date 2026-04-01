<?php
/*
 * Integrations (GTM, Google Site Verification) — Integrations tab
 */

add_action( 'admin_init', function () {
    register_setting( 'like_settings_integrations', 'like_gtm_id', [
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    register_setting( 'like_settings_integrations', 'like_gsv_token', [
        'sanitize_callback' => 'sanitize_text_field',
    ] );

    add_settings_section(
        'like_integrations_section',
        'Integrations',
        '__return_false',
        'like-theme-settings-integrations'
    );

    add_settings_field(
        'like_gtm_id',
        'Google Tag Manager ID',
        'like_gtm_id_field_cb',
        'like-theme-settings-integrations',
        'like_integrations_section'
    );

    add_settings_field(
        'like_gsv_token',
        'Google Site Verification',
        'like_gsv_token_field_cb',
        'like-theme-settings-integrations',
        'like_integrations_section'
    );
} );

function like_gtm_id_field_cb(): void {
    $val = get_option( 'like_gtm_id', '' );
    ?>
    <input type="text"
           id="like_gtm_id"
           name="like_gtm_id"
           value="<?php echo esc_attr( $val ); ?>"
           class="regular-text"
           placeholder="GTM-XXXXXXX">
    <p class="description">Paste your GTM container ID.</p>
    <?php
}

function like_gsv_token_field_cb(): void {
    $val = get_option( 'like_gsv_token', '' );
    ?>
    <input type="text"
           id="like_gsv_token"
           name="like_gsv_token"
           value="<?php echo esc_attr( $val ); ?>"
           class="regular-text"
           placeholder="Paste verification token only">
    <p class="description">Token only — the meta tag is output automatically.</p>
    <?php
}
