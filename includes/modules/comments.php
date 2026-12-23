<?php
namespace Polycode\WPEssentials\Comments;

defined( 'ABSPATH' ) || exit;

function disabled_type( string $type ): bool {
    return '' !== $type && 'product' !== $type &&
        ( 'attachment' === $type || is_post_type_viewable( $type ) );
}

add_action( 'init', static function () {
    foreach ( get_post_types() as $type ) {
        if ( disabled_type( $type ) ) {
            remove_post_type_support( $type, 'comments' );
            remove_post_type_support( $type, 'trackbacks' );
        }
    }
}, 100 );

function closed( bool $open, int $id ): bool {
    return disabled_type( (string) get_post_type( $id ) ) ? false : $open;
}
add_filter( 'comments_open', __NAMESPACE__ . '\\closed', 100, 2 );
add_filter( 'pings_open', __NAMESPACE__ . '\\closed', 100, 2 );
add_filter( 'comments_array', static function ( array $comments, int $id ): array {
    return disabled_type( (string) get_post_type( $id ) ) ? [] : $comments;
}, 100, 2 );
add_filter( 'get_comments_number', static function ( $count, int $id ) {
    return ! is_admin() && disabled_type( (string) get_post_type( $id ) ) ? 0 : $count;
}, 100, 2 );
