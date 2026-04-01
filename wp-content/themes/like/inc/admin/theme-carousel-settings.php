<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Carousel — Carousel tab
 * Migrated from standalone Appearance > Carousel page.
 * Option key preserved: like_carousel_settings (was t1_carousel_settings).
 */

add_action( 'admin_init', 'like_register_carousel_settings' );

function like_register_carousel_settings(): void {
    register_setting(
        'like_settings_carousel',
        'like_carousel_settings',
        [
            'type'              => 'array',
            'sanitize_callback' => 'like_sanitize_carousel_settings',
            'default'           => [ 'slides' => [] ],
        ]
    );

    add_settings_section(
        'like_carousel_main_section',
        __( 'Carousel Slides', 'like-theme' ),
        '__return_false',
        'like-theme-settings-carousel'
    );

    add_settings_field(
        'like_carousel_slides',
        __( 'Slides', 'like-theme' ),
        'like_render_carousel_slides_field',
        'like-theme-settings-carousel',
        'like_carousel_main_section'
    );
}

function like_sanitize_carousel_settings( $input ): array {
    $output = [ 'slides' => [] ];

    if ( empty( $input['slides'] ) || ! is_array( $input['slides'] ) ) {
        return $output;
    }

    foreach ( $input['slides'] as $slide ) {
        $desktop_id = isset( $slide['image_desktop'] ) ? absint( $slide['image_desktop'] ) : 0;
        $mobile_id  = isset( $slide['image_mobile'] )  ? absint( $slide['image_mobile'] )  : 0;
        $text       = isset( $slide['text'] )           ? sanitize_textarea_field( $slide['text'] ) : '';
        $link       = isset( $slide['link'] )           ? esc_url_raw( $slide['link'] )             : '';
        $link_text  = isset( $slide['link_text'] )      ? sanitize_text_field( $slide['link_text'] ) : '';

        if ( ! $desktop_id && ! $mobile_id && '' === $text && '' === $link && '' === $link_text ) {
            continue;
        }

        $output['slides'][] = [
            'image_desktop' => $desktop_id,
            'image_mobile'  => $mobile_id,
            'text'          => $text,
            'link'          => $link,
            'link_text'     => $link_text,
        ];
    }

    return $output;
}

function like_render_carousel_slides_field(): void {
    $options = get_option( 'like_carousel_settings', [ 'slides' => [] ] );
    $slides  = ! empty( $options['slides'] ) && is_array( $options['slides'] )
        ? $options['slides']
        : [];

    if ( empty( $slides ) ) {
        $slides[] = [
            'image_desktop' => 0,
            'image_mobile'  => 0,
            'text'          => '',
            'link'          => '',
            'link_text'     => '',
        ];
    }
    ?>
    <div id="like-carousel-repeater">
        <?php foreach ( $slides as $index => $slide ) : ?>
            <?php like_render_carousel_slide_row( $index, $slide ); ?>
        <?php endforeach; ?>
    </div>

    <p>
        <button type="button" class="button button-secondary" id="like-add-carousel-slide">
            <?php esc_html_e( 'Add Slide', 'like-theme' ); ?>
        </button>
    </p>

    <script type="text/html" id="tmpl-like-carousel-slide-row">
        <?php
        like_render_carousel_slide_row(
            '{{{data.index}}}',
            [ 'image_desktop' => 0, 'image_mobile' => 0, 'text' => '', 'link' => '', 'link_text' => '' ]
        );
        ?>
    </script>
    <?php
}

