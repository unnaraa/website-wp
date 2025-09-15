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
define( 'DB_NAME', 'db_wordpress' );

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
define( 'AUTH_KEY',         'o#c;D^g:KtnKX#LO|#]eW`tD9cPDY)>FI!2c{:r>d1^zzfc<@mc,y>3SxqRUZnVr' );
define( 'SECURE_AUTH_KEY',  '@pYn((=^_~T9^Wz=l@fLO_#mC)Bgk_WC,BR`hD>!G,J? m0K$].wnjL19wzP`5(y' );
define( 'LOGGED_IN_KEY',    'R_6+gTxh<k* eQ9,++AdXAL.`Nd;{a!p;a1nWSxQc/ax8%bj,qTLCNIUe:?L9PQI' );
define( 'NONCE_KEY',        ')ZM!DF[eX oWlAl2]`r4g;Mg&T&;b^1+4#)%[seCwo~]CeenbJ?+*Z?j4.Ym:6IA' );
define( 'AUTH_SALT',        '=F- MiDBBr@J}:T+7lohsAGc)/1snZ(=(@Hxc[M!Q,W|X#,mF[ksrY28.golxv5H' );
define( 'SECURE_AUTH_SALT', 'uR*@}]$#o1qADz*K?J>[rKBv766,0iW}K?E02KJcnqu;(]phHC}R@Y4D&}$WcvL-' );
define( 'LOGGED_IN_SALT',   '*2owhlC&Cm6J>zQ<*JV;l^pIL]MRfl7T<p=:zN(u,FfNo,HBNpcV )@M%u+.Ny.p' );
define( 'NONCE_SALT',       '}WQ+fbj`b^sx)d-GK][Rf]`P$rCj|dXMJ5@`nJ~)WkdEBh4$;<<6dpMr^r?6BMHM' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
