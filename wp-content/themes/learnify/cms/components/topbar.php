<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Enqueue WP media only on Components -> Top Bar page
 */
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( isset( $_GET['page'] ) && $_GET['page'] === 'components-topbar' ) {
        wp_enqueue_media();
        wp_enqueue_script( 'jquery' );
        wp_add_inline_style( 'wp-admin', '
            .topbar-field { margin-bottom: 15px; display:block; }
            .topbar-field label { display:block; margin-bottom:5px; font-weight:600; }
            .topbar-field input[type="text"], 
            .topbar-field input[type="email"], 
            .topbar-field input[type="url"] { width:60%; }
        ' );
    }
} );

/**
 * Render top bar settings page
 */
function render_topbar_settings_page() {
    if ( isset( $_POST['save_topbar_settings'] ) ) {
        // nonce check
        if ( ! isset( $_POST['topbar_settings_nonce'] ) || ! wp_verify_nonce( $_POST['topbar_settings_nonce'], 'topbar_settings_save' ) ) {
            echo '<div class="error"><p>Security check failed. Changes not saved.</p></div>';
        } else {
            // Contact info
            update_option( 'topbar_email', sanitize_email( wp_unslash( $_POST['topbar_email'] ?? '' ) ) );
            update_option( 'topbar_phone', sanitize_text_field( wp_unslash( $_POST['topbar_phone'] ?? '' ) ) );

            // Social links
            $social = array(
                'twitter'  => isset( $_POST['twitter'] ) ? esc_url_raw( wp_unslash( $_POST['twitter'] ) ) : '',
                'facebook' => isset( $_POST['facebook'] ) ? esc_url_raw( wp_unslash( $_POST['facebook'] ) ) : '',
                'linkedin' => isset( $_POST['linkedin'] ) ? esc_url_raw( wp_unslash( $_POST['linkedin'] ) ) : '',
                'youtube'  => isset( $_POST['youtube'] ) ? esc_url_raw( wp_unslash( $_POST['youtube'] ) ) : '',
            );
            update_option( 'topbar_social_links', $social );

            // Auth links
            update_option( 'topbar_login_text', sanitize_text_field( wp_unslash( $_POST['topbar_login_text'] ?? '' ) ) );
            update_option( 'topbar_login_url', esc_url_raw( wp_unslash( $_POST['topbar_login_url'] ?? '' ) ) );
            update_option( 'topbar_signup_text', sanitize_text_field( wp_unslash( $_POST['topbar_signup_text'] ?? '' ) ) );
            update_option( 'topbar_signup_url', esc_url_raw( wp_unslash( $_POST['topbar_signup_url'] ?? '' ) ) );

            echo '<div class="updated"><p>Top Bar settings saved.</p></div>';
        }
    }

    $email = get_option( 'topbar_email', '' );
    $phone = get_option( 'topbar_phone', '' );
    $social = get_option( 'topbar_social_links', array() );
    $login_text = get_option( 'topbar_login_text', '' );
    $login_url = get_option( 'topbar_login_url', '' );
    $signup_text = get_option( 'topbar_signup_text', '' );
    $signup_url = get_option( 'topbar_signup_url', '' );
    ?>
    <div class="wrap">
        <h1>Top Bar Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'topbar_settings_save', 'topbar_settings_nonce' ); ?>

            <h2>Contact Information</h2>
            <div class="topbar-field">
                <label for="topbar_email">Email Address</label>
                <input type="email" id="topbar_email" name="topbar_email" value="<?php echo esc_attr( $email ); ?>" placeholder="contact@example.com" />
            </div>

            <div class="topbar-field">
                <label for="topbar_phone">Phone Number</label>
                <input type="text" id="topbar_phone" name="topbar_phone" value="<?php echo esc_attr( $phone ); ?>" placeholder="+1 (555) 123-4567" />
            </div>

            <h2>Social Links</h2>
            <div class="topbar-field">
                <label for="twitter">Twitter URL</label>
                <input type="url" id="twitter" name="twitter" value="<?php echo esc_attr( $social['twitter'] ?? '' ); ?>" placeholder="https://twitter.com/username" />
            </div>

            <div class="topbar-field">
                <label for="facebook">Facebook URL</label>
                <input type="url" id="facebook" name="facebook" value="<?php echo esc_attr( $social['facebook'] ?? '' ); ?>" placeholder="https://facebook.com/username" />
            </div>

            <div class="topbar-field">
                <label for="linkedin">LinkedIn URL</label>
                <input type="url" id="linkedin" name="linkedin" value="<?php echo esc_attr( $social['linkedin'] ?? '' ); ?>" placeholder="https://linkedin.com/in/username" />
            </div>

            <div class="topbar-field">
                <label for="youtube">YouTube URL</label>
                <input type="url" id="youtube" name="youtube" value="<?php echo esc_attr( $social['youtube'] ?? '' ); ?>" placeholder="https://youtube.com/username" />
            </div>

            <h2>Authentication Links</h2>
            <div class="topbar-field">
                <label for="topbar_login_text">Login Text</label>
                <input type="text" id="topbar_login_text" name="topbar_login_text" value="<?php echo esc_attr( $login_text ); ?>" placeholder="Login" />
            </div>

            <div class="topbar-field">
                <label for="topbar_login_url">Login URL</label>
                <input type="url" id="topbar_login_url" name="topbar_login_url" value="<?php echo esc_attr( $login_url ); ?>" placeholder="https://example.com/login" />
            </div>

            <div class="topbar-field">
                <label for="topbar_signup_text">Signup Text</label>
                <input type="text" id="topbar_signup_text" name="topbar_signup_text" value="<?php echo esc_attr( $signup_text ); ?>" placeholder="Sign Up" />
            </div>

            <div class="topbar-field">
                <label for="topbar_signup_url">Signup URL</label>
                <input type="url" id="topbar_signup_url" name="topbar_signup_url" value="<?php echo esc_attr( $signup_url ); ?>" placeholder="https://example.com/register" />
            </div>

            <p><input type="submit" name="save_topbar_settings" class="button-primary" value="Save Changes"></p>
        </form>
    </div>
    <?php
}