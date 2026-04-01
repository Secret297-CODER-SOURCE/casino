<?php
/*
 * Frontend Language — General tab
 */

add_action( 'admin_init', function () {
    register_setting( 'like_settings_general', 'like_frontend_locale' );

    add_settings_field(
        'like_frontend_locale',
        'Frontend Language',
        'like_frontend_locale_field_cb',
        'like-theme-settings-general',
        'like_main_section'
    );
} );

function like_frontend_locale_field_cb() {
    $value   = get_option( 'like_frontend_locale', 'ru_RU' );
    $locales = [
        'en_US' => 'English',
        'ru_RU' => 'Russian (Русский)',
        'kk'    => 'Kazakh (Қазақша)',
        'uz_UZ' => "Uzbek (O'zbekcha)",
        'az'    => 'Azerbaijani (Azərbaycanca)',
    ];
    ?>
    <select name="like_frontend_locale">
        <?php foreach ( $locales as $code => $label ) : ?>
            <option value="<?php echo esc_attr( $code ); ?>" <?php selected( $value, $code ); ?>>
                <?php echo esc_html( $label ); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <p class="description">Language shown to visitors on the frontend.</p>
    <?php
}

// Apply locale on frontend only
add_filter( 'locale', function ( $locale ) {
    if ( ! is_admin() ) {
        return get_option( 'like_frontend_locale', 'ru_RU' );
    }
    return $locale;
} );

add_filter( 'language_attributes', function ( $output ) {
    if ( ! is_admin() ) {
        $lang = str_replace( '_', '-', get_option( 'like_frontend_locale', 'ru_RU' ) );
        return 'lang="' . esc_attr( $lang ) . '"';
    }
    return $output;
} );

// Sync Yoast og:locale with frontend locale
add_filter( 'wpseo_locale', function () {
    if ( ! is_admin() ) {
        $locale     = get_option( 'like_frontend_locale', 'ru_RU' );
        $locale_map = [
            'en_US' => 'en_US',
            'ru_RU' => 'ru_RU',
            'kk'    => 'kk_KZ',
            'uz_UZ' => 'uz_UZ',
            'az'    => 'az_AZ',
        ];
        return $locale_map[ $locale ] ?? $locale;
    }
    return 'en_US';
} );
