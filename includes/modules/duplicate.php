<?php
namespace Polycode\WPEssentials\Duplicate;

defined( 'ABSPATH' ) || exit;

function allowed( \WP_Post $post ): bool {
    $type = get_post_type_object( $post->post_type );
    $public = $type && $type->public && $type->show_ui &&
        ! in_array( $post->post_type, [ 'attachment', 'product', 'shop_order', 'shop_order_refund' ], true );
    return $public && ! in_array( $post->post_status, [ 'trash', 'auto-draft', 'inherit' ], true ) &&
        current_user_can( 'edit_post', $post->ID ) && current_user_can( $type->cap->create_posts );
}

function row_action( array $actions, \WP_Post $post ): array {
    if ( allowed( $post ) ) {
        $url = wp_nonce_url( add_query_arg( [
            'action' => 'polycode_wpe_duplicate',
            'post' => $post->ID,
        ], admin_url( 'admin-post.php' ) ), 'polycode_wpe_duplicate_' . $post->ID );
        $actions['polycode_wpe_duplicate'] = '<a href="' . esc_url( $url ) . '">' .
            esc_html__( 'Duplicate as draft', 'wp-essentials' ) . '</a>';
    }
    return $actions;
}
add_filter( 'post_row_actions', __NAMESPACE__ . '\\row_action', 10, 2 );
add_filter( 'page_row_actions', __NAMESPACE__ . '\\row_action', 10, 2 );

function copy( \WP_Post $source ) {
    if ( ! allowed( $source ) ) {
        return new \WP_Error( 'wpe_forbidden', __( 'You cannot duplicate this content.', 'wp-essentials' ) );
    }
    $id = wp_insert_post( wp_slash( [
        'post_type' => $source->post_type,
        'post_status' => 'draft',
        'post_title' => sprintf( __( '%s (copy)', 'wp-essentials' ), $source->post_title ),
        'post_content' => $source->post_content,
        'post_excerpt' => $source->post_excerpt,
        'post_author' => get_current_user_id(),
        'post_parent' => $source->post_parent,
        'menu_order' => $source->menu_order,
        'post_password' => $source->post_password,
        'comment_status' => $source->comment_status,
        'ping_status' => $source->ping_status,
    ] ), true );
    if ( is_wp_error( $id ) || ! $id ) {
        return $id ?: new \WP_Error( 'wpe_insert', __( 'Could not create draft.', 'wp-essentials' ) );
    }

    $skip = [
        '_edit_lock', '_edit_last', '_wp_old_slug', '_wp_old_date', '_wp_trash_meta_status',
        '_wp_trash_meta_time', '_wp_desired_post_slug', '_icl_lang_duplicate_of',
    ];
    $skip = (array) apply_filters( 'polycode_wpe_duplicate_excluded_meta', $skip, $source );
    foreach ( get_post_meta( $source->ID ) as $key => $values ) {
        if ( in_array( $key, $skip, true ) ) {
            continue;
        }
        // Avoid propagating access-restricted plugin metadata for non-admin users.
        if ( ! current_user_can( 'manage_options' ) &&
            ! in_array( $key, [ '_thumbnail_id', '_wp_page_template' ], true ) &&
            ! current_user_can( 'edit_post_meta', $source->ID, $key ) ) {
            continue;
        }
        foreach ( $values as $value ) {
            add_post_meta( $id, $key, wp_slash( maybe_unserialize( $value ) ) );
        }
    }
    foreach ( get_object_taxonomies( $source->post_type, 'objects' ) as $taxonomy ) {
        if ( in_array( $taxonomy->name, [ 'language', 'post_translations' ], true ) ||
            ! current_user_can( $taxonomy->cap->assign_terms ) ) {
            continue;
        }
        $terms = wp_get_object_terms( $source->ID, $taxonomy->name, [ 'fields' => 'ids' ] );
        if ( ! is_wp_error( $terms ) ) {
            wp_set_object_terms( $id, array_map( 'intval', $terms ), $taxonomy->name );
        }
    }
    do_action( 'polycode_wpe_duplicated_post', $id, $source );
    return $id;
}

add_action( 'admin_post_polycode_wpe_duplicate', static function () {
    $id = isset( $_GET['post'] ) && is_scalar( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    check_admin_referer( 'polycode_wpe_duplicate_' . $id );
    $source = get_post( $id );
    if ( ! $source || ! allowed( $source ) ) {
        wp_die( esc_html__( 'You cannot duplicate this content.', 'wp-essentials' ), '', [ 'response' => 403 ] );
    }
    $copy = copy( $source );
    if ( is_wp_error( $copy ) ) {
        wp_die( esc_html( $copy->get_error_message() ), '', [ 'response' => 500 ] );
    }
    wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $copy ) );
    exit;
} );
