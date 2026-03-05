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
define( 'AUTH_KEY',         'E$CnD0^]xiH$l~>i}-fvb!9|-hF1=.z0^Ep/VgU(8[BX`w]k[K4C<tL/0u-O57pH' );
define( 'SECURE_AUTH_KEY',  'dV?e( tJn>-/5t7f?7wM#E$mQlL Xm853cBS`bZQIzW_&XL_lp}VTrSs>?z]W`KU' );
define( 'LOGGED_IN_KEY',    'v`b8RR&=40Zb@@f#;{65xD)W/+W^kht=<]9Am(zI9%u5/kn=FL1/q$zQEg2EAu6)' );
define( 'NONCE_KEY',        '$.}s`[,5&M]P{CG7!*U2%S-P.Q?x(BO0TYsJK/0(+W~O@L21VNo:l%;`2TiDZ2c@' );
define( 'AUTH_SALT',        'hI[r!}Dz{HCA=Z(J2bf^_Dg$uspx;=k<8{Kc!k{D`sdb*N);EHXy}a7_Tq+[0v K' );
define( 'SECURE_AUTH_SALT', '|I<:UkE%QS<,6weApfJr1oWqw/`CO7ch@3*|i;Z%28_`TDkY_C#hDzR@0<U`$~fw' );
define( 'LOGGED_IN_SALT',   'Sf~%_YONa:VvwSOm@x3f=NljXy&yE^SIg|?>-9Dx5h+k2;/9M,6kr%bO#qDwT=0P' );
define( 'NONCE_SALT',       'HRdmsNy6-]ek%nB=/ihCQ4vTJB?/~rK6m|Tp3`8uC1^gLY2wS#D(fHi`zB{Y%@5N' );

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
