<?php
/*
 * Footer Copyright — General tab
 */

add_action( 'admin_init', function () {
    register_setting( 'like_settings_general', 'like_footer_copyright' );

    add_settings_field(
        'like_footer_copyright',
        'Footer Copyright',
        'like_footer_copyright_field_cb',
        'like-theme-settings-general',
        'like_main_section'
    );
} );

function like_footer_copyright_field_cb() {
    $text = get_option( 'like_footer_copyright', '© ' . date( 'Y' ) . ' ' . get_bloginfo( 'name' ) );
    ?>
    <input
        type="text"
        id="like_footer_copyright"
        name="like_footer_copyright"
        value="<?php echo esc_attr( $text ); ?>"
        class="regular-text"
    />
    <p class="description">Displayed in the footer. Supports plain text.</p>
    <?php
}
