<?php
/**
 * Template tags and small shared helpers used by templates and by the
 * generated outputs (Markdown, llms.txt, sitemap).
 *
 * Presentation helpers only; no business logic.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalize a text fragment for plain-text outputs (Markdown, meta tags).
 *
 * Strips tags, decodes HTML entities, and collapses whitespace.
 *
 * @param string $text Raw text, possibly with tags/entities.
 * @return string
 */
function ffn_plain_text( string $text ): string {
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * Terminal path shown in the window title bar.
 *
 * @return string
 */
function ffn_terminal_path(): string {
	if ( get_query_var( 'ffn_license' ) ) {
		return '~/licenses';
	}
	if ( is_front_page() ) {
		return '~/';
	}
	if ( is_home() || is_archive() ) {
		return '~/blog';
	}
	if ( is_singular( 'post' ) ) {
		return '~/blog/' . get_post_field( 'post_name', get_queried_object_id() );
	}
	if ( is_404() ) {
		return '~/404';
	}
	if ( is_page() ) {
		return '~/' . get_post_field( 'post_name', get_queried_object_id() );
	}
	return '~/';
}

/**
 * Visible profile fields in stored order.
 *
 * @return array<int, array{label: string, value: string}>
 */
function ffn_profile_fields(): array {
	$fields = ffn_get_option( 'profile' );
	if ( ! is_array( $fields ) ) {
		return array();
	}

	$visible = array();
	foreach ( $fields as $field ) {
		if ( ! is_array( $field ) ) {
			continue;
		}
		if ( array_key_exists( 'visible', $field ) && ! $field['visible'] ) {
			continue;
		}
		$label = isset( $field['label'] ) ? (string) $field['label'] : '';
		$value = isset( $field['value'] ) ? (string) $field['value'] : '';
		if ( '' === $label && '' === $value ) {
			continue;
		}
		$visible[] = array(
			'label' => $label,
			'value' => $value,
		);
	}

	return $visible;
}

/**
 * Visible social links as clickable text labels, e.g. [gh], [yt].
 *
 * @return array<int, array{label: string, url: string}>
 */
function ffn_social_links(): array {
	$links = ffn_get_option( 'social' );
	if ( ! is_array( $links ) ) {
		return array();
	}

	$visible = array();
	foreach ( $links as $link ) {
		if ( ! is_array( $link ) ) {
			continue;
		}
		if ( array_key_exists( 'visible', $link ) && ! $link['visible'] ) {
			continue;
		}
		$label = isset( $link['label'] ) ? trim( (string) $link['label'] ) : '';
		$url   = isset( $link['url'] ) ? trim( (string) $link['url'] ) : '';
		if ( '' === $label || '' === $url ) {
			continue;
		}
		if ( ! preg_match( '~^https?://~i', $url ) ) {
			$url = 'https://' . $url;
		}
		$visible[] = array(
			'label' => $label,
			'url'   => $url,
		);
	}

	return $visible;
}

/**
 * Homepage section rows: published pages (menu order) plus the blog page.
 *
 * Used by front-page.php for the nav rows and by the Markdown homepage
 * output so both always list the same sections.
 *
 * @return array<int, array{title: string, excerpt: string, page: WP_Post}>
 */
function ffn_home_nav_items(): array {
	$items = array();

	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'exclude'     => array(
				(int) get_option( 'page_for_posts' ),
				(int) get_option( 'page_on_front' ),
			),
		)
	);
	foreach ( $pages as $page ) {
		if ( 'privacy-policy' === $page->post_name ) {
			continue;
		}
		$items[] = array(
			'title'   => get_the_title( $page ),
			'excerpt' => wp_trim_words( wp_strip_all_tags( $page->post_content ), 7, '…' ),
			'page'    => $page,
		);
	}

	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id ) {
		$posts_page = get_post( $posts_page_id );
		if ( $posts_page ) {
			$strings = ffn_get_option( 'strings' );
			$items[] = array(
				'title'   => (string) ( $strings['blog_label'] ?? __( 'Blog', 'fetchfolio-next' ) ),
				'excerpt' => (string) ( $strings['blog_description'] ?? __( 'Notes, guides & updates', 'fetchfolio-next' ) ),
				'page'    => $posts_page,
			);
		}
	}

	return $items;
}

/**
 * IDs of users with at least one published post or page.
 *
 * These authors have a public author archive; drafts and private content
 * never contribute an ID here because only published content is queried.
 *
 * @return int[]
 */
function ffn_published_author_ids(): array {
	$ids = array();
	$post_ids = get_posts(
		array(
			'post_type'   => array( 'post', 'page' ),
			'post_status' => 'publish',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);
	foreach ( $post_ids as $post_id ) {
		$author_id = (int) get_post_field( 'post_author', (int) $post_id );
		if ( $author_id ) {
			$ids[ $author_id ] = $author_id;
		}
	}
	return array_values( $ids );
}

/**
 * ASCII Art content: stored value, or the bundled default file when empty.
 *
 * @return string
 */
function ffn_ascii_art(): string {
	$ascii = (string) ffn_get_option( 'ascii' );
	if ( '' !== $ascii ) {
		return $ascii;
	}

	$default_file = get_theme_file_path( '/assets/ascii-art.txt' );
	if ( is_readable( $default_file ) ) {
		return (string) file_get_contents( $default_file );
	}

	return 'FetchFolio Next';
}

/**
 * Render the ASCII Art block. HTML-escaped for now; ANSI color parsing is
 * added with the ANSI color module.
 *
 * @return void
 */
function ffn_render_ascii_art(): void {
	printf(
		'<div class="ascii-art" aria-hidden="true">%s</div>',
		esc_html( ffn_ascii_art() )
	);
}

/**
 * Render the visible social links as text labels.
 *
 * @return void
 */
function ffn_render_social_links(): void {
	$links = ffn_social_links();
	if ( array() === $links ) {
		return;
	}

	echo '<nav class="social-links" aria-label="' . esc_attr__( 'Profiles', 'fetchfolio-next' ) . '">';
	foreach ( $links as $link ) {
		printf(
			'<a class="social-link" href="%1$s" target="_blank" rel="noopener noreferrer"><span class="social-label">[%2$s]</span></a>',
			esc_url( $link['url'] ),
			esc_html( $link['label'] )
		);
	}
	echo '</nav>';
}

/**
 * Layout of the profile block: horizontal alignment of the whole section.
 *
 * The stored value is validated against the allowed list so a stale or
 * hand-edited option can never inject an arbitrary class name.
 *
 * @return array{align: string}
 */
function ffn_profile_layout(): array {
	$layout = ffn_get_option( 'profile_layout' );
	$align  = is_array( $layout ) ? (string) ( $layout['align'] ?? 'left' ) : 'left';

	return array(
		'align' => in_array( $align, array( 'left', 'center', 'right' ), true ) ? $align : 'left',
	);
}

/**
 * Render the profile fields as terminal key/value rows.
 *
 * @return void
 */
function ffn_render_profile_fields(): void {
	$fields = ffn_profile_fields();
	if ( array() === $fields ) {
		return;
	}

	$align = ffn_profile_layout()['align'];

	printf(
		'<dl class="profile-fields profile-align-%s">',
		esc_attr( $align )
	);
	foreach ( $fields as $field ) {
		printf(
			'<div class="profile-row"><dt class="key">%s</dt><dd class="value">%s</dd></div>',
			esc_html( '' !== $field['label'] ? $field['label'] . ':' : '' ),
			esc_html( $field['value'] )
		);
	}
	echo '</dl>';
}
