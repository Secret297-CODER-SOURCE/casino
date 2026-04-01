<?php
/**
 * FAQ Custom Fields — per-page post meta
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once __DIR__ . '/frontend/faq-block-render.php';

// ─────────────────────────────────────────────
// 1. REGISTER META KEY
// ─────────────────────────────────────────────
add_action( 'init', 't1_register_faq_meta' );
function t1_register_faq_meta(): void {
    register_post_meta( '', 't1_faq_items', [
        'type'              => 'string',
        'description'       => 'FAQ items JSON array',
        'single'            => true,
        'show_in_rest'      => false,
        'sanitize_callback' => 't1_sanitize_faq_meta',
        'auth_callback'     => fn() => current_user_can( 'edit_posts' ),
    ] );
}

function t1_sanitize_faq_meta( string $value ): string {
    $items = json_decode( wp_unslash( $value ), true );

    if ( ! is_array( $items ) ) {
        return '';
    }

    $clean = [];
    foreach ( $items as $item ) {
        $q = isset( $item['q'] ) ? sanitize_text_field( $item['q'] ) : '';
        $a = isset( $item['a'] ) ? wp_kses_post( $item['a'] ) : '';
        if ( $q !== '' || $a !== '' ) {
            $clean[] = [ 'q' => $q, 'a' => $a ];
        }
    }

    return wp_json_encode( $clean );
}

// ─────────────────────────────────────────────
// 2. META BOX
// ─────────────────────────────────────────────
add_action( 'add_meta_boxes', 't1_add_faq_meta_box' );
function t1_add_faq_meta_box(): void {
    $screens = apply_filters( 't1_faq_meta_box_screens', [ 'page', 'post' ] );
    add_meta_box(
        't1_faq_meta_box',
        __( 'FAQ Items', 'like' ),
        't1_render_faq_meta_box',
        $screens,
        'normal',
        'default'
    );
}

function t1_render_faq_meta_box( WP_Post $post ): void {
    wp_nonce_field( 't1_faq_save', 't1_faq_nonce' );

    $raw   = get_post_meta( $post->ID, 't1_faq_items', true );
    $items = $raw ? json_decode( $raw, true ) : [];
    if ( ! is_array( $items ) ) {
        $items = [];
    }

    // Enqueue admin assets
    wp_enqueue_script(
        't1-faq-meta',
        get_template_directory_uri() . '/assets/js/admin/faq-meta.js',
        [],
        filemtime( get_template_directory() . '/assets/js/admin/faq-meta.js' ),
        true
    );
    wp_enqueue_style(
        't1-faq-meta',
        get_template_directory_uri() . '/assets/css/faq-meta.css',
        [],
        filemtime( get_template_directory() . '/assets/css/faq-meta.css' )
    );
    ?>
    <div id="t1-faq-wrap" data-items="<?php echo esc_attr( wp_json_encode( $items ) ); ?>">

        <div id="t1-faq-rows">
            <?php foreach ( $items as $index => $item ) : ?>
                <?php t1_faq_row_html( $index, $item['q'] ?? '', $item['a'] ?? '' ); ?>
            <?php endforeach; ?>
        </div>

        <button type="button" id="t1-faq-add" class="button button-secondary">
            + <?php esc_html_e( 'Add FAQ Item', 'like' ); ?>
        </button>

        <?php
        // Hidden template row (index __INDEX__ replaced by JS)
        echo '<template id="t1-faq-template">';
        t1_faq_row_html( '__INDEX__', '', '' );
        echo '</template>';
        ?>

    </div>
    <?php
}

/**
 * Outputs a single FAQ row.
 * Extracted to avoid duplication between PHP loop and JS template.
 */
function t1_faq_row_html( int|string $index, string $q, string $a ): void {
    ?>
    <div class="t1-faq-row" data-index="<?php echo esc_attr( $index ); ?>">
        <span class="t1-faq-row__handle dashicons dashicons-menu"></span>

        <div class="t1-faq-row__fields">
            <label>
                <span><?php esc_html_e( 'Question', 'like' ); ?></span>
                <input
                    type="text"
                    name="t1_faq[<?php echo esc_attr( $index ); ?>][q]"
                    value="<?php echo esc_attr( $q ); ?>"
                    placeholder="<?php esc_attr_e( 'Enter question…', 'like' ); ?>"
                />
            </label>
            <label>
                <span><?php esc_html_e( 'Answer', 'like' ); ?></span>
                <textarea
                    name="t1_faq[<?php echo esc_attr( $index ); ?>][a]"
                    rows="3"
                    placeholder="<?php esc_attr_e( 'Enter answer…', 'like' ); ?>"
                ><?php echo esc_textarea( $a ); ?></textarea>
            </label>
        </div>

        <button type="button" class="t1-faq-row__remove button-link-delete" aria-label="<?php esc_attr_e( 'Remove', 'like' ); ?>">
            <span class="dashicons dashicons-trash"></span>
        </button>
    </div>
    <?php
}

// ─────────────────────────────────────────────
// 3. SAVE
// ─────────────────────────────────────────────
add_action( 'save_post', 't1_save_faq_meta', 10, 2 );
function t1_save_faq_meta( int $post_id, WP_Post $post ): void {
    if (
        ! isset( $_POST['t1_faq_nonce'] ) ||
        ! wp_verify_nonce( sanitize_key( $_POST['t1_faq_nonce'] ), 't1_faq_save' )
    ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( ! isset( $_POST['t1_faq'] ) || ! is_array( $_POST['t1_faq'] ) ) {
        delete_post_meta( $post_id, 't1_faq_items' );
        return;
    }

    // wp_unslash before any processing — critical for multibyte (Cyrillic, Kazakh, etc.)
    $raw_items = wp_unslash( $_POST['t1_faq'] );
    $raw_items = array_values( $raw_items );

    $clean = [];
    foreach ( $raw_items as $item ) {
        $q = isset( $item['q'] ) ? sanitize_text_field( $item['q'] ) : '';
        $a = isset( $item['a'] ) ? wp_kses_post( $item['a'] ) : '';
        if ( $q !== '' || $a !== '' ) {
            $clean[] = [ 'q' => $q, 'a' => $a ];
        }
    }

    if ( empty( $clean ) ) {
        delete_post_meta( $post_id, 't1_faq_items' );
        return;
    }

    update_post_meta( $post_id, 't1_faq_items', wp_json_encode( $clean, JSON_UNESCAPED_UNICODE ) );
}
