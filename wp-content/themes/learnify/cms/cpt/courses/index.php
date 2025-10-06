<?php
// Courses CPT with featured image + author image upload/preview + author name
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Register CPT: Courses
 */
add_action( 'init', 'my_register_courses_cpt' );
function my_register_courses_cpt() {
    $labels = array(
        'name'               => 'Courses',
        'singular_name'      => 'Course',
        'menu_name'          => 'Courses',
        'name_admin_bar'     => 'Course',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Course',
        'new_item'           => 'New Course',
        'edit_item'          => 'Edit Course',
        'view_item'          => 'View Course',
        'all_items'          => 'All Courses',
        'search_items'       => 'Search Courses',
        'not_found'          => 'No courses found',
        'not_found_in_trash' => 'No courses found in Trash',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'course' ),
        // Include title, editor and featured image (thumbnail)
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'capability_type'    => 'post',
        'menu_position'      => 26,
        'menu_icon'          => 'dashicons-welcome-learn-more',
    );

    register_post_type( 'course', $args );
}

/**
 * Add meta box for Author Image (media upload) and Author Name (text)
 */
add_action( 'add_meta_boxes', 'courses_add_author_meta_box' );
function courses_add_author_meta_box() {
    add_meta_box(
        'course_author_meta',
        'Course Author',
        'courses_render_author_meta_box',
        'course',
        'side',
        'high'
    );
}

function courses_render_author_meta_box( $post ) {
    wp_nonce_field( 'courses_save_author_meta', 'courses_author_meta_nonce' );

    $author_name = get_post_meta( $post->ID, '_course_author_name', true );
    $author_image_id = get_post_meta( $post->ID, '_course_author_image_id', true );
    $author_image_url = $author_image_id ? wp_get_attachment_image_url( $author_image_id, 'thumbnail' ) : '';

    ?>
    <div id="course-author-meta">
        <p>
            <label for="course_author_name"><strong>Author Name</strong></label><br/>
            <input type="text" id="course_author_name" name="course_author_name" value="<?php echo esc_attr( $author_name ); ?>" class="widefat" />
        </p>

        <p><strong>Author Image</strong></p>

        <div id="course-author-image-preview" style="margin-bottom:8px;">
            <?php if ( $author_image_url ): ?>
                <img src="<?php echo esc_url( $author_image_url ); ?>" alt="Author Image" style="max-width:100%; height:auto; display:block;" />
            <?php endif; ?>
        </div>

        <p>
            <input type="hidden" id="course_author_image_id" name="course_author_image_id" value="<?php echo esc_attr( $author_image_id ); ?>" />
            <button type="button" class="button" id="course_author_image_upload"><?php echo $author_image_url ? 'Change Image' : 'Upload Image'; ?></button>
            <button type="button" class="button" id="course_author_image_remove" <?php echo $author_image_url ? '' : 'style="display:none;"'; ?>>Remove</button>
        </p>
    </div>

    <script>
    (function($){
        // Media uploader logic — will be initialized in admin enqueue where wp.media is available
    })(jQuery);
    </script>
    <?php
}

/**
 * Enqueue media scripts and inline JS for the admin uploader on course edit screens
 */
add_action( 'admin_enqueue_scripts', 'courses_admin_enqueue' );
function courses_admin_enqueue( $hook ) {
    global $post_type;

    // Only enqueue on course add/edit screens
    if ( ( $hook === 'post.php' || $hook === 'post-new.php' ) && $post_type === 'course' ) {
        // WP media
        wp_enqueue_media();

        // Our inline JS
        $inline_js = <<<JS
jQuery(document).ready(function($){
    var frame;
    $('#course_author_image_upload').on('click', function(e){
        e.preventDefault();
        if ( frame ) {
            frame.open();
            return;
        }
        frame = wp.media({
            title: 'Select or Upload Author Image',
            button: { text: 'Use this image' },
            multiple: false
        });

        frame.on('select', function(){
            var attachment = frame.state().get('selection').first().toJSON();
            if ( attachment && attachment.id ) {
                $('#course_author_image_id').val(attachment.id);
                $('#course-author-image-preview').html('<img src="' + attachment.sizes.thumbnail.url.replace(/&/g, '&amp;') + '" style="max-width:100%; height:auto; display:block;" />');
                $('#course_author_image_remove').show();
                $('#course_author_image_upload').text('Change Image');
            }
        });

        frame.open();
    });

    $('#course_author_image_remove').on('click', function(e){
        e.preventDefault();
        $('#course_author_image_id').val('');
        $('#course-author-image-preview').html('');
        $(this).hide();
        $('#course_author_image_upload').text('Upload Image');
    });
});
JS;

        wp_add_inline_script( 'jquery', $inline_js );
    }
}

/**
 * Save meta: author name and author image attachment ID
 */
add_action( 'save_post', 'courses_save_author_meta', 10, 2 );
function courses_save_author_meta( $post_id, $post ) {
    // Only for our CPT
    if ( $post->post_type !== 'course' ) return;

    // Autosave/revision checks
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;

    // Nonce
    if ( ! isset( $_POST['courses_author_meta_nonce'] ) || ! wp_verify_nonce( $_POST['courses_author_meta_nonce'], 'courses_save_author_meta' ) ) return;

    // Capability
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Sanitize & save
    $author_name = isset( $_POST['course_author_name'] ) ? sanitize_text_field( wp_unslash( $_POST['course_author_name'] ) ) : '';
    update_post_meta( $post_id, '_course_author_name', $author_name );

    $image_id = isset( $_POST['course_author_image_id'] ) ? intval( $_POST['course_author_image_id'] ) : '';
    if ( $image_id ) {
        update_post_meta( $post_id, '_course_author_image_id', $image_id );
    } else {
        delete_post_meta( $post_id, '_course_author_image_id' );
    }
}

/**
 * Admin list columns: show Author Image (thumbnail) and Author Name
 */
add_filter( 'manage_course_posts_columns', 'courses_set_custom_columns' );
function courses_set_custom_columns( $columns ) {
    $new = array();
    $new['cb'] = $columns['cb'];
    $new['title'] = 'Title';
    $new['course_author_image'] = 'Author Image';
    $new['course_author_name'] = 'Author Name';
    $new['date'] = $columns['date'];
    return $new;
}

add_action( 'manage_course_posts_custom_column', 'courses_custom_column', 10, 2 );
function courses_custom_column( $column, $post_id ) {
    switch ( $column ) {
        case 'course_author_image':
            $img_id = get_post_meta( $post_id, '_course_author_image_id', true );
            if ( $img_id ) {
                echo wp_get_attachment_image( $img_id, array(80,80) );
            } else {
                echo '-';
            }
            break;
        case 'course_author_name':
            $name = get_post_meta( $post_id, '_course_author_name', true );
            echo $name ? esc_html( $name ) : '-';
            break;
    }
}
