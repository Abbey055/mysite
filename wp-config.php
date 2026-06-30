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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'FX4+Crl=vi}Jshl[I.Ku5PiuV-jB5oaOKs_Tb{rEY!8R)euCHZ`$e)#ULVy>p/Rx' );
define( 'SECURE_AUTH_KEY',  '$>sFNQWf#a~O)+7/NlbU/kao,O?^s Vf?mEkI%tW_/ggZm}4;;_>oxnv1u+9xy@P' );
define( 'LOGGED_IN_KEY',    'K ?iUqy9U<]I@K/D})~0Shwz85qy2%wT .~Z,dU|qAZK3bJuc89&AKWMK(Xu?A;~' );
define( 'NONCE_KEY',        '&S0zj=3oY??G2%$S})|}n>P%cy.t<<DGX04$S@EC)}V0 X(w~O$x+%.I<A}cXoKA' );
define( 'AUTH_SALT',        '44-1c@q[@A8epgb}C0`a:[b#{W`P-TuP*u/03JI(O=>aH?F$~SmFS0ZY^kV:!3d[' );
define( 'SECURE_AUTH_SALT', ']0Wk+}}t$e+1{t{!nvBy_$j?S.(lg6]WE!(,d49kf8~E_A*L(aSf:8y(6qz~q35F' );
define( 'LOGGED_IN_SALT',   ';^Xk)t jwrIVQm}ri9F,8d1x>ekD1[BYel@G&szPj9?pX6u[>^<x{)[-?MJA%icX' );
define( 'NONCE_SALT',       '5NZy;rC0Xzu/1`G{7>~YivpK&^wr?Ul8:dgRoQ-3CLtnFIbpIG6lg@+5A>QZjeQa' );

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
