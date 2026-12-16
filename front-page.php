<?php
/**
 * Homepage: neofetch-style profile screen.
 *
 * All content comes from theme settings (Appearance -> FetchFolio Next).
 *
 * @package fetchfolio-next
 */

get_header();
?>
<main class="terminal-body" id="main">
	<?php ffn_render_ascii_art(); ?>

	<div class="fetch-info">
		<h1 class="fetch-title">
			<span class="user-host"><?php echo esc_html( ffn_get_option( 'identity' )['user'] ?? 'fetch' ); ?></span>@<span class="user-host"><?php echo esc_html( ffn_get_option( 'identity' )['host'] ?? 'folio' ); ?></span>
		</h1>
		<div class="separator" aria-hidden="true">-------------------------------------</div>

		<?php ffn_render_profile_fields(); ?>

		<nav class="section-nav" aria-label="<?php esc_attr_e( 'Sections', 'fetchfolio-next' ); ?>">
			<?php
			foreach ( ffn_home_nav_items() as $ffn_item ) {
				printf(
					'<a class="nav-row" href="%1$s"><span class="key">%2$s:</span><span class="value">%3$s</span></a>',
					esc_url( get_permalink( $ffn_item['page'] ) ),
					esc_html( $ffn_item['title'] ),
					esc_html( $ffn_item['excerpt'] )
				);
			}
			?>
		</nav>

		<?php ffn_render_about(); ?>

		<?php ffn_render_social_links(); ?>
	</div>
</main>
<?php get_footer(); ?>
