<?php
namespace Polycode\WPEssentials\AIImage;

defined( 'ABSPATH' ) || exit;

const META_KEY = '_polycode_wpe_ai_notice';

add_filter( 'attachment_fields_to_edit', static function ( array $fields, \WP_Post $post ): array {
    if ( ! wp_attachment_is_image( $post->ID ) ) {
        return $fields;
    }
    $name = 'attachments[' . $post->ID . '][polycode_wpe_ai_notice]';
    $fields['polycode_wpe_ai_notice'] = [
        'label' => ( 'de' === substr( determine_locale(), 0, 2 ) ? 'KI-Hinweis' : __( 'AI notice', 'wp-essentials' ) ),
        'input' => 'html',
        'html' => sprintf(
            '<input type="hidden" name="%1$s" value="0"><label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label>',
            esc_attr( $name ),
            checked( get_post_meta( $post->ID, META_KEY, true ), '1', false ),
            esc_html( 'de' === substr( determine_locale(), 0, 2 ) ? 'KI-Hinweis anzeigen' : __( 'Show AI image notice', 'wp-essentials' ) )
        ),
    ];
    return $fields;
}, 10, 2 );

add_filter( 'attachment_fields_to_save', static function ( array $post, array $attachment ): array {
    $id = (int) ( $post['ID'] ?? 0 );
    if ( ! $id || ! array_key_exists( 'polycode_wpe_ai_notice', $attachment ) ||
        ! current_user_can( 'edit_post', $id ) || ! wp_attachment_is_image( $id ) ) {
        return $post;
    }
    // Core attachment edit and compatibility AJAX handlers verify the request nonce.
    if ( '1' === $attachment['polycode_wpe_ai_notice'] ) {
        update_post_meta( $id, META_KEY, '1' );
    } elseif ( '0' === $attachment['polycode_wpe_ai_notice'] ) {
        delete_post_meta( $id, META_KEY );
    }
    return $post;
}, 10, 2 );

function label( int $id ): string {
    if ( ! $id || '1' !== get_post_meta( $id, META_KEY, true ) ) {
        return '';
    }
    $default = 'de' === substr( determine_locale(), 0, 2 )
        ? 'KI-generiertes Bild'
        : __( 'AI-generated image', 'wp-essentials' );
    return (string) apply_filters( 'polycode_wpe_ai_image_label', $default, $id );
}

function is_html_frontend(): bool {
    return ! is_admin() && ! is_feed() && ! wp_doing_ajax() &&
        ! ( defined( 'REST_REQUEST' ) && REST_REQUEST );
}

add_filter( 'wp_get_attachment_image_attributes', static function ( array $attributes, \WP_Post $attachment ): array {
    if ( is_html_frontend() && '' !== ( $notice = label( $attachment->ID ) ) ) {
        $attributes['data-polycode-wpe-ai-label'] = $notice;
    }
    return $attributes;
}, 10, 2 );

add_filter( 'wp_content_img_tag', static function ( string $html, string $context, int $id ): string {
    if ( ! is_html_frontend() || '' === ( $notice = label( $id ) ) ) {
        return $html;
    }
    $tag = new \WP_HTML_Tag_Processor( $html );
    if ( $tag->next_tag( [ 'tag_name' => 'IMG' ] ) ) {
        $tag->set_attribute( 'data-polycode-wpe-ai-label', $notice );
    }
    return $tag->get_updated_html();
}, 10, 3 );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! is_html_frontend() ) {
        return;
    }
    wp_enqueue_style( 'polycode-wpe-ai-image', plugins_url( 'assets/ai-image.css', WPE_FILE ), [], WPE_VERSION );
    wp_enqueue_script( 'polycode-wpe-ai-image', plugins_url( 'assets/ai-image.js', WPE_FILE ), [], WPE_VERSION, true );
} );
