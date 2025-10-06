<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Enqueue WP media only on Components -> Header page
 */
add_action( 'admin_enqueue_scripts', function( $hook ) {
    // Detect our page by the 'page' query var used when adding the submenu
    if ( isset( $_GET['page'] ) && $_GET['page'] === 'components-header' ) {
        wp_enqueue_media();          // loads wp.media
        wp_enqueue_script( 'jquery' );
        // Optional: small inline CSS so preview looks neat
        wp_add_inline_style( 'wp-admin', '
            #header_logo_preview img { max-height: 80px; display:block; margin-top:8px; }
        ' );
    }
} );

/**
 * Render header settings page (with upload working + preview)
 */
function render_header_settings_page() {
    if ( isset( $_POST['save_header_settings'] ) && check_admin_referer( 'header_settings_save', 'header_settings_nonce' ) ) {
        update_option( 'header_logo', sanitize_text_field( wp_unslash( $_POST['header_logo'] ) ) );
        $menu_items = json_decode( wp_unslash( $_POST['header_menu_items'] ), true );
        update_option( 'header_menu_items', is_array( $menu_items ) ? $menu_items : [] );
        echo '<div class="updated"><p>Header settings saved.</p></div>';
    }

    $header_logo = esc_attr( get_option( 'header_logo', '' ) );
    $menu_items  = get_option( 'header_menu_items', [] );
    ?>
    <div class="wrap">
        <h1>Header Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'header_settings_save', 'header_settings_nonce' ); ?>

            <h2>Logo</h2>
            <input type="text" name="header_logo" id="header_logo" value="<?php echo $header_logo; ?>" style="width:60%" />
            <button type="button" class="button upload_logo_button">Upload Logo</button>
            <div id="header_logo_preview">
                <?php if ( $header_logo ) : ?>
                    <img src="<?php echo esc_url( $header_logo ); ?>" alt="Logo preview" />
                <?php endif; ?>
            </div>

            <h2>Menu Items</h2>
            <table id="header_menu_table" class="widefat">
                <thead><tr><th>Text</th><th>URL</th><th>Action</th></tr></thead>
                <tbody>
                <?php
                if ( ! empty( $menu_items ) && is_array( $menu_items ) ) {
                    foreach ( $menu_items as $item ) {
                        $text = isset( $item['text'] ) ? esc_attr( $item['text'] ) : '';
                        $url  = isset( $item['url'] ) ? esc_attr( $item['url'] ) : '';
                        echo '<tr>
                            <td><input type="text" name="menu_text" value="' . $text . '" /></td>
                            <td><input type="text" name="menu_url" value="' . $url . '" /></td>
                            <td><button type="button" class="button remove_row">Remove</button></td>
                        </tr>';
                    }
                }
                ?>
                </tbody>
            </table>
            <p><button type="button" class="button" id="add_menu_row">Add Menu Item</button></p>

            <input type="hidden" name="header_menu_items" id="header_menu_items_json" />
            <p><input type="submit" name="save_header_settings" class="button-primary" value="Save Changes"></p>
        </form>
    </div>

    <script>
    (function($){
        $(document).ready(function(){

            // Upload image: uses wp.media (ensure wp_enqueue_media was called on this page)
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
                        $('#header_logo').val( attachment.url );
                        $('#header_logo_preview').html('<img src="' + attachment.url + '" alt="Logo preview" />');
                    }
                });

                frame.open();
            });

            // Add menu row
            $('#add_menu_row').on('click', function(){
                var row = '<tr><td><input type="text" name="menu_text" /></td><td><input type="text" name="menu_url" /></td><td><button type="button" class="button remove_row">Remove</button></td></tr>';
                $('#header_menu_table tbody').append(row);
            });

            // Remove row
            $(document).on('click', '.remove_row', function(){
                $(this).closest('tr').remove();
            });

            // Before submit — collect data
            $('form').on('submit', function(){
                var items = [];
                $('#header_menu_table tbody tr').each(function(){
                    var text = $(this).find('input[name="menu_text"]').val();
                    var url  = $(this).find('input[name="menu_url"]').val();
                    if ( text || url ) {
                        // allow saving if either field present — up to you; currently pushes only when both present
                        if ( text && url ) items.push({ text: text, url: url });
                    }
                });
                $('#header_menu_items_json').val( JSON.stringify(items) );
            });

        });
    })(jQuery);
    </script>
    <?php
}
