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
define( 'DB_NAME', 'transport_db' );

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
define( 'AUTH_KEY',         '{!#Q=}qI]/aB(v)CaY4`Sup3v/u3/os:8>Jm:.-*N^7+0ixmOo?SAf_K/V<m+i<w' );
define( 'SECURE_AUTH_KEY',  'RA~K2 fc;h;+WW@kNh*k^QD4.D1wDrban0=_VOVnHrxmJV=057MnzMI%HSa^_t_9' );
define( 'LOGGED_IN_KEY',    'Zd{`IGOIuRb!MWe`==:t<,e=yt 7js1M@sjS0m+^0~a0uz<e{{5+?9mpYs%&-0!(' );
define( 'NONCE_KEY',        '~nJ[4|H+7{xhR$cw ^ptr_2UOP(E}pQGBT+/PP_Dq[&NC2581UE.~f9>!<8K;mPV' );
define( 'AUTH_SALT',        'GKK-F6UH24qcbj?_6cde5cddP-E-xG1-C3JKdNFs?nY[+`{E^ ,r~#=A64!q9JQ5' );
define( 'SECURE_AUTH_SALT', 'mr9syD$6E09xDWe^}O]>Ckw/_S#(t~?KR{?}9uUZdp5W_-|%/`NgZ]DNh6#Z{2l&' );
define( 'LOGGED_IN_SALT',   '{C|}K,r89.7MW-?vE0BA/]lg1W#R65a`o!ITg:=8WcQde*rWL&Edtkf({W[$w,Y}' );
define( 'NONCE_SALT',       'Bz6+[P`CT5ouVqTX,gBWB+4Q8{u3}B)B/?4[^Oy=2Y{9I:?Y9s0vHOqkR?`}N_=Q' );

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
$table_prefix = 'trnsprt_';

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
