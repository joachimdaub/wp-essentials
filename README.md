# WP Essentials

A lightweight, modular WordPress utility plugin by Polycode. Version **0.1.0** is an initial development preview, not a production release.

## Requirements

- WordPress 6.2 or newer
- PHP 8.2 or newer
- No external runtime dependencies or services

## Modules

All modules are disabled initially. Enable individual modules under **Settings → WP Essentials**.

| Module | Purpose |
| --- | --- |
| AI image notice | Per-attachment checkbox; visible label above/right of the image |
| Duplicate content | Copy posts, pages and public custom post types as drafts |
| Disable comments | Close comments and pings on public content, hide existing comments in standard templates |
| Classic editor | Select classic editing for posts and pages |
| Show IDs | Add IDs to admin content and media tables |
| Limit revisions | Keep at most ten revisions, respecting existing lower limits |
| Disable pingbacks | Close pings, prevent outgoing pingback links and remove XML-RPC pingback methods |
| Remove emoji scripts | Remove frontend WordPress emoji detection scripts and styles |

### AI image notice

Activate the module, open an image in the media library and select **KI-Hinweis anzeigen** (German locale) or **Show AI image notice**. The notice is saved as attachment metadata. Standard WordPress image APIs and content image filters mark the image; a small frontend script places the textual notice above it on the right, without altering the media file or alt text. Uncheck to remove the notice. Purge page caches after a change if applicable.

The default text is "KI-generiertes Bild" in German and "AI-generated image" in other locales. The notice requires JavaScript. Theme-specific galleries, raw external images, CSS backgrounds and custom markup without an attachment ID are not guaranteed to be covered. Test actual theme layouts; this is not a universal or legally validated AI-disclosure system.

Developers can customize the text via the `polycode_wpe_ai_image_label` filter (label, attachment ID).

### Duplication and comments

Duplicates are unpublished drafts, not translation copies. The original remains untouched. WooCommerce products and orders are excluded from duplication. Access-restricted metadata is skipped for non-admin users; WPML, ACF and page builders require integration testing. Developers can adjust excluded metadata via `polycode_wpe_duplicate_excluded_meta` and react to copies with `polycode_wpe_duplicated_post`.

The comment module leaves WooCommerce product reviews untouched, does not delete comments and does not guarantee their confidentiality through APIs or custom queries. The WordPress revision limit can cause old revisions to be pruned on later saves.

## Installation for development

Clone or download the repository into `wp-content/plugins/wp-essentials`, activate it, and enable the desired modules. Do not run overlapping third-party plugins and the equivalent module simultaneously without checking compatibility.

The plugin does not yet include a remote updater or packaged release ZIP. The GitHub workflow checks PHP and JavaScript syntax; real WordPress integration tests are tracked in [docs/TESTING.md](docs/TESTING.md).

## License

GPL-2.0-or-later.
