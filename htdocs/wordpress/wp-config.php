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
define( 'DB_NAME', 'if0_42888270_gtcdn' );

/** Database username */
define( 'DB_USER', 'if0_42888270' );

/** Database password */
define( 'DB_PASSWORD', 'Huybui892720' );

/** Database hostname */
define( 'DB_HOST', 'sql106.infinityfree.com' );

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
define( 'AUTH_KEY',         '0vdLZOY.XA.3<H^XbZ9eu!.-OIFtGc_kbMG8BB81V:>$WN#/-XPjK*wf4b)P>^@!' );
define( 'SECURE_AUTH_KEY',  '=u`Md6OD(TD96O1QF@`y^]1f=84ok.+~P{av3}&K[)54OsI^xHU#-cdMmF+ OwE6' );
define( 'LOGGED_IN_KEY',    'M`iyVs0 3 un~3x1!U`#7O!-<eoZN_%?g1+At^4I@#+2G|-^XJ|Nw=f(OO-bsY^W' );
define( 'NONCE_KEY',        'x3Z>.3zU^EwDSm]Jf{DhgtkERw`}mYIKZ)_;vbR, r|Z=_f={3tC)3`+ BGZz,04' );
define( 'AUTH_SALT',        'R;otRIz5fX|]Bg3Cmr@>5>_=T9RJ~<W 1|HuNBEo_ i~]0G@HnEUA@0vCBefd5<M' );
define( 'SECURE_AUTH_SALT', ';Nf[7m#|xm!v!WLGvID|yj;?aa Q0ed3/gZe:ZkceeL]9+JRBnX(Krsl2OvVd<Q4' );
define( 'LOGGED_IN_SALT',   'ykj#.9$|zm7dX.V~i=?;`&?&ww`SRh~TCy9G<-h][%pgX[7 MU#p*PiI)I,6o%c)' );
define( 'NONCE_SALT',       '93Dh&:vH9LECq>2ef+$#C q8n8;z?VsA=il3{ZkNd-EbA%$S3=8xcG Dv2qE]Dm#' );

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
