<?php
/**
 * Social sharing metadata: Open Graph and Twitter cards.
 *
 * Mirrors the meta description sources; tags are skipped when their
 * value does not exist, so nothing is invented.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output Open Graph and Twitter card metadata.
 *
 * Mirrors the meta description sources; the image is the featured image
 * on singular views, falling back to the site icon. Tags are skipped
 * when their value does not exist, so nothing is invented.
 *
 * @return void
 */
function ffn_social_meta(): void {
	if ( is_404() ) {
		return;
	}

	$title       = wp_get_document_title();
	$description = wp_trim_words( ffn_current_description(), 30, '…' );
	$url         = ffn_current_url();
	$image       = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = (string) get_the_post_thumbnail_url( null, 'large' );
	}
	if ( '' === $image ) {
		$image = (string) get_site_icon_url( 512 );
	}

	$tags = array(
		array( 'property', 'og:site_name', ffn_plain_text( (string) get_bloginfo( 'name' ) ) ),
		array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ),
		array( 'property', 'og:title', $title ),
		array( 'property', 'og:url', $url ),
		array( 'property', 'og:locale', str_replace( '-', '_', (string) get_bloginfo( 'language' ) ) ),
	);
	if ( '' !== $description ) {
		$tags[] = array( 'property', 'og:description', $description );
	}
	if ( '' !== $image ) {
		$tags[] = array( 'property', 'og:image', $image );
	}

	$tags[] = array( 'name', 'twitter:card', '' !== $image ? 'summary_large_image' : 'summary' );
	$tags[] = array( 'name', 'twitter:title', $title );
	if ( '' !== $description ) {
		$tags[] = array( 'name', 'twitter:description', $description );
	}
	if ( '' !== $image ) {
		$tags[] = array( 'name', 'twitter:image', $image );
	}

	foreach ( $tags as $tag ) {
		printf(
			'<meta %1$s="%2$s" content="%3$s">' . "\n",
			esc_attr( $tag[0] ),
			esc_attr( $tag[1] ),
			esc_attr( $tag[2] )
		);
	}
}
add_action( 'wp_head', 'ffn_social_meta', 2 );
