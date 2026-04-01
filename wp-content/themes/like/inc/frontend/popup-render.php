<?php
/*
 * Popup — frontend render + script enqueue
 */

add_action( 'wp_footer', 'like_popup_render' );

function like_popup_render(): void {
    if ( ! like_popup_get( 'enabled', 0 ) ) return;

    $heading  = like_popup_get( 'heading' );
    $title    = like_popup_get( 'title' );
    $desc     = like_popup_get( 'desc' );
    $btn_text = like_popup_get( 'btn_text' );
    $btn_href = like_popup_get( 'btn_href' );
    $btn_text_cancel = like_popup_get( 'cancel_text' );
    $bg_id    = (int) like_popup_get( 'bg_image', 0 );
    $trigger  = like_popup_get( 'trigger', 'delay' );
    $delay    = absint( like_popup_get( 'delay_seconds', 5 ) );
    $bg_url   = $bg_id ? wp_get_attachment_image_url( $bg_id, 'full' ) : '';

    // $style = $bg_url ? ' style="background-image:url(' . esc_url( $bg_url ) . ')"' : '';

    $bg_id_mobile = (int) like_popup_get( 'bg_image_mobile', 0 );
    $bg_url_mobile = $bg_id_mobile ? wp_get_attachment_image_url( $bg_id_mobile, 'full' ) : '';

    // Build style — desktop default, mobile via CSS custom property
    $style = '';
    if ( $bg_url || $bg_url_mobile ) {
        $style = ' style="'
            . ( $bg_url        ? '--like-popup-bg:url(' . esc_url( $bg_url ) . ');'        : '' )
            . ( $bg_url_mobile ? '--like-popup-bg-mobile:url(' . esc_url( $bg_url_mobile ) . ');' : '' )
            . '"';
    }
    ?>
    <div class="like-popup"
         id="like-popup"
         data-trigger="<?php echo esc_attr( $trigger ); ?>"
         data-delay="<?php echo esc_attr( $delay ); ?>"
         aria-modal="true"
         role="dialog"
         aria-hidden="true">

        <div class="like-popup__backdrop" id="like-popup-backdrop"></div>

        <div class="like-popup__box">
            <button class="like-popup__close"
                    id="like-popup-close"
                    aria-label="<?php esc_attr_e( 'Close', 'like-theme' ); ?>">&#x2715;</button>
            <?php if ( $heading ) : ?>
                <p class="like-popup__heading"><?php echo esc_html( $heading ); ?></p>
            <?php endif; ?>
            <div class="like-popup__inner"<?php echo $style; ?>>
                <?php if ( $title ) : ?>
                    <p class="like-popup__title"><?php echo esc_html( $title ); ?></p>
                <?php endif; ?>

                <?php if ( $desc ) : ?>
                    <div class="like-popup__desc"><?php echo wp_kses_post( $desc ); ?></div>
                <?php endif; ?>
            </div>
            <?php if ( $btn_text && $btn_href || $btn_text_cancel ) : ?>
            <div class="like-popup__bottom">
                <?php if ( $btn_text_cancel ) : ?>
                    <button type="button" class="wp-block-button__link wp-block-button__link--close" id="like-popup-cancel">
                        <?php echo esc_html( $btn_text_cancel ); ?>
                    </button>
                <?php endif; ?>
                <?php if ( $btn_text && $btn_href ) : ?>
                    <a class="wp-block-button__link"
                        href="<?php echo esc_url( $btn_href ); ?>">
                        <?php echo esc_html( $btn_text ); ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}