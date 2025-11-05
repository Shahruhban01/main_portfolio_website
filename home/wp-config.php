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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'develope_wpdb' );

/** Database username */
define( 'DB_USER', 'develope_wpdb' );

/** Database password */
define( 'DB_PASSWORD', '[!0KS5p8S8' );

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
define( 'AUTH_KEY',         'oglzdulqotksjvlws5eaxecbo7fci4tlp3hu0hyblmt5l0nag0spbxycwq9iwfwq' );
define( 'SECURE_AUTH_KEY',  'ove0nee7fmuupnjfrcfwyby5nx2xjhsgkx3oxus0kfdhjc8qavq23dvjgczgu3od' );
define( 'LOGGED_IN_KEY',    '1kk5dkcvwz4irnt1wxqfu8ghcgkrrysvwr7n03ywwftwky1ur9iedahq9pri4yus' );
define( 'NONCE_KEY',        'asfqf3dzxvozackflganryfrt0hrnwhqp9ivo2ldusxaf0rpm6zldxithepb7ord' );
define( 'AUTH_SALT',        '5gzxmp9twugcel2kc5jd7ei1wwso15uxwu8fot63be2dnmfviueatoozhii9z0o7' );
define( 'SECURE_AUTH_SALT', 'kec3yjufbe7wwjaheq9yt8fxacxokqkru1vdkfqgocmdgcy4bfl6jlkglgswzbi2' );
define( 'LOGGED_IN_SALT',   'naguipn4qf7voz11zsyabglcqfp8wtphadd3i6dtoh6wievcdeb8qqiy30er8xxe' );
define( 'NONCE_SALT',       'ttohkhgv5qaag3uiljc3dadbl2nt8vbyf2baecimmndfqquqq9bzubq63vxd7kir' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'tbl_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



define( 'AMS_SAFE_MODE', 'off' );
define( 'AMS_LICENSE_KEY', 'UUGXG-DVSA7-A5327-UVNAR-68JQH' );
define( 'AMS_LICENSE_STATUS', 'Verified' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
