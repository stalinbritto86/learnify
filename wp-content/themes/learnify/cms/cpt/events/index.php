<?php
// Paste this into your theme's functions.php (replace any previous CPT code block)

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register CPT: label editable via option 'ue_events_label' (default "Upcoming Events")
 * Supports only native Title.
 */
add_action( 'init', 'ue_register_upcoming_events_cpt' );
function ue_register_upcoming_events_cpt() {
    $label_option = get_option( 'ue_events_label', 'Upcoming Events' );
    $singular = $label_option;
    $plural   = $label_option;

    $labels = array(
        'name'               => $plural,
        'singular_name'      => $singular,
        'menu_name'          => $plural,
        'name_admin_bar'     => $singular,
        'add_new'            => 'Add New',
        'add_new_item'       => "Add New {$singular}",
        'new_item'           => "New {$singular}",
        'edit_item'          => "Edit {$singular}",
        'view_item'          => "View {$singular}",
        'all_items'          => "All {$plural}",
        'search_items'       => "Search {$plural}",
        'not_found'          => 'No items found',
        'not_found_in_trash' => 'No items found in Trash',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => false,
        'has_archive'        => false,
        'rewrite'            => array( 'slug' => 'upcoming-event' ),
        'supports'           => array( 'title' ), // only Title
        'capability_type'    => 'post',
        'menu_position'      => 25,
        'menu_icon'          => 'dashicons-calendar',
    );

    register_post_type( 'upcoming_event', $args );
}

/**
 * Settings page: allow admin to update CPT label (menu/title).
 */
add_action( 'admin_menu', 'ue_add_settings_page' );
function ue_add_settings_page() {
    add_options_page(
        'Upcoming Events Settings',
        'Upcoming Events',
        'manage_options',
        'ue-events-settings',
        'ue_render_settings_page'
    );
}

function ue_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    if ( isset( $_POST['ue_settings_nonce'] ) && wp_verify_nonce( $_POST['ue_settings_nonce'], 'ue_settings_save' ) ) {
        $label = isset( $_POST['ue_events_label'] ) ? sanitize_text_field( wp_unslash( $_POST['ue_events_label'] ) ) : 'Upcoming Events';
        update_option( 'ue_events_label', $label );
        // Re-register immediately so menu label shows updated label on this request
        ue_register_upcoming_events_cpt();
        echo '<div class="updated"><p>Settings saved.</p></div>';
    }

    $current = get_option( 'ue_events_label', 'Upcoming Events' );
    ?>
    <div class="wrap">
        <h1>Upcoming Events Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'ue_settings_save', 'ue_settings_nonce' ); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="ue_events_label">CPT Label (menu / title)</label></th>
                    <td>
                        <input name="ue_events_label" type="text" id="ue_events_label" value="<?php echo esc_attr( $current ); ?>" class="regular-text" />
                        <p class="description">Enter the label to be used for this custom post type — e.g. "Upcoming Events".</p>
                    </td>
                </tr>
            </table>
            <p class="submit"><button class="button button-primary" type="submit">Save Changes</button></p>
        </form>
    </div>
    <?php
}

/**
 * Add meta box (Event Date, Event Time, Location).
 * We deliberately do NOT add an Event Title meta — use the native post title.
 */
add_action( 'add_meta_boxes', 'ue_add_event_meta_boxes' );
function ue_add_event_meta_boxes() {
    add_meta_box(
        'ue_event_details',
        'Event Details',
        'ue_render_event_meta_box',
        'upcoming_event',
        'normal',
        'high'
    );
}

function ue_render_event_meta_box( $post ) {
    wp_nonce_field( 'ue_save_event_meta', 'ue_event_meta_nonce' );

    $event_date = get_post_meta( $post->ID, '_ue_event_date', true );
    $event_time = get_post_meta( $post->ID, '_ue_event_time', true );
    $location   = get_post_meta( $post->ID, '_ue_event_location', true );

    ?>
    <table class="form-table">
        <tr>
            <th style="width:160px"><label for="ue_event_date">Event Date</label></th>
            <td>
                <input type="text"
                       id="ue_event_date"
                       name="ue_event_date"
                       value="<?php echo esc_attr( $event_date ); ?>"
                       class="regular-text"
                       autocomplete="off"
                       placeholder="YYYY-MM-DD" />
                <p class="description">Click to pick a date.</p>
            </td>
        </tr>
        <tr>
            <th><label for="ue_event_time">Event Time</label></th>
            <td><input type="text" id="ue_event_time" name="ue_event_time" value="<?php echo esc_attr( $event_time ); ?>" class="regular-text" placeholder="e.g. 6:30 PM" /></td>
        </tr>
        <tr>
            <th><label for="ue_event_location">Location</label></th>
            <td><input type="text" id="ue_event_location" name="ue_event_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" /></td>
        </tr>
    </table>
    <?php
}

/**
 * Enqueue WordPress default datepicker and remove extraneous meta boxes/supports on our CPT screens.
 * Use the bundled jQuery UI datepicker and ensure the popup is visible/readable.
 */
