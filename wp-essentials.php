<?php
/**
 * Plugin Name: WP Essentials
 * Description: Lightweight, opt-in WordPress utilities.
 * Version: 0.1.0
 * Requires at least: 6.2
 * Requires PHP: 8.2
 * Author: Polycode
 * License: GPL-2.0-or-later
 * Update URI: https://github.com/joachimdaub/wp-essentials
 * Text Domain: wp-essentials
 */

defined( 'ABSPATH' ) || exit;

define( 'WPE_VERSION', '0.1.0' );
define( 'WPE_FILE', __FILE__ );

require_once __DIR__ . '/includes/settings.php';

add_action( 'plugins_loaded', static function () {
    $enabled = \Polycode\WPEssentials\Settings::enabled();
    foreach ( array_keys( \Polycode\WPEssentials\Settings::modules() ) as $module ) {
        if ( in_array( $module, $enabled, true ) ) {
            require_once __DIR__ . '/includes/modules/' . $module . '.php';
        }
    }
    if ( is_admin() ) {
        \Polycode\WPEssentials\Settings::register();
    }
} );
