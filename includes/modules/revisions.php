<?php
namespace Polycode\WPEssentials;

defined( 'ABSPATH' ) || exit;

add_filter( 'wp_revisions_to_keep', static function ( int $number ): int {
    return $number < 0 ? 10 : min( 10, $number );
} );
