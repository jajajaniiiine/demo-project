<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u864757209_9j1Mb' );

/** Database username */
define( 'DB_USER', 'u864757209_kvnnq' );

/** Database password */
define( 'DB_PASSWORD', 'iv0zLADKlr' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          't~<0_<uHGeE]F{))>gHwMEbjL0tx;^0Qk$}k^GdLxJK,+N9&+X5.l?_1K/Dwgnc>' );
define( 'SECURE_AUTH_KEY',   'A@YuURellh$Fw?M{%=iPndvvwr%<%gd[sB*Tl~hI<b$L^@:n39m>e=<HBiG@+/>@' );
define( 'LOGGED_IN_KEY',     '9aLJv?)4Rva:Flvk=4EhGnLkD`Z~sS9+@WL0eu/qL,~lI!(X.hT2{FJhGwNp=;yC' );
define( 'NONCE_KEY',         'yf>)}[.YR~03VR]c(3 oJokyrI^g[;P,|Q,0b)tv^02R+vt^C3ZKppMEk^~5l}b@' );
define( 'AUTH_SALT',         'wR?J]ZedO+,$hR!1Jb%*$7Q#M#^:.2H(Q2go#-*K=ZZA|F/TflMMwf$l*!mwHKo*' );
define( 'SECURE_AUTH_SALT',  'kI]4L$!JRy,&8jz$:=xr@N:Oa<%)/oJ9*3}CITfz(U-h,/W&<=n!M{#fjJOm]3+~' );
define( 'LOGGED_IN_SALT',    '0TwPZa5NyfX6w4*~/nU^(!L.._4wQ}H@4-XKVTFHmF8qo5,#gW/B6UUqYfpQ,EG.' );
define( 'NONCE_SALT',        'v9*Tf]3MnW?X/B/m*duyP3pAKJ~lTLK83&kJRo/.AxABK~Kbr?_*4>|0d?: {cw1' );
define( 'WP_CACHE_KEY_SALT', '$.DD;[JCp1ZSi@83iLf#4>_%)YQl:f/Vgyjk[etOkDiG46;ZjxJx!HL2z,:l8+EI' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '069a6411e9a675290f93a409b906b6ff' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
