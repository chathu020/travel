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
define( 'DB_NAME', 'if0_40128157_travel' );

/** Database username */
define( 'DB_USER', 'if0_40128157' );

/** Database password */
define( 'DB_PASSWORD', 'admintrail' );

/** Database hostname */
define( 'DB_HOST', 'sql313.infinityfree.com' );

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
define( 'AUTH_KEY',         'rGDiReY]]XztyL(m @<8`c|iL_D>67Ep=&Jw; B^puD&`2wKHsAmI;tZNG[:m~F[' );
define( 'SECURE_AUTH_KEY',  'm`hA#hVU(nsu%(?|V*trt.q_cV}!_.`:.Z^-5k5-75K:P>JMmK[<SC]CA1=+v^mQ' );
define( 'LOGGED_IN_KEY',    'MXUSaM9fZG]b+s`]7@D|n^8.Ct8~<thdU>Av0*a;6e2sT#^yi9~?a$`e+??@Wm+6' );
define( 'NONCE_KEY',        'QDXq,aK+?jiM6?/3e/uI_p2WgC|zL vTo_^ 94gKEqTyw$*8gd0C}AjYU]Y+n`P$' );
define( 'AUTH_SALT',        'RPO]Nt$D=XQ9hm8|_.H9oyX<@mhY+n86nMo0@Sc_[B=tG-+bMJKZA`Xd%?qz*{qi' );
define( 'SECURE_AUTH_SALT', 't90}=E,#ie[x1.q&)yp1is_EB^>[!2e);I+CZ.YCKR%@Ep,VCX%U2vz4[[?)Mw}f' );
define( 'LOGGED_IN_SALT',   'CXDd8`s8^,&@H?ui]z8Nr}O$hobl-(D#TFIF^dP*VH &=qAB9Fyi6SbGymQR2_Ng' );
define( 'NONCE_SALT',       'dzZL9zG-<C2M;[o|d7;#XjJevF%NZb]Wj$mH>AA7UEgCC/|i;)t}+x&#,^p^dZ!%' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
