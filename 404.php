<?php
/**
 * 404 template.
 *
 * @package fetchfolio-next
 */

get_header();
?>
<main class="terminal-body" id="main">
	<div class="terminal-prompt">
		<span class="prompt">$</span>
		<span class="cmd">cat 404.md</span>
		<span class="cursor" aria-hidden="true"></span>
	</div>

	<article class="ff-content">
		<h1><?php esc_html_e( 'File not found', 'fetchfolio-next' ); ?></h1>
		<p>
			<span class="error-prefix">cat:</span>
			<?php echo esc_html( wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ) ); ?>:
			<?php esc_html_e( 'No such file or directory.', 'fetchfolio-next' ); ?>
		</p>
		<?php get_search_form(); ?>
	</article>

	<a class="back-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">&lt; cd ~</a>
</main>
<?php get_footer(); ?>
