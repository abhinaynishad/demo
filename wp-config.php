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
define( 'DB_NAME', 'wordpress_db' );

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
define( 'AUTH_KEY',         '=TJ3F6J{cQ$/5)uiy4hsO_?add|4>Tf/.^~* m,oUtU6K,|YbR1u#M|xS$DfxM] ' );
define( 'SECURE_AUTH_KEY',  ';OtI@xGzdPDm#>A}T@7on@da(;.%<k [m;+H5+PGu:3)hADG l. D-WZz,itk]=v' );
define( 'LOGGED_IN_KEY',    '5J|rR_|b>ZDGKs8Kbb3q@ o|?@>;1+!f!|{ymwdl-I!z$^V90VmGK>N}UQW0&7PQ' );
define( 'NONCE_KEY',        ']1]|C k$}bT?3~x30Q!4>>6Ah#pe1[9KR|*,CbPJ!@bVY!dZrsWr4/6u-{|fZlDE' );
define( 'AUTH_SALT',        'q|KS5LuJxN|*t&R}.^,Y#`%h;MaBc&3>h_e&vR7G}X{fEKTe}Kq%j{P[f-uV>hf-' );
define( 'SECURE_AUTH_SALT', 'vS{i~BW ~%]4]ljVL9s)+T;_=k}#i^CYZo2toh?pr@!EU,^j^P3FgiT$rqQqUTcb' );
define( 'LOGGED_IN_SALT',   '{ONcfUK#*a;r~H,djf7Ixc?[tPHbB`@H{;aZN*tBJ# S]k}Ol&B6sI$GWEzx>VEw' );
define( 'NONCE_SALT',       ']M#$aJ6Gt8e?1xgqf!jK-@ll_64VmX:rG1PsnknoGC`YNYw_9R$m@-VBc7cT%bCw' );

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
