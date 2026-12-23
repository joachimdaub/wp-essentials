<?php
namespace Polycode\WPEssentials;

defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
    if ( is_admin() ) {
        return;
    }
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
} );
