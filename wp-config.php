<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'Cs_TpsQr66,8|QM}<`umo!t=QY)bP/Jg0&mpLoEcX3pb-(=^m>DfE2nfw1cVzb 9' );
define( 'SECURE_AUTH_KEY',   'ywmS&d 9C=|,Gv  ~RgJJ);{,9?l53Po&Y$,lEVbT0]EQZI]jtb0-`Jt$ZKHZs1d' );
define( 'LOGGED_IN_KEY',     'li#S}f&[A+?IR&Za!j/*|b9#f0zto~_3eueJt,rRwgy/9~A65332bnAe%3(y`irC' );
define( 'NONCE_KEY',         'j{C6C.lZ{Cxvj26F. J}N8B{5UZ@xJ<V=.2Xj{v[{,mD)S=6uMu)BgB/NY(CmFg1' );
define( 'AUTH_SALT',         '!RgvcNk]& 2.[RD+39RVt1X_^2mhuJhFlm!Hm^7Pn#!B?]8}r(yx7K&,ItoZ7$0g' );
define( 'SECURE_AUTH_SALT',  '9kwYI@Ea!Ul}WYO,2)7^=.[-v$+hyamw57uy]#[=l61]_A_V2E}gfi[ZLVE>J#,~' );
define( 'LOGGED_IN_SALT',    'X5xr>l|-Mkhj/4JM/cqfk%D7vCGq0>X&wN7Zp096ep^$xC3l7q{7NI:uQcK.IDs ' );
define( 'NONCE_SALT',        '- H?hL}FH=fGww2dKi96Ctk1Y*iU6=kdWE9?f!(CHwvamjZ*.sa,ph_bDE0dL]Od' );
define( 'WP_CACHE_KEY_SALT', 'jdcKm;;;/<h 4*;ig$*/Mhre|v1/edj;;G&d?Zuh0|-Wv|p|#fZc[uo#5Ma]t]Nv' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
