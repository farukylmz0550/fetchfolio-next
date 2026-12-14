<?php
/**
 * Theme footer: closes the terminal window.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</div><!-- .terminal-window -->
<section class="consent-banner" data-ffn-consent-banner role="region" aria-label="<?php esc_attr_e( 'Privacy preferences', 'fetchfolio-next' ); ?>" hidden>
	<div class="consent-copy">
		<strong><?php esc_html_e( 'Your privacy choices', 'fetchfolio-next' ); ?></strong>
		<p><?php esc_html_e( 'Choose your privacy preference. This notice will not appear again after you make a choice.', 'fetchfolio-next' ); ?></p>
	</div>
	<div class="consent-actions">
		<button type="button" class="consent-button consent-accept" data-ffn-consent="accept"><?php esc_html_e( 'Accept all', 'fetchfolio-next' ); ?></button>
		<button type="button" class="consent-button" data-ffn-consent="reject"><?php esc_html_e( 'Reject optional', 'fetchfolio-next' ); ?></button>
		<button type="button" class="consent-button" data-ffn-consent="necessary"><?php esc_html_e( 'Accept necessary only', 'fetchfolio-next' ); ?></button>
	</div>
</section>
<?php wp_footer(); ?>
</body>
</html>
