<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Carousel frontend render.
 * Option key: like_carousel_settings (migrated from t1_carousel_settings).
 */

function like_get_carousel_settings(): array {
    $settings = get_option( 'like_carousel_settings', [ 'slides' => [] ] );

    if ( empty( $settings['slides'] ) || ! is_array( $settings['slides'] ) ) {
        return [];
    }

    return $settings['slides'];
}

function like_render_carousel(): string {
    $slides = like_get_carousel_settings();

    if ( empty( $slides ) ) return '';

    ob_start();
    ?>
    <div class="like-carousel">
        <div class="like-carousel__track">
            <?php $i = 1; foreach ( $slides as $slide ) :
                $desktop_id    = ! empty( $slide['image_desktop'] ) ? absint( $slide['image_desktop'] ) : 0;
                $mobile_id     = ! empty( $slide['image_mobile'] )  ? absint( $slide['image_mobile'] )  : 0;
                $desktop_image = $desktop_id ? wp_get_attachment_image_url( $desktop_id, 'full' ) : '';
                $mobile_image  = $mobile_id  ? wp_get_attachment_image_url( $mobile_id,  'full' ) : '';
                $text          = ! empty( $slide['text'] )      ? $slide['text']      : '';
                $link          = ! empty( $slide['link'] )      ? $slide['link']      : '';
                $link_text     = ! empty( $slide['link_text'] ) ? $slide['link_text'] : '';
                ?>
                <div class="like-carousel__slide">
                    <picture class="like-carousel__image">
                        <?php if ( $desktop_image ) : ?>
                            <source media="(min-width: 768px)" srcset="<?php echo esc_url( $desktop_image ); ?>">
                        <?php endif; ?>
                        <?php if ( $mobile_image ) : ?>
                            <img width="382" height="431"
                                 src="<?php echo esc_url( $mobile_image ); ?>"
                                 alt=""
                                 <?php if ( $i === 1 ) echo 'fetchpriority="high"'; ?>>
                        <?php endif; ?>
                    </picture>

                    <?php if ( $text || ( $link && $link_text ) ) : ?>
                        <div class="like-carousel__overlay">
                            <?php if ( $text ) : ?>
                                <h2 class="like-carousel__title"><?php echo esc_html( $text ); ?></h2>
                            <?php endif; ?>
                            <?php if ( $link && $link_text ) : ?>
                                <div class="like-carousel__cta wp-block-buttons">
                                    <div class="wp-block-button">
                                        <a class="wp-block-button__link wp-element-button"
                                           href="<?php echo esc_url( $link ); ?>">
                                            <?php echo esc_html( $link_text ); ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php $i++; endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
