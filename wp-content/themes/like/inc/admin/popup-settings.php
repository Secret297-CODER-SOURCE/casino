<?php
/*
 * Popup management — settings + frontend output
 */

add_action( 'admin_init', function () {
    register_setting( 'like_settings_popup', 'like_popup', [
        'sanitize_callback' => 'like_popup_sanitize',
        'default'           => [],
    ] );

    add_settings_section(
        'like_popup_section',
        'Popup',
        '__return_false',
        'like-theme-settings-popup'
    );

    $fields = [
        'enabled'        => [ __( 'Enable popup', 'like-theme' ),           'like_popup_field_enabled' ],
        'heading'        => [ __( 'Popup heading', 'like-theme' ),          'like_popup_field_heading' ],
        'title'          => [ __( 'Title', 'like-theme' ),                  'like_popup_field_title' ],
        'desc'           => [ __( 'Description', 'like-theme' ),            'like_popup_field_desc' ],
        'btn_text'       => [ __( 'Button text', 'like-theme' ),            'like_popup_field_btn_text' ],
        'btn_href'       => [ __( 'Button URL', 'like-theme' ),             'like_popup_field_btn_href' ],
        'cancel_text'    => [ __( 'Cancel button text', 'like-theme' ),     'like_popup_field_cancel_text' ],
        'bg_image'       => [ __( 'Background image', 'like-theme' ),       'like_popup_field_bg_image' ],
        'bg_image_mobile' => [ __( 'Background image (mobile)', 'like-theme' ), 'like_popup_field_bg_image_mobile' ],
        'trigger'        => [ __( 'Trigger', 'like-theme' ),                'like_popup_field_trigger' ],
        'delay_seconds'  => [ __( 'Delay (seconds)', 'like-theme' ),        'like_popup_field_delay' ],
    ];

    foreach ( $fields as $id => [ $label, $cb ] ) {
        add_settings_field(
            'like_popup_' . $id,
            $label,
            $cb,
            'like-theme-settings-popup',
            'like_popup_section'
        );
    }
} );

function like_popup_get( string $key, mixed $default = '' ): mixed {
    static $opts = null;
    if ( $opts === null ) {
        $opts = (array) get_option( 'like_popup', [] );
    }
    return $opts[ $key ] ?? $default;
}

function like_popup_sanitize( mixed $input ): array {
    if ( ! is_array( $input ) ) {
        return [];
    }

    return [
        'enabled'       => ! empty( $input['enabled'] ) ? 1 : 0,
        'heading'         => sanitize_text_field( $input['heading'] ?? '' ),
        'title'         => sanitize_text_field( $input['title'] ?? '' ),
        'desc'          => wp_kses_post( $input['desc'] ?? '' ),
        'btn_text'      => sanitize_text_field( $input['btn_text'] ?? '' ),
        'cancel_text'      => sanitize_text_field( $input['cancel_text'] ?? '' ),
        'btn_href'      => esc_url_raw( $input['btn_href'] ?? '' ),
        'bg_image'      => absint( $input['bg_image'] ?? 0 ),
        'bg_image_mobile' => absint( $input['bg_image_mobile'] ?? 0 ),
        'trigger'       => in_array( $input['trigger'] ?? '', [ 'delay', 'scroll' ], true )
                            ? $input['trigger']
                            : 'delay',
        'delay_seconds' => absint( $input['delay_seconds'] ?? 5 ),
    ];
}

function like_popup_field_enabled(): void {
    $val = like_popup_get( 'enabled', 0 );
    echo '<input type="checkbox" name="like_popup[enabled]" value="1"' . checked( 1, $val, false ) . '>';
}

function like_popup_field_heading(): void {
    $val = esc_attr( like_popup_get( 'heading' ) );
    echo '<input type="text" name="like_popup[heading]" value="' . $val . '" class="regular-text">';
}

function like_popup_field_title(): void {
    $val = esc_attr( like_popup_get( 'title' ) );
    echo '<input type="text" name="like_popup[title]" value="' . $val . '" class="regular-text">';
}

function like_popup_field_desc(): void {
    $val = like_popup_get( 'desc' );
    echo '<textarea name="like_popup[desc]" rows="4" class="large-text">' . esc_textarea( $val ) . '</textarea>';
}

function like_popup_field_btn_text(): void {
    $val = esc_attr( like_popup_get( 'btn_text' ) );
    echo '<input type="text" name="like_popup[btn_text]" value="' . $val . '" class="regular-text">';
}

function like_popup_field_btn_href(): void {
    $val = esc_attr( like_popup_get( 'btn_href' ) );
    echo '<input type="url" name="like_popup[btn_href]" value="' . $val . '" class="regular-text">';
}

function like_popup_field_cancel_text(): void {
    $val = esc_attr( like_popup_get( 'cancel_text' ) );
    echo '<input type="text" name="like_popup[cancel_text]" value="' . $val . '" class="regular-text">';
    echo '<p class="description">Leave empty to hide the cancel button.</p>';
}

