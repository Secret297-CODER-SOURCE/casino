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
define( 'DB_NAME', 'likecasino-kz' );

/** Database username */
define( 'DB_USER', 'likecasino-kz' );

/** Database password */
define( 'DB_PASSWORD', 'dZYqzCEntnnNAfLZBtqw' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1:3306' );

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
define( 'AUTH_KEY',          ';`$Bk4A%93^ yelr,4f SaGDF>WhMBXhp>>X8^REDa>s}ALx<*Kf P1zJ<&P%MeC' );
define( 'SECURE_AUTH_KEY',   'SbFs$y,7YcPKsU>NLjgJ0B(5%.z4AAn)XJ-etb1 ;K ;:|0>Tm?#GF/%K-5f(MmF' );
define( 'LOGGED_IN_KEY',     '@0A6 ]`~6TG~=s;3&5W&g%jg8)OwEM%U;_^MVP6j4uo>)Gc 9NGB~<-h*%zf39*A' );
define( 'NONCE_KEY',         'I*3PvA?} |wM/vm.6gJ3unZJwohP0RYX~`6rA]UFZ[irrxF* CyEVUO=jBtCAJWD' );
define( 'AUTH_SALT',         'yE&+#rqy/=e_f0Ke.eJqyFywW)+o8c7n,{OJAoUMUt#L:6s_&v>FcF7Ds);_/<{i' );
define( 'SECURE_AUTH_SALT',  'R&;9ohW1<*kP]FI,J!Dq9laGT@0Mg|gsGje.Ce1>P1BWzG>PrK8B{@,J|;xhcW4-' );
define( 'LOGGED_IN_SALT',    'O5#D{4a1-HU1JJ9[G?i I4rt5ZO[ HBBrA ]E` YyFEm*g7f&&<r4@(_G}R|~S`5' );
define( 'NONCE_SALT',        '{+T]S8*=*|Jx`qD(lo?wiH1,vp}kXi^F#kr}ZR9N]TdkS(9+[j?)[O%cwy?Stb_#' );
define( 'WP_CACHE_KEY_SALT', '@_9_w1r,B?/%%gb||8N-[d1n: <vGh0|PHM_L<g)5}i-+jUag+A/.}tm%Wxh}{i(' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */
define('WP_ENVIRONMENT_TYPE', 'production');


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

define( 'FS_METHOD', 'direct' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_DEBUG_LOG', true );
define( 'CONCATENATE_SCRIPTS', false );
define( 'AUTOSAVE_INTERVAL', 600 );
define( 'WP_POST_REVISIONS', 5 );
define( 'EMPTY_TRASH_DAYS', 21 );

define( 'WP_ALLOW_MULTISITE', true );

define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'likecasino-kz.org' );
define( 'PATH_CURRENT_SITE', '/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );

define('DISABLE_WP_CRON', true);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
