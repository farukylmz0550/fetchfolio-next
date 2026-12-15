<?php
/**
 * License and third-party attributions page template (/licenses).
 *
 * Presentation only: all content comes from ffn_license_sections().
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ffn_license_sections = ffn_license_sections();
?>
<main class="terminal-body" id="main">
	<div class="terminal-prompt">
		<span class="prompt">$</span>
		<span class="cmd">cat licenses.md</span>
		<span class="cursor" aria-hidden="true"></span>
	</div>

	<article id="content" class="ff-content">
		<h1><?php esc_html_e( 'Technologies & Licenses', 'fetchfolio-next' ); ?></h1>
		<?php foreach ( $ffn_license_sections as $ffn_section ) : ?>
			<h2><?php echo esc_html( $ffn_section['title'] ); ?></h2>
			<?php echo $ffn_section['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- theme-authored, escaped at build. ?>
		<?php endforeach; ?>
	</article>

	<a class="back-link" href="<?php echo esc_url( ffn_home_url() ); ?>">&lt; cd ~</a>
</main>
<?php
get_footer();