function like_popup_field_bg_image(): void {
    $attachment_id = (int) like_popup_get( 'bg_image', 0 );
    $preview_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'large' ) : '';
    ?>
    <div class="like-popup-media-field">
        <input type="hidden"
               name="like_popup[bg_image]"
               id="like_popup_bg_image"
               value="<?php echo esc_attr( $attachment_id ); ?>">
        <button type="button" class="button" id="like_popup_bg_image_btn">
            <?php _e( 'Select image', 'like-theme' ); ?>
        </button>
        <?php if ( $preview_url ) : ?>
            <img id="like_popup_bg_preview"
                 src="<?php echo esc_url( $preview_url ); ?>"
                 style="display:block;margin-top:8px;max-height:80px;">
        <?php else : ?>
            <img id="like_popup_bg_preview" src="" style="display:none;margin-top:8px;max-height:80px;">
        <?php endif; ?>
        <?php if ( $attachment_id ) : ?>
            <button type="button" class="button" id="like_popup_bg_image_clear" style="margin-top:6px;display:block;">
                <?php _e( 'Remove image', 'like-theme' ); ?>
            </button>
        <?php else : ?>
            <button type="button" class="button" id="like_popup_bg_image_clear" style="display:none;margin-top:6px;">
                <?php _e( 'Remove image', 'like-theme' ); ?>
            </button>
        <?php endif; ?>
    </div>
    <?php
}

function like_popup_field_bg_image_mobile(): void {
    $attachment_id = (int) like_popup_get( 'bg_image_mobile', 0 );
    $preview_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'thumbnail' ) : '';
    ?>
    <div class="like-popup-media-field">
        <input type="hidden"
               name="like_popup[bg_image_mobile]"
               id="like_popup_bg_image_mobile"
               value="<?php echo esc_attr( $attachment_id ); ?>">
        <button type="button" class="button" id="like_popup_bg_image_mobile_btn">
            <?php _e( 'Select image', 'like-theme' ); ?>
        </button>
        <img id="like_popup_bg_image_mobile_preview"
             src="<?php echo $preview_url ? esc_url( $preview_url ) : ''; ?>"
             style="<?php echo $preview_url ? 'display:block;' : 'display:none;'; ?>margin-top:8px;max-height:80px;">
        <button type="button" class="button" id="like_popup_bg_image_mobile_clear"
                style="<?php echo $attachment_id ? 'display:block;' : 'display:none;'; ?>margin-top:6px;">
            <?php _e( 'Remove image', 'like-theme' ); ?>
        </button>
    </div>
    <?php
}

function like_popup_field_trigger(): void {
    $val = like_popup_get( 'trigger', 'delay' );
    ?>
    <label style="margin-right:16px">
        <input type="radio" name="like_popup[trigger]" value="delay" <?php checked( 'delay', $val ); ?>>
        <?php _e( 'After delay', 'like-theme' ); ?>
    </label>
    <label>
        <input type="radio" name="like_popup[trigger]" value="scroll" <?php checked( 'scroll', $val ); ?>>
        <?php _e( 'On scroll', 'like-theme' ); ?>
    </label>
    <?php
}

function like_popup_field_delay(): void {
    $val = absint( like_popup_get( 'delay_seconds', 5 ) );
    echo '<input type="number" name="like_popup[delay_seconds]" value="' . $val . '" min="0" max="600" style="width:80px"> '
       . '<span class="description">' . __( 'Used when trigger is "After delay"', 'like-theme' ) . '</span>';
}

add_action( 'admin_enqueue_scripts', function ( string $hook ): void {
    if ( $hook !== 'toplevel_page_like-theme-settings' ) return;

    wp_enqueue_media();

    wp_add_inline_script( 'jquery-core', "
        jQuery(document).ready(function($){
            let frame;
            let frameMobile;

            $('#like_popup_bg_image_btn').on('click', function(e){
                e.preventDefault();
                if (frame) { frame.open(); return; }
                frame = wp.media({
                    title: 'Select background image',
                    button: { text: 'Use this image' },
                    multiple: false,
                    library: { type: 'image' }
                });
                frame.on('select', function(){
                    let attachment = frame.state().get('selection').first().toJSON();
                    let url = attachment.sizes && attachment.sizes.thumbnail
                        ? attachment.sizes.thumbnail.url
                        : attachment.url;
                    $('#like_popup_bg_image').val(attachment.id);
                    $('#like_popup_bg_preview').attr('src', url).show();
                    $('#like_popup_bg_image_clear').show();
                });
                frame.open();
            });

            $('#like_popup_bg_image_clear').on('click', function(e){
                e.preventDefault();
                $('#like_popup_bg_image').val('');
                $('#like_popup_bg_preview').attr('src', '').hide();
                $(this).hide();
            });

            $('#like_popup_bg_image_mobile_btn').on('click', function(e){
                e.preventDefault();
                if (frameMobile) { frameMobile.open(); return; }
                frameMobile = wp.media({
                    title: 'Select mobile background image',
                    button: { text: 'Use this image' },
                    multiple: false,
                    library: { type: 'image' }
                });
                frameMobile.on('select', function(){
                    let attachment = frameMobile.state().get('selection').first().toJSON();
                    let url = attachment.sizes && attachment.sizes.thumbnail
                        ? attachment.sizes.thumbnail.url
                        : attachment.url;
                    $('#like_popup_bg_image_mobile').val(attachment.id);
                    $('#like_popup_bg_image_mobile_preview').attr('src', url).show();
                    $('#like_popup_bg_image_mobile_clear').show();
                });
                frameMobile.open();
            });

            $('#like_popup_bg_image_mobile_clear').on('click', function(e){
                e.preventDefault();
                $('#like_popup_bg_image_mobile').val('');
                $('#like_popup_bg_image_mobile_preview').attr('src', '').hide();
                $(this).hide();
            });
        });
    " );
} );