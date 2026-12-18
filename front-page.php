<?php
/**
 * Homepage: neofetch-style terminal screen.
 *
 * All content comes from theme settings (Appearance -> FetchFolio Next).
 *
 * @package fetchfolio-next
 */

get_header();

$ffn_home        = ffn_get_option( 'home' );
$ffn_ascii_right = 'right' === ( $ffn_home['ascii_position'] ?? 'left' );
?>
<main class="terminal-body<?php echo $ffn_ascii_right ? ' ascii-right' : ''; ?>" id="main">
	<?php ffn_render_ascii_art(); ?>

	<div class="fetch-info">
		<h1 class="fetch-title">
			<span class="user-host"><?php echo esc_html( ffn_get_option( 'identity' )['user'] ?? 'fetch' ); ?></span>@<span class="user-host"><?php echo esc_html( ffn_get_option( 'identity' )['host'] ?? 'folio' ); ?></span>
		</h1>
		<div class="separator" aria-hidden="true">-------------------------------------</div>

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