add_action( 'admin_enqueue_scripts', 'ue_admin_enqueue_and_clean' );
function ue_admin_enqueue_and_clean( $hook ) {
    global $post_type, $post;

    // Only on our CPT edit screens
    if ( ( $hook === 'post-new.php' || $hook === 'post.php' ) && $post_type === 'upcoming_event' ) {

        // Enqueue jQuery UI datepicker (bundled with WP)
        wp_enqueue_script( 'jquery-ui-datepicker' );

        // Many installs already have admin jQuery UI CSS; enqueue a basic fallback if available.
        // includes_url('css/jquery-ui.css') is a common place inside WP includes; enqueuing is harmless if it does not exist.
        wp_enqueue_style( 'ue-jquery-ui-style', includes_url( 'css/jquery-ui.css' ), array(), null );

        // Initialize the datepicker using WP-friendly options
        wp_add_inline_script( 'jquery-ui-datepicker', "
            jQuery(document).ready(function($){
                $('#ue_event_date').datepicker({
                    dateFormat: 'yy-mm-dd',
                    changeMonth: true,
                    changeYear: true
                });
            });
        " );

        // Ensure the datepicker popup is readable (white background, visible above everything)
        add_action( 'admin_head', function() {
            echo '<style>
                /* Make sure datepicker popup is readable on various admin themes */
                #ui-datepicker-div { background: #ffffff !important; color: #000000 !important; padding: 6px !important; border-radius: 4px !important; box-shadow: 0 2px 10px rgba(0,0,0,0.2) !important; z-index: 99999 !important; }
                .ui-datepicker { background: transparent !important; }
            </style>';
        });

        // Remove editor and other common meta boxes that themes/plugins sometimes add
        remove_post_type_support( 'upcoming_event', 'editor' );
        remove_post_type_support( 'upcoming_event', 'thumbnail' );
        remove_post_type_support( 'upcoming_event', 'excerpt' );
        remove_post_type_support( 'upcoming_event', 'custom-fields' );
        remove_post_type_support( 'upcoming_event', 'comments' );
        remove_post_type_support( 'upcoming_event', 'author' );
        remove_post_type_support( 'upcoming_event', 'page-attributes' );

        // Common meta box IDs to remove (best-effort; some IDs may not exist)
        $common_boxes = array(
            'postdivrich',              // classic editor
            'pageparentdiv',            // parent/page attributes
            'postcustom',               // custom fields
            'commentstatusdiv',         // discussion
            'commentsdiv',              // comments
            'slugdiv',                  // slug
            'authordiv',                // author
            'postimagediv'              // featured image
        );
        foreach ( $common_boxes as $box_id ) {
            remove_meta_box( $box_id, 'upcoming_event', 'normal' );
            remove_meta_box( $box_id, 'upcoming_event', 'side' );
            remove_meta_box( $box_id, 'upcoming_event', 'advanced' );
        }
    }
}

/**
 * Save meta values (date, time, location)
 */
add_action( 'save_post', 'ue_save_event_meta', 10, 2 );
function ue_save_event_meta( $post_id, $post ) {
    // Only for our CPT
    if ( $post->post_type !== 'upcoming_event' ) return;

    // Avoid autosave / revision
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;

    // Verify nonce
    if ( ! isset( $_POST['ue_event_meta_nonce'] ) || ! wp_verify_nonce( $_POST['ue_event_meta_nonce'], 'ue_save_event_meta' ) ) return;

    // Capability check
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Sanitize & save
    $event_date = isset( $_POST['ue_event_date'] ) ? sanitize_text_field( wp_unslash( $_POST['ue_event_date'] ) ) : '';
    $event_time = isset( $_POST['ue_event_time'] ) ? sanitize_text_field( wp_unslash( $_POST['ue_event_time'] ) ) : '';
    $location   = isset( $_POST['ue_event_location'] ) ? sanitize_text_field( wp_unslash( $_POST['ue_event_location'] ) ) : '';

    update_post_meta( $post_id, '_ue_event_date', $event_date );
    update_post_meta( $post_id, '_ue_event_time', $event_time );
    update_post_meta( $post_id, '_ue_event_location', $location );
}

/**
 * Admin list: add Date/Time/Location columns (keep Title as native Title)
 */
add_filter( 'manage_upcoming_event_posts_columns', 'ue_set_custom_columns' );
function ue_set_custom_columns( $columns ) {
    $new = array();
    $new['cb']    = $columns['cb'];
    $new['title'] = 'Title';
    $new['ue_event_date'] = 'Date';
    $new['ue_event_time'] = 'Time';
    $new['ue_event_location'] = 'Location';
    $new['date']  = $columns['date'];
    return $new;
}

add_action( 'manage_upcoming_event_posts_custom_column', 'ue_custom_column', 10, 2 );
function ue_custom_column( $column, $post_id ) {
    switch ( $column ) {
        case 'ue_event_date':
            echo esc_html( get_post_meta( $post_id, '_ue_event_date', true ) );
            break;
        case 'ue_event_time':
            echo esc_html( get_post_meta( $post_id, '_ue_event_time', true ) );
            break;
        case 'ue_event_location':
            echo esc_html( get_post_meta( $post_id, '_ue_event_location', true ) );
            break;
    }
}
