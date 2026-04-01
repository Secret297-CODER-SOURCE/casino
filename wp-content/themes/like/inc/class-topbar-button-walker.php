<?php
/**
 * Walker: Topbar_Button_Walker
 *
 * Renders each nav menu item as a <div class="wp-block-button"> element,
 * matching the block markup the theme already uses.
 *
 * HOW STYLES WORK
 * ───────────────
 * In Appearance → Menus, expand a menu item and add a CSS class:
 *   • (leave empty)       → filled button  (default)
 *   • is-style-outline    → outline button
 *
 * The class is forwarded to the wp-block-button wrapper, which is exactly
 * what the block editor does, so your existing stylesheet handles the rest.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class Topbar_Button_Walker extends Walker_Nav_Menu {

    /**
     * Outer wrapper: the wp-block-buttons div.
     * We only want ONE wrapper for the whole list, so we suppress
     * the per-item <li> and manage it in start_el / end_el.
     */
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        // No sub-menus rendered – topbar buttons are flat.
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {}

    /**
     * Render one menu item as:
     *
     * <div class="wp-block-button [is-style-outline]">
     *   <a class="wp-block-button__link wp-element-button [has-white-color]" href="…">Label</a>
     * </div>
     */
    public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {

        $item = $data_object; // WP_Post with nav-menu properties

        // ── Collect editor-assigned CSS classes ───────────────────────────
        $item_classes = is_array( $item->classes ) ? array_filter( $item->classes ) : [];

        // Remove WP's own state classes — keep only what the editor added.
        $wp_state_classes = [
            'menu-item', 'menu-item-type-post_type', 'menu-item-type-custom',
            'menu-item-object-page', 'menu-item-object-custom',
            'current-menu-item', 'page_item', 'current_page_item',
        ];
        $custom_classes = array_diff( $item_classes, $wp_state_classes );
        $custom_classes = array_values( $custom_classes );

        // ── Decide wrapper classes ────────────────────────────────────────
        // Any custom class (e.g. "is-style-outline") goes on the wrapper div.
        $wrapper_classes = array_merge( [ 'wp-block-button' ], $custom_classes );
        $wrapper_class   = implode( ' ', array_map( 'esc_attr', $wrapper_classes ) );

        // ── Decide link classes ───────────────────────────────────────────
        $link_classes = [ 'wp-block-button__link', 'wp-element-button' ];

        // Match the original: outline buttons carry has-white-color on the <a>
        if ( in_array( 'is-style-outline', $custom_classes, true ) ) {
            $link_classes[] = 'has-white-color';
        }
        $link_class = implode( ' ', array_map( 'esc_attr', $link_classes ) );

        // ── Build attributes ──────────────────────────────────────────────
        $url    = esc_url( $item->url );
        $title  = apply_filters( 'the_title', $item->title, $item->ID );
        $title  = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

        $target = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
        $rel    = ! empty( $item->xfn )    ? ' rel="'    . esc_attr( $item->xfn )    . '"' : '';
        $attr_title = ! empty( $item->attr_title )
            ? ' title="' . esc_attr( $item->attr_title ) . '"'
            : '';

        // ── Output ────────────────────────────────────────────────────────
        $output .= "\n<div class=\"{$wrapper_class}\">";
        $output .= "\n  <a class=\"{$link_class}\" href=\"{$url}\"{$target}{$rel}{$attr_title}>";
        $output .= $title;
        $output .= '</a>';
    }

    public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
        $output .= "\n</div><!-- /wp-block-button -->\n";
    }
}