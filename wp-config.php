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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '?2&~au0oGaWnz,s+z@ED5=q=FvvWsczjP:E##y?h<UhRT&Nvmo9^UF,^Xmw^fY!4' );
define( 'SECURE_AUTH_KEY',  'n+uei9hS6Lo_+jc-#Fi/ u<GbZql1.-[y!n+0]%*#!2H.<|^X5FCLoA)#b1^JB$0' );
define( 'LOGGED_IN_KEY',    'ri`54G1o?lt<:e #2Fi2@N:zRT@PMhHoRHGpl-r4(5+*>A{L#S$TpB]E$.#LqZ%H' );
define( 'NONCE_KEY',        'Hq8:TeAYHi$[<sJ1&|u;6=5k#T8jO}R(6DctP!&mBgr1uw]G`6y[2+WzM]}_J:]x' );
define( 'AUTH_SALT',        'x-K/H89RBf z!/_fLJ@I[)LU@bBKz5MB=ZYbgAB,91jaqwW>INeutp?+3)HrBJ|R' );
define( 'SECURE_AUTH_SALT', '}M!gmmm)MmhI&<;*$O0cO: i$w2.[ENS$f+,sFvt8#r3]<yHXl*iB#2z&=/>(qax' );
define( 'LOGGED_IN_SALT',   '$/3AATI5C6)uj{}UWVac{|7)v4e6A3zxy13fJ/R,:QTc~8rR*-B}HO<}*@~I|v]1' );
define( 'NONCE_SALT',       'y>r#eY!|6g&o?tt~~XmCQQ)M-pzQZ~PNh8UNa8&eFv0X*Np[!V |7X@m%m$o&1)J' );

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
