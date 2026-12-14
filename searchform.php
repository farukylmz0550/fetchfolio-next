<?php
/**
 * Search form in terminal style.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-form-label">
		<span class="prompt" aria-hidden="true">$</span>
		<span class="visually-hidden"><?php esc_html_e( 'Search for:', 'fetchfolio-next' ); ?></span>
		<span class="cmd" aria-hidden="true">grep</span>
		<input type="search" class="search-field" placeholder="<?php esc_attr_e( 'search…', 'fetchfolio-next' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</label>
	<button type="submit" class="search-submit"><?php esc_html_e( 'run', 'fetchfolio-next' ); ?></button>
</form>
