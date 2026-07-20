<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */



// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('WP_CACHE', false);
// define( 'WPCACHEHOME', '/domains/kbiz.com.vn/public_html/wp-content/plugins/wp-super-cache/' );
define('DB_NAME', 'kbiz-2');

/** MySQL database username */
define('DB_USER', 'root');

/** MySQL database password */
define('DB_PASSWORD', '');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '0k.ob#E[P3=Uue.n0Sv{zLOBtrCONNKv|BAn`W+,w,j5/%mQ_h*`7cq(bs8$H*m1');
define('SECURE_AUTH_KEY',  '1Ed/!|At$/^OiNHHoRjla087MrBho%k:&R@LRj$#QNc5q;y<+zKV~!}y[i~IPOy^');
define('LOGGED_IN_KEY',    'A|GXC?{M;QHk>;wzlAE.0L.-[K}PM/Db%I:bw8s[vB&102wH!>$b<m]< )I ({@H');
define('NONCE_KEY',        'F-%LHzcgw1l^k$n^Sb4b|XUG,kZjgr8S1(%RSfUo=75R6Wp~Hyk59fbxf<$#r$/X');
define('AUTH_SALT',        '6,Zy~Z.%O)fephr*b5Nz}VH/uoHOMH=:m]B-Cu<o)U<J?A19,5I9Q6RaV;(0ltc^');
define('SECURE_AUTH_SALT', '?EWuDIzIV?nU6px(!F8m7m$PU[W(tbOtTK*9M`7y/F`Ox7aV[RdGr&M[./A_sJ1V');
define('LOGGED_IN_SALT',   '#,H$5yS2h}Y_=M|nRJarQV)L=fFJ]jRh5*`6@/3ZVyH;%a#rMZ[^tonr*j@u)G*x');
define('NONCE_SALT',       '*H1.BjsbY/Xh@.Q}I&I,dXKukRO5Z5;<,eBQ9f|[fseg:][GpYf:vw[h57A[K=!h');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
ini_set('display_errors','Off');
ini_set('error_reporting', E_ALL );
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', false);
define('WP_DEBUG_LOG', true);

define('WP_HOME', 'http://localhost:8086/kbiz');
define('WP_SITEURL', 'http://localhost:8086/kbiz');

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
