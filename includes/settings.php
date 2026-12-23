<?php
namespace Polycode\WPEssentials;

defined( 'ABSPATH' ) || exit;

final class Settings {
    public const OPTION = 'polycode_wpe_modules';

    public static function modules(): array {
        return [
            'ai-image' => [ __( 'AI image notice', 'wp-essentials' ), __( 'Mark individual media library images and display a notice above them.', 'wp-essentials' ) ],
            'duplicate' => [ __( 'Duplicate content', 'wp-essentials' ), __( 'Copy posts, pages and supported public content types as unpublished drafts.', 'wp-essentials' ) ],
            'comments' => [ __( 'Disable comments', 'wp-essentials' ), __( 'Disable comments and hide existing comments in standard templates; WooCommerce product reviews remain untouched.', 'wp-essentials' ) ],
            'classic-editor' => [ __( 'Classic editor', 'wp-essentials' ), __( 'Use the classic editor for posts and pages.', 'wp-essentials' ) ],
            'ids' => [ __( 'Show IDs', 'wp-essentials' ), __( 'Display IDs in post, page, custom post type and media lists.', 'wp-essentials' ) ],
            'revisions' => [ __( 'Limit revisions', 'wp-essentials' ), __( 'Retain at most ten revisions per post; older revisions can be removed by WordPress when saving.', 'wp-essentials' ) ],
            'pingbacks' => [ __( 'Disable pingbacks', 'wp-essentials' ), __( 'Disable pingbacks and trackbacks for content and remove XML-RPC pingback methods.', 'wp-essentials' ) ],
            'emojis' => [ __( 'Remove emoji scripts', 'wp-essentials' ), __( 'Remove WordPress emoji detection scripts and styles on the frontend.', 'wp-essentials' ) ],
        ];
    }

    public static function sanitize( $value ): array {
        if ( ! is_array( $value ) ) {
            return [];
        }
        return array_values( array_intersect( array_keys( self::modules() ), array_filter( $value, 'is_string' ) ) );
    }

    public static function enabled(): array {
        return self::sanitize( get_option( self::OPTION, [] ) );
    }

    public static function register(): void {
        add_action( 'admin_init', static function () {
            register_setting( 'polycode_wpe', self::OPTION, [
                'type' => 'array',
                'default' => [],
                'sanitize_callback' => [ self::class, 'sanitize' ],
            ] );
        } );
        add_action( 'admin_menu', static function () {
            add_options_page( 'WP Essentials', 'WP Essentials', 'manage_options', 'polycode-wpe', [ self::class, 'render' ] );
        } );
    }

    public static function render(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $enabled = self::enabled();
        ?>
        <div class="wrap">
            <h1>WP Essentials</h1>
            <p><?php esc_html_e( 'Enable only the utilities needed on this website.', 'wp-essentials' ); ?></p>
            <?php settings_errors(); ?>
            <form method="post" action="options.php">
                <?php settings_fields( 'polycode_wpe' ); ?>
                <input type="hidden" name="<?php echo esc_attr( self::OPTION ); ?>[]" value="">
                <table class="form-table" role="presentation">
                    <?php foreach ( self::modules() as $key => $module ) : ?>
                        <tr>
                            <th scope="row"><label for="polycode-wpe-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $module[0] ); ?></label></th>
                            <td>
                                <label><input id="polycode-wpe-<?php echo esc_attr( $key ); ?>" type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $enabled, true ) ); ?>>
                                <?php echo esc_html( $module[1] ); ?></label>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
