<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u434983961_learnify' );

/** Database username */
define( 'DB_USER', 'u434983961_learnify' );

/** Database password */
define( 'DB_PASSWORD', 'learnify_DB_2025' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'PFvQJyM2&#Ji-Z(bMW^acB0I@0z*<X<a4w3,c>ul~_$hab7eD4Q+cE#ylV32sZps' );
define( 'SECURE_AUTH_KEY',  't0V9bK4&#22(#2)/:m]Nn$MxMq5{x{WV&aY}H+Oc}/up:[~5V$QrR4Mr]l,fc,0V' );
define( 'LOGGED_IN_KEY',    'T:dnq$a)ZEGWwtm44l[`KW^.Ul>L|`sJ3/!Mc;i&jG90$7bc3~OCQ<- G*^;Nx)b' );
define( 'NONCE_KEY',        'ph,YVa~#&HP?Jzo1E>S1jTf11u]$F)zk~ gUsJaw3`<3dV!4qGS7d>Y*{?]w?o1;' );
define( 'AUTH_SALT',        'vvm3QJJv@}riFa!dx`iTv!<M!(Pm:o:FDji-V()=7}Af%`K~+4W{A2y)E@Nk%^{.' );
define( 'SECURE_AUTH_SALT', 'JK?;-mB}q1N^=uAV[7-]nqgcGKt$e8vZm>&0tf|j|Bb@c=Ma2j3)y%}dh)y?C?UY' );
define( 'LOGGED_IN_SALT',   'KBrWbcXsNBjdBS3Nio!IMS&uXs*S}8QJ>(g1f>*gmkB/kTG +%ve|9Qa,9j^]%~A' );
define( 'NONCE_SALT',       'w|E#[bDfi 99Z+U`;)*Uv4-Eus/_QIQ2OoEKl1T-34_+y <<g8)_@Wrne:=}0ghy' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
