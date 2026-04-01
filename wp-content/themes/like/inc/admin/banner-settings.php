<?php
/*
 * Banners — Banners tab
 */

add_action( 'admin_init', function () {
    register_setting(
        'like_settings_banners',
        'like_banners',
        [
            'sanitize_callback' => 'like_banners_sanitize'
        ]
    );

    add_settings_section(
        'like_banner_section',
        'Banners',
        function () {
            echo '<p>Manage banners (image, title, button).</p>';
        },
        'like-theme-settings-banners'
    );

    add_settings_field(
        'like_banners_field',
        'Banner Items',
        'like_banner_fields_cb',
        'like-theme-settings-banners',
        'like_banner_section'
    );
} );

function like_banners_sanitize($input) {
    if (!is_array($input)) return [];

    unset($input['__empty']);

    return array_values($input);
}

function like_banner_fields_cb() {
    $banners = get_option('like_banners', []);
    $banners = is_array($banners) ? $banners : [];
    ?>
    <div id="like-banners">
        <?php foreach ( $banners as $i => $banner ) :
            $banner_id = ! empty( $banner['banner_id'] )
                ? $banner['banner_id']
                : wp_generate_uuid4();
            ?>
            <div class="like-banner-item" style="border:1px solid #ddd; padding:15px; margin-bottom:10px;">

                <input class="like-image" type="hidden" name="like_banners[<?php echo $i; ?>][image]"
                       value="<?php echo esc_attr( $banner['image'] ?? '' ); ?>">

                <img class="like-preview" src="<?php echo esc_url( $banner['image'] ?? '' ); ?>"
                     style="max-width:150px;">

                <button type="button" class="button like-upload">Select Image</button>

                <p>
                    <input type="text" name="like_banners[<?php echo $i; ?>][title]"
                           value="<?php echo esc_attr( $banner['title'] ?? '' ); ?>"
                           placeholder="Title" style="width:100%;">
                </p>
                <p>
                    <textarea name="like_banners[<?php echo $i; ?>][desc]"
                              placeholder="Description"
                              style="width:100%;"><?php echo esc_textarea( $banner['desc'] ?? '' ); ?></textarea>
                </p>
                <p>
                    <input type="text" name="like_banners[<?php echo $i; ?>][link]"
                           value="<?php echo esc_attr( $banner['link'] ?? '' ); ?>"
                           placeholder="Link" style="width:100%;">
                </p>
                <p>
                    <input type="text" name="like_banners[<?php echo $i; ?>][btn]"
                           value="<?php echo esc_attr( $banner['btn'] ?? '' ); ?>"
                           placeholder="Button text" style="width:100%;">
                </p>
                <p style="display:flex;align-items:center;">
                    <input type="hidden" name="like_banners[<?php echo $i; ?>][banner_id]"
                           value="<?php echo esc_attr( $banner_id ); ?>">
                    <input style="width:100%;flex:1;" type="text"
                           value='[like_banner id="<?php echo $banner_id; ?>"]'
                           class="field left" readonly>
                </p>

                <button type="button" class="button like-remove">Remove</button>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="button" class="button button-primary" id="like-add-banner">Add Banner</button>
    <?php
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( $hook !== 'toplevel_page_like-theme-settings' ) return;

    wp_enqueue_media();

    wp_enqueue_script(
        'like-admin',
        get_template_directory_uri() . '/assets/js/admin/like-admin.js',
        [],
        '1.0.0',
        true
    );
} );

/*
 * Shortcode
 */
add_shortcode( 'like_banner', function ( $atts ) {
    $atts    = shortcode_atts( [ 'id' => 0 ], $atts );
    $banners = get_option( 'like_banners', [] );
    $id      = (string) $atts['id'];
    $b       = null;

    foreach ( $banners as $banner ) {
        if ( ! empty( $banner['banner_id'] ) && $banner['banner_id'] === $id ) {
            $b = $banner;
            break;
        }
    }

    if ( ! $b ) return '';

    ob_start();
    ?>
    <div class="cta-banner">
        <?php if ( ! empty( $b['image'] ) ) : ?>
            <div class="cta-banner__content"
                 style="background-image: url(<?php echo esc_url( $b['image'] ); ?>);">
                <?php if ( ! empty( $b['title'] ) ) : ?>
                    <h2 class="has-xx-large-font-size"><?php echo esc_html( $b['title'] ); ?></h2>
                <?php endif; ?>
                <?php if ( ! empty( $b['desc'] ) ) : ?>
                    <p><?php echo esc_html( $b['desc'] ); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ( ! empty( $b['link'] ) ) : ?>
            <div class="cta-banner__bottom">
                <a href="<?php echo esc_url( $b['link'] ); ?>" class="wp-block-button__link">
                    <?php echo esc_html( $b['btn'] ?: 'Get bonuses' ); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
} );
