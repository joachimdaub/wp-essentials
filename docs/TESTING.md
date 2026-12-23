# Testing 0.1.0

Test on a disposable WordPress site before using the plugin in production.

- Activate: no modules enabled; frontend unchanged.
- Enable/disable each module separately; save all modules unchecked; verify persistence.
- AI notice: open media attachment details, check and save, reopen, uncheck and save. Test a classic editor image, block image, featured image, linked image, gallery and picture markup. Confirm notice is above/right, alt text and responsive attributes unchanged, no duplicated notices, no notice on unmarked images. Check German locale. Test Enfold/GREYD separately.
- Duplicate: clone a post/page/CPT with metadata, thumbnail, terms and serialized values; verify draft, original unchanged. Test invalid nonce, users without edit/create permissions. Test Enfold, GREYD, ACF and WPML separately; translation relationships must not be copied.
- Comments: verify new submission is closed for posts/pages, existing data remains, WooCommerce reviews unchanged. Existing comments are not made private by this module.
- Classic editor: posts/pages only; custom types remain unchanged.
- IDs: list views and media list display IDs.
- Revisions: test default unlimited and existing lower limits; test on disposable content because WordPress may prune revisions.
- Pingbacks: verify closed pings and absent XML-RPC pingback methods. This does not disable all XML-RPC.
- Emoji: check normal frontend assets and rendering of Unicode emoji.
- Switch off modules and verify their hooks no longer run on next request.

Automated syntax checks are not a substitute for WordPress integration tests.
