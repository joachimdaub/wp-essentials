<?php
namespace Polycode\WPEssentials;

defined( 'ABSPATH' ) || exit;

function wpe_add_id_column( array $columns ): array {
    $columns['polycode_wpe_id'] = __( 'ID', 'wp-essentials' );
    return $columns;
}
function wpe_render_id_column( string $column, int $id ): void {
    if ( 'polycode_wpe_id' === $column ) {
        echo esc_html( (string) $id );
    }
}
add_action( 'admin_init', static function () {
    foreach ( get_post_types( [ 'show_ui' => true ] ) as $type ) {
        if ( 'attachment' === $type ) {
            continue;
        }
        add_filter( 'manage_' . $type . '_posts_columns', __NAMESPACE__ . '\\wpe_add_id_column' );
        add_action( 'manage_' . $type . '_posts_custom_column', __NAMESPACE__ . '\\wpe_render_id_column', 10, 2 );
    }
    add_filter( 'manage_media_columns', __NAMESPACE__ . '\\wpe_add_id_column' );
    add_action( 'manage_media_custom_column', __NAMESPACE__ . '\\wpe_render_id_column', 10, 2 );
} );
