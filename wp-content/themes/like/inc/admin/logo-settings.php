<?php
/*
 * Logo + Language + Footer Copyright — General tab
 */

add_action( 'admin_init', function () {
    register_setting( 'like_settings_general', 'like_logo' );

    add_settings_section(
        'like_main_section',
        'General Settings',
        '__return_false',
        'like-theme-settings-general'
    );

    add_settings_field(
        'like_logo',
        'Site Logo',
        'like_logo_field_cb',
        'like-theme-settings-general',
        'like_main_section'
    );
} );

function like_logo_field_cb() {
    $logo = get_option( 'like_logo' );
    ?>
    <div>
        <input type="hidden" id="like_logo" name="like_logo" value="<?php echo esc_attr( $logo ); ?>"/>

        <img id="like_logo_preview" src="<?php echo esc_url( $logo ); ?>"
             style="max-width:150px; display:block; margin-bottom:10px;"/>

        <button type="button" class="button" id="like_logo_upload">Select Logo</button>
        <button type="button" class="button" id="like_logo_remove">Remove</button>
    </div>
    <?php
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( $hook !== 'toplevel_page_like-theme-settings' ) return;

    wp_enqueue_media();

    wp_add_inline_script( 'jquery-core', "
        jQuery(document).ready(function($){
            let frame;

            $('#like_logo_upload').on('click', function(e){
                e.preventDefault();
                if (frame) { frame.open(); return; }
                frame = wp.media({
                    title: 'Select or Upload Logo',
                    button: { text: 'Use this logo' },
                    multiple: false
                });
                frame.on('select', function(){
                    let attachment = frame.state().get('selection').first().toJSON();
                    $('#like_logo').val(attachment.url);
                    $('#like_logo_preview').attr('src', attachment.url);
                });
                frame.open();
            });

            $('#like_logo_remove').on('click', function(){
                $('#like_logo').val('');
                $('#like_logo_preview').attr('src', '');
            });
        });
    " );
} );
