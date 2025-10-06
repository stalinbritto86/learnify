<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Enqueue WP media only on Components -> Footer page
 */
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( isset( $_GET['page'] ) && $_GET['page'] === 'components-footer' ) {
        wp_enqueue_media();
        wp_enqueue_script( 'jquery' );
        wp_add_inline_style( 'wp-admin', '
            #footer_logo_preview img { max-height: 80px; display:block; margin-top:8px; }
            .link-item { margin-bottom:6px; }
            .link-item input { margin-right:6px; }
            .footer-additional-field { margin-bottom: 12px; display:block; }
        ' );
    }
} );

/**
 * Render footer settings page (upload working + preview)
 */
function render_footer_settings_page() {
    if ( isset( $_POST['save_footer_settings'] ) ) {
        // nonce check
        if ( ! isset( $_POST['footer_settings_nonce'] ) || ! wp_verify_nonce( $_POST['footer_settings_nonce'], 'footer_settings_save' ) ) {
            echo '<div class="error"><p>Security check failed. Changes not saved.</p></div>';
        } else {
            update_option( 'footer_logo', sanitize_text_field( wp_unslash( $_POST['footer_logo'] ) ) );
            update_option( 'footer_brand_text', sanitize_text_field( wp_unslash( $_POST['footer_brand_text'] ) ) );

            // Additional fields: address, email, phone
            update_option( 'footer_address', sanitize_text_field( wp_unslash( $_POST['footer_address'] ?? '' ) ) );
            update_option( 'footer_email', sanitize_email( wp_unslash( $_POST['footer_email'] ?? '' ) ) );
            update_option( 'footer_phone', sanitize_text_field( wp_unslash( $_POST['footer_phone'] ?? '' ) ) );

            $social = array(
                'twitter'  => isset( $_POST['twitter'] ) ? sanitize_text_field( wp_unslash( $_POST['twitter'] ) ) : '',
                'facebook' => isset( $_POST['facebook'] ) ? sanitize_text_field( wp_unslash( $_POST['facebook'] ) ) : '',
                'linkedin' => isset( $_POST['linkedin'] ) ? sanitize_text_field( wp_unslash( $_POST['linkedin'] ) ) : '',
                'youtube'  => isset( $_POST['youtube'] ) ? sanitize_text_field( wp_unslash( $_POST['youtube'] ) ) : '',
            );
            update_option( 'footer_social_links', $social );

            $raw_columns = isset( $_POST['footer_columns'] ) ? wp_unslash( $_POST['footer_columns'] ) : '[]';
            $cols = json_decode( $raw_columns, true );
            if ( ! is_array( $cols ) ) $cols = array();
            // sanitize columns structure
            $safe_cols = array();
            foreach ( $cols as $col ) {
                $title = isset( $col['title'] ) ? sanitize_text_field( $col['title'] ) : '';
                $links = array();
                if ( isset( $col['links'] ) && is_array( $col['links'] ) ) {
                    foreach ( $col['links'] as $lnk ) {
                        $t = isset( $lnk['text'] ) ? sanitize_text_field( $lnk['text'] ) : '';
                        $u = isset( $lnk['url'] ) ? sanitize_text_field( $lnk['url'] ) : '';
                        if ( $t || $u ) $links[] = array( 'text' => $t, 'url' => $u );
                    }
                }
                if ( $title || ! empty( $links ) ) {
                    $safe_cols[] = array( 'title' => $title, 'links' => $links );
                }
            }
            update_option( 'footer_columns', $safe_cols );

            update_option( 'footer_copyright', sanitize_text_field( wp_unslash( $_POST['footer_copyright'] ?? '' ) ) );

            echo '<div class="updated"><p>Footer settings saved.</p></div>';
        }
    }

    $footer_logo = get_option( 'footer_logo', '' );
    $brand = get_option( 'footer_brand_text', '' );
    $social = get_option( 'footer_social_links', array() );
    $columns = get_option( 'footer_columns', array() );
    $address = get_option( 'footer_address', '' );
    $email   = get_option( 'footer_email', '' );
    $phone   = get_option( 'footer_phone', '' );
    $copyright = get_option( 'footer_copyright', '' );
    ?>
    <div class="wrap">
        <h1>Footer Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'footer_settings_save', 'footer_settings_nonce' ); ?>

            <h2>Logo</h2>
            <input type="text" name="footer_logo" id="footer_logo" value="<?php echo esc_attr( $footer_logo ); ?>" style="width:60%" />
            <button type="button" class="button upload_logo_button">Upload Logo</button>
            <div id="footer_logo_preview">
                <?php if ( $footer_logo ) : ?>
                    <img src="<?php echo esc_url( $footer_logo ); ?>" alt="Footer logo preview" />
                <?php endif; ?>
            </div>

            <h2>Brand Text</h2>
            <input type="text" name="footer_brand_text" value="<?php echo esc_attr( $brand ); ?>" style="width:60%" />

            <h2>Social Links</h2>
            <table class="form-table">
                <tr><th>Twitter</th><td><input type="text" name="twitter" value="<?php echo esc_attr( $social['twitter'] ?? '' ); ?>" style="width:60%" /></td></tr>
                <tr><th>Facebook</th><td><input type="text" name="facebook" value="<?php echo esc_attr( $social['facebook'] ?? '' ); ?>" style="width:60%" /></td></tr>
                <tr><th>LinkedIn</th><td><input type="text" name="linkedin" value="<?php echo esc_attr( $social['linkedin'] ?? '' ); ?>" style="width:60%" /></td></tr>
                <tr><th>YouTube</th><td><input type="text" name="youtube" value="<?php echo esc_attr( $social['youtube'] ?? '' ); ?>" style="width:60%" /></td></tr>
            </table>

            <h2>Footer Menu Columns</h2>
            <table id="footer_columns_table" class="widefat">
                <thead><tr><th>Menu Title</th><th>Links (Text + URL)</th><th>Action</th></tr></thead>
                <tbody>
                <?php
                if ( ! empty( $columns ) && is_array( $columns ) ) {
                    foreach ( $columns as $col ) {
                        $title = isset( $col['title'] ) ? esc_attr( $col['title'] ) : '';
                        $links_html = '';
                        if ( ! empty( $col['links'] ) && is_array( $col['links'] ) ) {
                            foreach ( $col['links'] as $lnk ) {
                                $links_html .= '<div class="link-item"><input type="text" class="link-text" value="' . esc_attr( $lnk['text'] ) . '" placeholder="Text" /> <input type="text" class="link-url" value="' . esc_attr( $lnk['url'] ) . '" placeholder="URL" /> <button type="button" class="button remove_link">x</button></div>';
                            }
                        }
                        echo '<tr>
                            <td><input type="text" class="menu-title" value="' . $title . '" /></td>
                            <td><div class="links-wrap">' . $links_html . '</div><button type="button" class="button add_link">Add Link</button></td>
                            <td><button type="button" class="button remove_col">Remove</button></td>
                        </tr>';
                    }
                }
                ?>
                </tbody>
            </table>
            <p><button type="button" class="button" id="add_footer_col">Add Menu Column</button></p>

            <input type="hidden" name="footer_columns" id="footer_columns_json" />

            <!-- New fields: Address, Email, Phone (placed before Copyright) -->
            <h2>Contact Details</h2>
            <label class="footer-additional-field" for="footer_address"><strong>Address</strong><br />
                <input type="text" id="footer_address" name="footer_address" value="<?php echo esc_attr( $address ); ?>" style="width:60%" />
            </label>

            <label class="footer-additional-field" for="footer_email"><strong>Email</strong><br />
                <input type="email" id="footer_email" name="footer_email" value="<?php echo esc_attr( $email ); ?>" style="width:60%" />
            </label>

            <label class="footer-additional-field" for="footer_phone"><strong>Phone</strong><br />
                <input type="text" id="footer_phone" name="footer_phone" value="<?php echo esc_attr( $phone ); ?>" style="width:60%" />
            </label>

            <h2>Copyright Text</h2>
            <input type="text" name="footer_copyright" value="<?php echo esc_attr( $copyright ); ?>" style="width:60%" />

            <p><input type="submit" name="save_footer_settings" class="button-primary" value="Save Changes"></p>
        </form>
    </div>

    <script>
    (function($){
        $(document).ready(function(){

            // Upload image (requires wp_enqueue_media on this page)
            $('.upload_logo_button').on('click', function(e){
                e.preventDefault();

                var frame = wp.media({
                    title: 'Select Logo',
                    button: { text: 'Use this logo' },
                    multiple: false
                });

                frame.on('select', function(){
                    var attachment = frame.state().get('selection').first().toJSON();
                    if ( attachment && attachment.url ) {
                        $('#footer_logo').val( attachment.url );
                        $('#footer_logo_preview').html('<img src="' + attachment.url + '" alt="Footer logo preview" />');
                    }
                });

                frame.open();
            });

            // Add column
            $('#add_footer_col').on('click', function(){
                $('#footer_columns_table tbody').append('<tr><td><input type="text" class="menu-title" placeholder="Column Title" /></td><td><div class="links-wrap"></div><button type="button" class="button add_link">Add Link</button></td><td><button type="button" class="button remove_col">Remove</button></td></tr>');
            });

            // Add link
            $(document).on('click', '.add_link', function(){
                $(this).siblings('.links-wrap').append('<div class="link-item"><input type="text" class="link-text" placeholder="Text" /> <input type="text" class="link-url" placeholder="URL" /> <button type="button" class="button remove_link">x</button></div>');
            });

            // Remove link
            $(document).on('click', '.remove_link', function(){
                $(this).parent().remove();
            });

            // Remove column
            $(document).on('click', '.remove_col', function(){
                $(this).closest('tr').remove();
            });

            // Before submit: collect columns into hidden field
            $('form').on('submit', function(){
                var cols = [];
                $('#footer_columns_table tbody tr').each(function(){
                    var title = $(this).find('.menu-title').val();
                    var links = [];
                    $(this).find('.link-item').each(function(){
                        var text = $(this).find('.link-text').val();
                        var url = $(this).find('.link-url').val();
                        if ( text && url ) links.push({text:text, url:foot_url = url});
                    });
                    if ( title || links.length ) cols.push({title:title, links:links});
                });
                $('#footer_columns_json').val( JSON.stringify(cols) );
            });

        });
    })(jQuery);
    </script>
    <?php
}