function like_render_carousel_slide_row( $index, array $slide ): void {
    $desktop_id      = isset( $slide['image_desktop'] ) ? absint( $slide['image_desktop'] ) : 0;
    $mobile_id       = isset( $slide['image_mobile'] )  ? absint( $slide['image_mobile'] )  : 0;
    $text            = $slide['text']      ?? '';
    $link            = $slide['link']      ?? '';
    $link_text       = $slide['link_text'] ?? '';
    $desktop_preview = $desktop_id ? wp_get_attachment_image_url( $desktop_id, 'thumbnail' ) : '';
    $mobile_preview  = $mobile_id  ? wp_get_attachment_image_url( $mobile_id,  'thumbnail' ) : '';
    ?>
    <div class="like-carousel-slide-row" style="border:1px solid #dcdcde; padding:16px; margin-bottom:16px; background:#fff;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <strong><?php esc_html_e( 'Slide', 'like-theme' ); ?></strong>
            <button type="button" class="button-link-delete like-remove-carousel-slide">
                <?php esc_html_e( 'Remove', 'like-theme' ); ?>
            </button>
        </div>

        <div style="display:grid; grid-template-columns:repeat(2, minmax(240px, 1fr)); gap:20px;">
            <!-- Desktop image -->
            <div>
                <label style="display:block; margin-bottom:8px;">
                    <strong><?php esc_html_e( 'Desktop Image', 'like-theme' ); ?></strong>
                </label>
                <input type="hidden"
                       class="like-image-id-field"
                       name="like_carousel_settings[slides][<?php echo esc_attr( $index ); ?>][image_desktop]"
                       value="<?php echo esc_attr( $desktop_id ); ?>">
                <div class="like-image-preview" style="margin-bottom:10px;">
                    <?php if ( $desktop_preview ) : ?>
                        <img src="<?php echo esc_url( $desktop_preview ); ?>" alt=""
                             style="max-width:120px; height:auto; display:block;">
                    <?php endif; ?>
                </div>
                <button type="button" class="button like-upload-image-button">
                    <?php esc_html_e( 'Select Image', 'like-theme' ); ?>
                </button>
                <button type="button" class="button like-remove-image-button"
                    <?php echo $desktop_id ? '' : 'style="display:none;"'; ?>>
                    <?php esc_html_e( 'Remove Image', 'like-theme' ); ?>
                </button>
            </div>

            <!-- Mobile image -->
            <div>
                <label style="display:block; margin-bottom:8px;">
                    <strong><?php esc_html_e( 'Mobile Image', 'like-theme' ); ?></strong>
                </label>
                <input type="hidden"
                       class="like-image-id-field"
                       name="like_carousel_settings[slides][<?php echo esc_attr( $index ); ?>][image_mobile]"
                       value="<?php echo esc_attr( $mobile_id ); ?>">
                <div class="like-image-preview" style="margin-bottom:10px;">
                    <?php if ( $mobile_preview ) : ?>
                        <img src="<?php echo esc_url( $mobile_preview ); ?>" alt=""
                             style="max-width:120px; height:auto; display:block;">
                    <?php endif; ?>
                </div>
                <button type="button" class="button like-upload-image-button">
                    <?php esc_html_e( 'Select Image', 'like-theme' ); ?>
                </button>
                <button type="button" class="button like-remove-image-button"
                    <?php echo $mobile_id ? '' : 'style="display:none;"'; ?>>
                    <?php esc_html_e( 'Remove Image', 'like-theme' ); ?>
                </button>
            </div>
        </div>

        <!-- Text -->
        <div style="margin-top:16px;">
            <label style="display:block; margin-bottom:6px;">
                <strong><?php esc_html_e( 'Text', 'like-theme' ); ?></strong>
            </label>
            <textarea name="like_carousel_settings[slides][<?php echo esc_attr( $index ); ?>][text]"
                      rows="3" class="large-text"><?php echo esc_textarea( $text ); ?></textarea>
        </div>

        <!-- Link + Link Text -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:16px;">
            <div>
                <label style="display:block; margin-bottom:6px;">
                    <strong><?php esc_html_e( 'Link', 'like-theme' ); ?></strong>
                </label>
                <input type="url"
                       name="like_carousel_settings[slides][<?php echo esc_attr( $index ); ?>][link]"
                       value="<?php echo esc_attr( $link ); ?>"
                       class="regular-text" style="width:100%;">
            </div>
            <div>
                <label style="display:block; margin-bottom:6px;">
                    <strong><?php esc_html_e( 'Link Text', 'like-theme' ); ?></strong>
                </label>
                <input type="text"
                       name="like_carousel_settings[slides][<?php echo esc_attr( $index ); ?>][link_text]"
                       value="<?php echo esc_attr( $link_text ); ?>"
                       class="regular-text" style="width:100%;">
            </div>
        </div>
    </div>
    <?php
}

// ── Admin assets ──────────────────────────────────────────────────────────────

add_action( 'admin_enqueue_scripts', 'like_enqueue_carousel_settings_assets' );

function like_enqueue_carousel_settings_assets( string $hook ): void {
    if ( 'toplevel_page_like-theme-settings' !== $hook ) return;

    wp_enqueue_media();

    wp_add_inline_script( 'jquery-core', "
        (function($){
            function bindRowActions(scope){
                scope.find('.like-upload-image-button').off('click').on('click', function(e){
                    e.preventDefault();
                    var button    = $(this);
                    var wrap      = button.closest('div');
                    var field     = wrap.find('.like-image-id-field');
                    var preview   = wrap.find('.like-image-preview');
                    var removeBtn = wrap.find('.like-remove-image-button');

                    var frame = wp.media({
                        title:    'Select Image',
                        button:   { text: 'Use this image' },
                        multiple: false
                    });
                    frame.on('select', function(){
                        var attachment = frame.state().get('selection').first().toJSON();
                        field.val(attachment.id);
                        preview.html('<img src=\"' + (attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url) + '\" alt=\"\" style=\"max-width:120px;height:auto;display:block;\">');
                        removeBtn.show();
                    });
                    frame.open();
                });

                scope.find('.like-remove-image-button').off('click').on('click', function(e){
                    e.preventDefault();
                    var wrap = $(this).closest('div');
                    wrap.find('.like-image-id-field').val('');
                    wrap.find('.like-image-preview').html('');
                    $(this).hide();
                });

                scope.find('.like-remove-carousel-slide').off('click').on('click', function(e){
                    e.preventDefault();
                    var rows = $('#like-carousel-repeater .like-carousel-slide-row');
                    if (rows.length <= 1) {
                        var row = $(this).closest('.like-carousel-slide-row');
                        row.find('input, textarea').val('');
                        row.find('.like-image-preview').html('');
                        row.find('.like-remove-image-button').hide();
                        return;
                    }
                    $(this).closest('.like-carousel-slide-row').remove();
                });
            }

            $(document).ready(function(){
                var repeater = $('#like-carousel-repeater');
                var addBtn   = $('#like-add-carousel-slide');

                bindRowActions($(document));

                addBtn.on('click', function(e){
                    e.preventDefault();
                    var index    = repeater.find('.like-carousel-slide-row').length;
                    var template = wp.template('like-carousel-slide-row');
                    repeater.append(template({ index: index }));
                    bindRowActions(repeater);
                });
            });
        })(jQuery);
    " );
}
