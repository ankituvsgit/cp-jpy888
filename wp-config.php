<?php
define( 'WP_CACHE', true );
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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'jpy8_jpy888_com' );

/** Database username */
define( 'DB_USER', 'jpy8_jpy888_com' );

/** Database password */
define( 'DB_PASSWORD', 'Fjld##aahvAi#ud%' );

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
define( 'AUTH_KEY',         'pk2RQ1m$4w2tK2~{w490X3 Xa5PnqCW%g`_!^rx:ie?uiz0Y[j5@.>59:$Sz)6iO' );
define( 'SECURE_AUTH_KEY',  'a!RD9A#e=9_G,9k#t_3S&n_ olS,<%ylr(Na`Q{6({G0/I14EjOc]Zqd#ZO+w/B$' );
define( 'LOGGED_IN_KEY',    '0nQpF[zFPhfTqW%*ZM!S};fEdM^hFZbxc&jvch)p9)!m@S`g|-R)C2!#A3Nv7rwF' );
define( 'NONCE_KEY',        'oF+;uf-isxue:3(hSo*3%IzQEc0#@Y?Dw},x:<P@G9Xy<rg$*i/+M(3WZLA%VgS]' );
define( 'AUTH_SALT',        '28XapWwh6{3I64K~Z7<W7A*j;|Odup4zec^^d+Tam]c;_!M_DaI{/%=FR<,-NCUQ' );
define( 'SECURE_AUTH_SALT', 'ibOYjR2 sBDzJDJ7+D,0 }1*f{BArj}F.>?%[fqIW<;f[!y$4I;BEnw;H::pu:It' );
define( 'LOGGED_IN_SALT',   'FNtI{&?>jLPymTzy_:y9,lI:JZe$V1Z:tAjVL5)eEl^Q( D-4~: xSK?YjiHGW,U' );
define( 'NONCE_SALT',       'F(3dF,)*aIoUFY>x;^v}j?w#ePh>e@fL?XGV~py2s(0LPIkCDn3yv*E0XQNXdAdc' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

define( 'WP_HOME', 'https://jpy888.com' );
define( 'WP_SITEURL', 'https://jpy888.com' );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
