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
define( 'DB_NAME', 'portfolio' );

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
define( 'AUTH_KEY',         '/GT8uZaQ>Dw$$=#kIj.a[P+@I@<X#ScO18z8x[%gj_i)c 01SS?OK|I_T*}8wh*Q' );
define( 'SECURE_AUTH_KEY',  '?S|_Ig=Oy8e7c`D7*r$vZQ^7SWjBAcqHxHWmU#+`bzgAk=$T=J?~y&d,F=g9`RGm' );
define( 'LOGGED_IN_KEY',    'f<KR>.bhwk9n)luN3tbB^U!fBOph8F..idB%^CzMnh/Yb cs<X{C7Tc?iKYha<%8' );
define( 'NONCE_KEY',        'EfF8R-m|v[9oV-rn)lG4?vRpYhPQFLs|v<p}XrVsd[4Y&h0^NF]*KZPn6) mun)P' );
define( 'AUTH_SALT',        '*|,VkDo5,*;G&2C~!_4Ps|9>^;?KFcqpPhKM@i5;bk<pfkjO^2:p9|%>t;7?83tr' );
define( 'SECURE_AUTH_SALT', ')4UlDF!9q.xQ,WCpC;?SGJ7<u<[2yb|SWZx>4pgGe4kGITaxYt}72#?Xh=ru,_g@' );
define( 'LOGGED_IN_SALT',   '7`@8 xd_dLEu#Yy8sJuLQ<0h@Dwl_l8,FXr]>AgefmYhJaCvij0/x$?DWP*TfQ#X' );
define( 'NONCE_SALT',       'cE7d};{FIGHZ9Z7hheJ$2C;tlD~`Y[]qgk6Zr+Wlj>)=l0vaMu0b]3O34qKS4C5m' );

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
$table_prefix = 'wp_portfolio';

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
