<?php
/**
 * Template tags used by theme templates.
 *
 * Presentation helpers only; no business logic.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Terminal path shown in the window title bar.
 *
 * @return string
 */
function ffn_terminal_path(): string {
	if ( is_front_page() ) {
		return '~/';
	}
	if ( is_home() || is_archive() || is_search() ) {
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
 * Render the profile fields as terminal key/value rows.
 *
 * @return void
 */
function ffn_render_profile_fields(): void {
	$fields = ffn_profile_fields();
	if ( array() === $fields ) {
		return;
	}

	echo '<dl class="profile-fields">';
	foreach ( $fields as $field ) {
		printf(
			'<div class="profile-row"><dt class="key">%s:</dt><dd class="value">%s</dd></div>',
			esc_html( $field['label'] ),
			esc_html( $field['value'] )
		);
	}
	echo '</dl>';
}
