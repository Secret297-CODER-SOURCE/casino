<?php

require_once get_template_directory() . '/inc/class-topbar-button-walker.php';

// Register classic menu locations
add_action('after_setup_theme', function () {
    register_nav_menus([
        'header_menu' => 'Header Menu',
        'sidebar_menu' => 'Sidebar Menu',
        'footer_menu' => 'Footer Menu',
    ]);
});

register_block_type('t1/classic-header-menu', [
    'render_callback' => function () {

        if ( ! has_nav_menu( 'header_menu' ) ) {
            return '';
        }

        $items = wp_nav_menu( [
            'theme_location' => 'header_menu',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new Topbar_Button_Walker(),
            'depth'          => 1,
            'fallback_cb'    => false,
            'echo'           => false,
        ] );

        return '<div class="wp-block-buttons">' . $items . '</div>';
    }
]);

// Sidebar classic menu block
register_block_type('t1/classic-sidebar-menu', [
    'render_callback' => function () {

        return wp_nav_menu([
            'theme_location' => 'sidebar_menu',
            'container'      => 'nav',
            'container_id'   => 't1-menu',
            'container_class'=> 't1-nav',
            'menu_class'     => 't1-nav__list',
            'echo'           => false,
        ]);
    }
]);

// Footer classic menu block
register_block_type('t1/classic-footer-menu', [
    'render_callback' => function () {

        return wp_nav_menu([
            'theme_location' => 'footer_menu',
            'container'      => 'nav',
            'container_class'=> 't1-footer__nav',
            'menu_class'     => 't1-footer__menu',
            'fallback_cb'    => false,
            'echo'           => false,
        ]);
    }
]);

add_filter('walker_nav_menu_start_el', function ($item_output, $item, $depth, $args) {

    if ($args->theme_location !== 'sidebar_menu') {
        return $item_output;
    }

    // check if has children
    if (in_array('menu-item-has-children', $item->classes)) {

        $toggle = '<button class="t1-submenu-toggle" aria-expanded="false" aria-label="Open submenu">
	<svg viewBox="0 0 24 24" width="24" height="24" fill="none">
		<path d="M7 10l5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
	</svg>
</button>';

        // insert before closing </a>
        $item_output = str_replace('</a>', $toggle . '</a>', $item_output);
    }

    return $item_output;

}, 10, 4);