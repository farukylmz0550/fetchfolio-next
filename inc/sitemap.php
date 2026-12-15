<?php
/**
 * Theme sitemap at /sitemap.xml.
 *
 * WordPress's built-in sitemap is disabled (wp_sitemaps_enabled) so the
 * two can never conflict. The theme lists the homepage, published pages
 * and posts, and the public category, tag, author, and date archives.
 * Drafts, private content, and administration pages are excluded by
 * construction: only published content and archives derived from it are
 * queried.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Disable the core sitemap (and its rewrite rules and robots entry).
 *
 * @return void
 */
function ffn_disable_core_sitemap(): void {
	add_filter( 'wp_sitemaps_enabled', '__return_false' );
}
ffn_disable_core_sitemap();

/**
 * Register the sitemap query var.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_sitemap_query_vars( array $vars ): array {
	$vars[] = 'ffn_sitemap';
	return $vars;
}
add_filter( 'query_vars', 'ffn_sitemap_query_vars' );

/**
 * Serve /sitemap.xml.
 *
 * @return void
 */
function ffn_serve_sitemap(): void {
	if ( ! get_query_var( 'ffn_sitemap' ) ) {
		return;
	}

	$entries = array();
	$add     = static function ( string $loc, string $lastmod = '' ) use ( &$entries ): void {
		$entries[] = array(
			'loc'     => $loc,
			'lastmod' => $lastmod,
		);
	};

	// Homepage (the canonical /home address).
	$front_id = (int) get_option( 'page_on_front' );
	$add( ffn_home_url(), $front_id ? get_the_modified_date( 'c', $front_id ) : '' );

	// Theme-owned license page (public, but not a WP page).
	$add( home_url( '/licenses/' ) );

	// Published pages (front page already covered above).
	foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $page ) {
		if ( (int) $page->ID === $front_id ) {
			continue;
		}
		$add( get_permalink( $page ), get_the_modified_date( 'c', $page ) );
	}

	// Published posts.
	$posts = get_posts(
		array(
			'numberposts' => -1,
			'orderby'     => 'date',
			'order'       => 'DESC',
		)
	);
	foreach ( $posts as $post ) {
		$add( get_permalink( $post ), get_the_modified_date( 'c', $post ) );
	}

	// Public term archives (only terms that actually have content).
	foreach ( get_categories( array( 'hide_empty' => true ) ) as $category ) {
		$add( get_category_link( $category ) );
	}
	foreach ( get_tags( array( 'hide_empty' => true ) ) as $tag ) {
		$add( get_tag_link( $tag ) );
	}

	// Public author archives (authors of published content only).
	foreach ( ffn_published_author_ids() as $author_id ) {
		$add( get_author_posts_url( $author_id ) );
	}

	// Public date archives, derived from published posts.
	$years  = array();
	$months = array();
	foreach ( $posts as $post ) {
		$year  = (int) get_the_date( 'Y', $post );
		$month = (int) get_the_date( 'n', $post );
		$years[ $year ]       = $year;
		$months[ "$year-$month" ] = array(
			'year'  => $year,
			'month' => $month,
		);
	}
	ksort( $years );
	ksort( $months );
	foreach ( $years as $year ) {
		$add( get_year_link( $year ) );
	}
	foreach ( $months as $month ) {
		$add( get_month_link( $month['year'], $month['month'] ) );
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: application/xml; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );

	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
	foreach ( $entries as $entry ) {
		echo "\t<url>\n";
		echo "\t\t<loc>" . esc_url( $entry['loc'] ) . "</loc>\n";
		if ( '' !== $entry['lastmod'] ) {
			echo "\t\t<lastmod>" . esc_html( $entry['lastmod'] ) . "</lastmod>\n";
		}
		echo "\t</url>\n";
	}
	echo "</urlset>\n";
	exit; // phpcs:ignore WordPress.Security.EscapeOutput -- XML sitemap output.
}
add_action( 'template_redirect', 'ffn_serve_sitemap', 0 );
