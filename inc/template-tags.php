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

	$strings = ffn_get_option( 'strings' );
	$strings = is_array( $strings ) ? $strings : array();
	$nav     = is_array( $strings['nav'] ?? null ) ? $strings['nav'] : array();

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
		$override = is_array( $nav[ 'page-' . $page->ID ] ?? null ) ? $nav[ 'page-' . $page->ID ] : array();
		$label    = (string) ( $override['label'] ?? '' );
		$value    = (string) ( $override['value'] ?? '' );
		$items[]  = array(
			'title'   => '' !== $label ? $label : get_the_title( $page ),
			'excerpt' => '' !== $value ? $value : wp_trim_words( wp_strip_all_tags( $page->post_content ), 7, '…' ),
			'page'    => $page,
		);
	}

	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id ) {
		$posts_page = get_post( $posts_page_id );
		if ( $posts_page ) {
			$blog_label = (string) ( $strings['blog_label'] ?? '' );
			$blog_desc  = (string) ( $strings['blog_description'] ?? '' );
			$items[]    = array(
				'title'   => '' !== $blog_label ? $blog_label : __( 'Blog', 'fetchfolio-next' ),
				'excerpt' => '' !== $blog_desc ? $blog_desc : __( 'Notes, guides & updates', 'fetchfolio-next' ),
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
 * Map SGR color codes to ANSI palette keys.
 *
 * Background codes share the palette with their foreground counterparts.
 *
 * @return array<int, string>
 */
function ffn_ansi_sgr_map(): array {
	return array(
		30  => 'black',
		31  => 'red',
		32  => 'green',
		33  => 'yellow',
		34  => 'blue',
		35  => 'magenta',
		36  => 'cyan',
		37  => 'white',
		40  => 'black',
		41  => 'red',
		42  => 'green',
		43  => 'yellow',
		44  => 'blue',
		45  => 'magenta',
		46  => 'cyan',
		47  => 'white',
		90  => 'bright-black',
		91  => 'bright-red',
		92  => 'bright-green',
		93  => 'bright-yellow',
		94  => 'bright-blue',
		95  => 'bright-magenta',
		96  => 'bright-cyan',
		97  => 'bright-white',
		100 => 'bright-black',
		101 => 'bright-red',
		102 => 'bright-green',
		103 => 'bright-yellow',
		104 => 'bright-blue',
		105 => 'bright-magenta',
		106 => 'bright-cyan',
		107 => 'bright-white',
	);
}

/**
 * The 16 ANSI colors with defaults applied and invalid values discarded.
 *
 * ANSI colors are independent from the general interface palette; only
 * valid hex values ever leave this function, so they are safe in markup.
 *
 * @return array<string, string>
 */
function ffn_ansi_palette(): array {
	$defaults = ffn_option_defaults()['ansi'];
	$stored   = ffn_get_option( 'ansi' );
	$palette  = array();

	foreach ( $defaults as $key => $default ) {
		$color           = is_array( $stored ) ? sanitize_hex_color( (string) ( $stored[ $key ] ?? '' ) ) : null;
		$palette[ $key ] = $color ? $color : $default;
	}

	return $palette;
}

/**
 * Remove escape sequences from terminal text.
 *
 * Used to measure the ASCII Art grid: escape codes take no visible cells.
 *
 * @param string $text Raw terminal text.
 * @return string
 */
function ffn_ansi_strip( string $text ): string {
	return (string) preg_replace(
		array(
			'/\x1b\[[0-9;?]*[A-Za-z]/',
			'/\x1b\][^\x07\x1b]*(?:\x07|\x1b\\\\)/',
			'/\x1b./',
		),
		'',
		$text
	);
}

/**
 * Wrap one run of text in a span carrying the current SGR state.
 *
 * @param string $text      Plain text (not escaped).
 * @param string $fg        Foreground hex color or empty string.
 * @param string $bg        Background hex color or empty string.
 * @param bool   $bold      Bold attribute.
 * @param bool   $dim       Dim attribute.
 * @param bool   $italic    Italic attribute.
 * @param bool   $underline Underline attribute.
 * @return string Safe HTML.
 */
function ffn_ansi_span( string $text, string $fg, string $bg, bool $bold, bool $dim, bool $italic, bool $underline ): string {
	$classes = array();
	$styles  = array();

	if ( $bold ) {
		$classes[] = 'ansi-bold';
	}
	if ( $dim ) {
		$classes[] = 'ansi-dim';
	}
	if ( $italic ) {
		$classes[] = 'ansi-italic';
	}
	if ( $underline ) {
		$classes[] = 'ansi-underline';
	}
	if ( '' !== $fg ) {
		$styles[] = 'color:' . $fg;
	}
	if ( '' !== $bg ) {
		$styles[] = 'background-color:' . $bg;
	}

	$attributes = '';
	if ( array() !== $classes ) {
		$attributes .= ' class="' . esc_attr( implode( ' ', $classes ) ) . '"';
	}
	if ( array() !== $styles ) {
		$attributes .= ' style="' . esc_attr( implode( ';', $styles ) ) . '"';
	}

	if ( '' === $attributes ) {
		return esc_html( $text );
	}

	return '<span' . $attributes . '>' . esc_html( $text ) . '</span>';
}

/**
 * Convert ANSI SGR escape codes to styled HTML using the theme palette.
 *
 * Supports the 16 standard colors (foreground and background), bold,
 * dim, italic and underline. Non-SGR escape sequences are dropped and all
 * text is escaped, so arbitrary pasted art can never inject markup.
 * Extended colors (256-color and truecolor) are ignored gracefully.
 *
 * @param string $text Raw terminal text.
 * @return string Safe HTML.
 */
function ffn_ansi_to_html( string $text ): string {
	// Drop control sequences we do not render (cursor movement, clears,
	// OSC titles); SGR sequences survive into the token loop below.
	$text = (string) preg_replace(
		array(
			'/\x1b\[(?![0-9;]*m)[0-9;?]*[A-Za-z]/',
			'/\x1b\][^\x07\x1b]*(?:\x07|\x1b\\\\)/',
			'/\x1b(?!\[[0-9;]*m)/',
		),
		'',
		$text
	);

	$palette = ffn_ansi_palette();
	$sgr_map = ffn_ansi_sgr_map();

	$fg        = '';
	$bg        = '';
	$bold      = false;
	$dim       = false;
	$italic    = false;
	$underline = false;

	$tokens = preg_split(
		'/(\x1b\[[0-9;]*[A-Za-z]|\x1b\][^\x07\x1b]*(?:\x07|\x1b\\\\))/',
		$text,
		-1,
		PREG_SPLIT_DELIM_CAPTURE
	);
	$html   = '';

	foreach ( (array) $tokens as $token ) {
		if ( '' === $token ) {
			continue;
		}

		if ( preg_match( '/^\x1b\[([0-9;]*)([A-Za-z])$/', $token, $match ) ) {
			// Only SGR (`m`) changes the appearance; other sequences are controls.
			if ( 'm' !== $match[2] ) {
				continue;
			}

			$codes = '' === $match[1] ? array( 0 ) : array_map( 'intval', explode( ';', $match[1] ) );
			$count = count( $codes );
			for ( $i = 0; $i < $count; $i++ ) {
				$code = $codes[ $i ];

				// Extended colors: consume their parameters and ignore them.
				if ( 38 === $code || 48 === $code ) {
					$mode = $codes[ $i + 1 ] ?? 0;
					if ( 5 === $mode ) {
						$i += 2;
					} elseif ( 2 === $mode ) {
						$i += 4;
					}
					continue;
				}

				switch ( $code ) {
					case 0:
						$fg        = '';
						$bg        = '';
						$bold      = false;
						$dim       = false;
						$italic    = false;
						$underline = false;
						break;
					case 1:
						$bold = true;
						break;
					case 2:
						$dim = true;
						break;
					case 3:
						$italic = true;
						break;
					case 4:
						$underline = true;
						break;
					case 22:
						$bold = false;
						$dim  = false;
						break;
					case 23:
						$italic = false;
						break;
					case 24:
						$underline = false;
						break;
					case 39:
						$fg = '';
						break;
					case 49:
						$bg = '';
						break;
					default:
						$key = $sgr_map[ $code ] ?? '';
						if ( '' !== $key && isset( $palette[ $key ] ) ) {
							if ( $code >= 40 ) {
								$bg = $palette[ $key ];
							} else {
								$fg = $palette[ $key ];
							}
						}
				}
			}
			continue;
		}

		if ( preg_match( '/^\x1b/', $token ) ) {
			continue; // OSC or another escape sequence.
		}

		$html .= ffn_ansi_span( str_replace( "\x1b", '', $token ), $fg, $bg, $bold, $dim, $italic, $underline );
	}

	return $html;
}

/**
 * Grid size of the ASCII Art in character cells.
 *
 * Escape sequences are ignored and tabs count as 8 columns, matching the
 * browser's default tab size. Wide (e.g. CJK) characters count as two.
 *
 * @param string $art Raw ASCII Art.
 * @return array{cols: int, rows: int}
 */
function ffn_ascii_grid( string $art ): array {
	$lines = explode( "\n", ffn_ansi_strip( $art ) );
	$cols  = 0;

	foreach ( $lines as $line ) {
		$line = str_replace( "\t", '        ', $line );
		$cols = max( $cols, mb_strwidth( $line, 'UTF-8' ) );
	}

	return array(
		'cols' => max( 1, $cols ),
		'rows' => max( 1, count( $lines ) ),
	);
}

/**
 * Render the ASCII Art block.
 *
 * ANSI escapes become colored spans; the grid size is exposed as custom
 * properties so CSS can scale the art to fit its column without ever
 * scrolling or distorting characters.
 *
 * @return void
 */
function ffn_render_ascii_art(): void {
	$art  = ffn_ascii_art();
	$grid = ffn_ascii_grid( $art );

	printf(
		'<div class="ascii-wrap" style="--ff-ascii-cols:%1$d;--ff-ascii-rows:%2$d"><div class="ascii-art" aria-hidden="true">%3$s</div></div>',
		(int) $grid['cols'],
		(int) $grid['rows'],
		ffn_ansi_to_html( $art )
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

/**
 * Render the about label and text line from the homepage settings.
 *
 * @return void
 */
function ffn_render_about(): void {
	$home  = ffn_get_option( 'home' );
	$label = trim( (string) ( $home['about_label'] ?? '' ) );
	$text  = trim( (string) ( $home['about_text'] ?? '' ) );

	if ( '' === $label && '' === $text ) {
		return;
	}

	echo '<div class="about-section">';
	if ( '' !== $label ) {
		printf( '<span class="about-label">%s</span> ', esc_html( $label ) );
	}
	if ( '' !== $text ) {
		printf( '<span class="about-text">%s</span>', esc_html( $text ) );
	}
	echo '</div>';
}
