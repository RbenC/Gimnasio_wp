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
define( 'DB_NAME', 'gimnasionbd' );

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
define( 'AUTH_KEY',         'tLQq<y(q-G=544QhC$CfJ*hi<l_mS2i<:k,f}Gz&KWmwI+k(#BQh+|f.0SP(wxX;' );
define( 'SECURE_AUTH_KEY',  'nYQ?n,+bjc ;oHI6T@dkIikjEwoZ x.r(iaR~d3Z2!_%cHHN|RW5llev4Cs*@?:v' );
define( 'LOGGED_IN_KEY',    '$[Kz~1Hh!d2k=MDgC#DYs/*zRMGyb#m}<g((96!CD=JDL;FHyT[U@oN/pvb($zPd' );
define( 'NONCE_KEY',        '5ZnFIFZR0(BQ_H[6ec?^a.]#V=1r:P_v!Y(XW>%trj_=nZlWj&G`F=Z_Hm`+W `9' );
define( 'AUTH_SALT',        'X@`[9y;*Pn%s$kg8!uzU,`cGwqhXc>-kg/?$=F!MzFi}iNtgC(FzbJoDhF3+)S;j' );
define( 'SECURE_AUTH_SALT', '%-pfr|eV,$D:)`oaL;-?({9oC2Dl~-?3Je6.@2S;X~W<[fi-#<<&.;<5P;Ob>xyr' );
define( 'LOGGED_IN_SALT',   '*Y0)+qCK6=G#_k>}0t*g:ai_:Y! T*?-3LkdHxZMIOOAgzW31T.&u;mWs9-Wc9]j' );
define( 'NONCE_SALT',       'w[+AR& 31jB/+THJckBVF%V!p#$R7/;TEZ3OJU]EJ-8=B0_^zs)bmT>q>2f+)fy@' );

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
