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

		<nav class="section-nav" aria-label="<?php esc_attr_e( 'Sections', 'fetchfolio-next' ); ?>">
			<?php
			$ffn_pages = get_pages(
				array(
					'sort_column' => 'menu_order,post_title',
					'exclude'     => array(
					(int) get_option( 'page_for_posts' ),
					(int) get_option( 'page_on_front' ),
				),
				)
			);
			foreach ( $ffn_pages as $ffn_page ) {
				if ( 'privacy-policy' === $ffn_page->post_name ) {
					continue;
				}
				printf(
					'<a class="nav-row" href="%1$s"><span class="key">%2$s:</span><span class="value">%3$s</span></a>',
					esc_url( get_permalink( $ffn_page ) ),
					esc_html( get_the_title( $ffn_page ) ),
					esc_html( wp_trim_words( wp_strip_all_tags( $ffn_page->post_content ), 7, '…' ) )
				);
			}
			$ffn_posts_page = (int) get_option( 'page_for_posts' );
			if ( $ffn_posts_page ) {
				printf(
					'<a class="nav-row" href="%1$s"><span class="key">%2$s:</span><span class="value">%3$s</span></a>',
					esc_url( get_permalink( $ffn_posts_page ) ),
					esc_html__( 'Blog', 'fetchfolio-next' ),
					esc_html__( 'Notes, guides & updates', 'fetchfolio-next' )
				);
			}
			?>
		</nav>

		<?php ffn_render_social_links(); ?>
	</div>
</main>
<?php get_footer(); ?>
