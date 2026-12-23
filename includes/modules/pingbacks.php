<?php
namespace Polycode\WPEssentials;

defined( 'ABSPATH' ) || exit;

add_filter( 'pings_open', '__return_false', 100 );
add_filter( 'xmlrpc_methods', static function ( array $methods ): array {
    unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
    return $methods;
} );
add_action( 'pre_ping', static function ( array &$links ): void {
    $links = [];
} );
