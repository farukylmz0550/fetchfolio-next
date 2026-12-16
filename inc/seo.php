<?php
/**
 * SEO: meta description, JSON-LD structured data, image alt defaults.
 *
 * Structured data only ever reflects real content — no invented names,
 * logos, or statistics (spec §6.2).
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output a meta description for the current view.
 *
 * Derived from real content: the post excerpt (or a trimmed opening of
 * the content), the homepage introduction, or the site tagline. Nothing
 * is invented; when no source exists, no tag is printed.
 *
 * @return void
 */
function ffn_meta_description(): void {
	if ( is_404() ) {
		return;
	}

	$description = '';
	if ( get_query_var( 'ffn_license' ) ) {
		$description = __( 'GNU GPL v3.0 license and third-party attributions for FetchFolio Next.', 'fetchfolio-next' );
	} elseif ( is_front_page() ) {
		$home        = ffn_get_option( 'home' );
		$description = ffn_plain_text( (string) ( $home['about_text'] ?? '' ) );
		if ( '' === $description ) {
			$description = ffn_plain_text( (string) get_bloginfo( 'description' ) );
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$description = trim( (string) $post->post_excerpt );
			if ( '' === $description ) {
				$description = wp_strip_all_tags( (string) $post->post_content );
			}
		}
	} else {
		$description = ffn_plain_text( (string) get_bloginfo( 'description' ) );
	}

	$description = ffn_plain_text( $description );
	if ( '' === $description ) {
		return;
	}

	printf(
		'<meta name="description" content="%s">' . "\n",
		esc_attr( wp_trim_words( $description, 30, '…' ) )
	);
}
add_action( 'wp_head', 'ffn_meta_description', 2 );

/**
 * Output JSON-LD structured data for the current view.
 *
 * - Homepage: WebSite
 * - Single post: BlogPosting (headline, dates, real author)
 * - Single page: WebPage
 *
 * @return void
 */
function ffn_structured_data(): void {
	$data = null;

	if ( is_front_page() ) {
		$data = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'WebSite',
			'url'         => ffn_home_url(),
			'name'        => ffn_plain_text( (string) get_bloginfo( 'name' ) ),
			'inLanguage'  => get_bloginfo( 'language' ),
		);
		$description = ffn_plain_text( (string) get_bloginfo( 'description' ) );
		if ( '' !== $description ) {
			$data['description'] = $description;
		}
	} elseif ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$permalink = (string) get_permalink( $post );
			$data      = array(
				'@context'         => 'https://schema.org',
				'@type'            => 'BlogPosting',
				'headline'         => ffn_plain_text( get_the_title( $post ) ),
				'url'              => $permalink,
				'mainEntityOfPage' => array(
					'@type' => 'WebPage',
					'@id'   => $permalink,
				),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => ffn_plain_text( get_the_author_meta( 'display_name', (int) $post->post_author ) ),
				),
				'inLanguage'       => get_bloginfo( 'language' ),
			);
			$excerpt = ffn_plain_text( (string) $post->post_excerpt );
			if ( '' !== $excerpt ) {
				$data['description'] = wp_trim_words( $excerpt, 30, '…' );
			}
		}
	} elseif ( get_query_var( 'ffn_license' ) ) {
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'WebPage',
			'name'       => __( 'Technologies & Licenses', 'fetchfolio-next' ),
			'url'        => home_url( '/licenses/' ),
			'inLanguage' => get_bloginfo( 'language' ),
		);
	} elseif ( is_singular( 'page' ) ) {
		$page = get_queried_object();
		if ( $page instanceof WP_Post ) {
			$data = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'WebPage',
				'name'       => ffn_plain_text( get_the_title( $page ) ),
				'url'        => (string) get_permalink( $page ),
				'inLanguage' => get_bloginfo( 'language' ),
			);
		}
	}

	if ( null === $data ) {
		return;
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT )
	);
}
add_action( 'wp_head', 'ffn_structured_data', 2 );

/**
 * Humanize an attachment filename into alt text.
 *
 * Splits on separators, drops numeric-only fragments, and requires at
 * least one word of four or more letters — otherwise the filename is
 * treated as meaningless (IMG_0042, DSCN1234) and nothing is generated.
 *
 * @param string $filename File name without extension.
 * @return string Alt text, or an empty string when meaningless.
 */
function ffn_image_alt_from_filename( string $filename ): string {
	$stem  = rawurldecode( $filename );
	$stem  = (string) preg_replace( '/[-_+.]+/', ' ', $stem );
	$words = preg_split( '/\s+/', trim( $stem ) );
	if ( ! is_array( $words ) ) {
		return '';
	}

	$kept       = array();
	$meaningful = false;
	foreach ( $words as $word ) {
		$word = trim( (string) preg_replace( '/\d+$/', '', $word ) );
		if ( '' === $word ) {
			continue;
		}
		$kept[] = $word;
		if ( preg_match( '/\p{L}{4,}/u', $word ) ) {
			$meaningful = true;
		}
	}

	if ( ! $meaningful ) {
		return '';
	}
	return ffn_plain_text( implode( ' ', $kept ) );
}

/**
 * Give freshly uploaded images alt text derived from their filename.
 *
 * Runs once, at upload: user-defined alt text (including a deliberately
 * empty one) is never touched afterwards, and this default is a plain
 * filename transformation — it is not image understanding.
 *
 * @param int $post_id Attachment ID.
 * @return void
 */
function ffn_default_image_alt( int $post_id ): void {
	if ( 'attachment' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( '' !== trim( (string) get_post_meta( $post_id, '_wp_attachment_image_alt', true ) ) ) {
		return;
	}

	$file   = get_attached_file( $post_id );
	$stem   = $file ? (string) pathinfo( $file, PATHINFO_FILENAME ) : '';
	$alt    = ffn_image_alt_from_filename( $stem );
	if ( '' === $alt ) {
		$alt = __( 'Image', 'fetchfolio-next' );
	}
	update_post_meta( $post_id, '_wp_attachment_image_alt', $alt );
}
add_action( 'add_attachment', 'ffn_default_image_alt' );
