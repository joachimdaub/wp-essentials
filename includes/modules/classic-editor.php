<?php
namespace Polycode\WPEssentials;

defined( 'ABSPATH' ) || exit;

add_filter( 'use_block_editor_for_post_type', static function ( bool $use, string $type ): bool {
    return in_array( $type, [ 'post', 'page' ], true ) ? false : $use;
}, 10, 2 );
