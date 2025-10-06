<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

// Create main menu "Components"
add_action('admin_menu', function() {
    add_menu_page(
        'Components',
        'Components',
        'manage_options',
        'components',
        '', // no main page content
        'dashicons-screenoptions',
        25
    );

    // Sub pages
    add_submenu_page(
        'components',
        'Header Settings',
        'Header',
        'manage_options',
        'components-header',
        'render_header_settings_page'
    );

    add_submenu_page(
        'components',
        'Top Bar Settings',
        'Top Bar',
        'manage_options',
        'components-topbar',
        'render_topbar_settings_page'
    );

    add_submenu_page(
        'components',
        'Footer Settings',
        'Footer',
        'manage_options',
        'components-footer',
        'render_footer_settings_page'
    );
});

include $theme_dir . '/cms/components/header.php';
include $theme_dir . '/cms/components/topbar.php';
include $theme_dir . '/cms/components/footer.php';