<?php
/**
 * Interface color palettes.
 *
 * The Colors settings tab stores a preset slug (or `custom`) plus one
 * palette per appearance. This module resolves the effective palette and
 * prints it as CSS custom properties in the document head. Values are
 * always sanitized hex colors, so they are safe in the inline style.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Semantic color keys and their admin labels.
 *
 * @return array<string, string>
 */
function ffn_color_keys(): array {
	return array(
		'bg'     => __( 'Background', 'fetchfolio-next' ),
		'panel'  => __( 'Terminal panel', 'fetchfolio-next' ),
		'bar'    => __( 'Title bar', 'fetchfolio-next' ),
		'border' => __( 'Borders and separators', 'fetchfolio-next' ),
		'text'   => __( 'Primary text', 'fetchfolio-next' ),
		'soft'   => __( 'Secondary text', 'fetchfolio-next' ),
		'muted'  => __( 'Muted text', 'fetchfolio-next' ),
		'field'  => __( 'Form fields', 'fetchfolio-next' ),
		'accent' => __( 'Accent', 'fetchfolio-next' ),
		'link'   => __( 'Links', 'fetchfolio-next' ),
		'warm'   => __( 'Warm highlight', 'fetchfolio-next' ),
		'error'  => __( 'Error', 'fetchfolio-next' ),
	);
}

/**
 * Color keys mapped to the CSS custom properties they feed.
 *
 * @return array<string, string>
 */
function ffn_color_css_variables(): array {
	return array(
		'bg'     => '--ff-bg',
		'panel'  => '--ff-panel',
		'bar'    => '--ff-bar',
		'border' => '--ff-border',
		'text'   => '--ff-text',
		'soft'   => '--ff-soft',
		'muted'  => '--ff-muted',
		'field'  => '--ff-field',
		'accent' => '--ff-accent',
		'link'   => '--ff-link',
		'warm'   => '--ff-warm',
		'error'  => '--ff-error',
	);
}

/**
 * Predefined palettes, each with a dark and a light variant.
 *
 * `terminal` reproduces the original FetchFolio colors and is the
 * fallback every custom palette starts from.
 *
 * @return array<string, array{label: string, dark: array<string, string>, light: array<string, string>}>
 */
function ffn_color_presets(): array {
	return array(
		'terminal'  => array(
			'label' => __( 'Terminal (default)', 'fetchfolio-next' ),
			'dark'  => array(
				'bg'     => '#0c0c0d',
				'panel'  => '#121316',
				'bar'    => '#1e293b',
				'border' => '#333333',
				'text'   => '#e6e6e6',
				'soft'   => '#cbd5e1',
				'muted'  => '#64748b',
				'field'  => '#0f172a',
				'accent' => '#38bdf8',
				'link'   => '#38bdf8',
				'warm'   => '#facc15',
				'error'  => '#ef4444',
			),
			'light' => array(
				'bg'     => '#f1f3f5',
				'panel'  => '#ffffff',
				'bar'    => '#e2e8f0',
				'border' => '#aab4c0',
				'text'   => '#17212b',
				'soft'   => '#334155',
				'muted'  => '#526170',
				'field'  => '#ffffff',
				'accent' => '#075e7d',
				'link'   => '#075e7d',
				'warm'   => '#8a5700',
				'error'  => '#ef4444',
			),
		),
		'solarized' => array(
			'label' => __( 'Solarized', 'fetchfolio-next' ),
			'dark'  => array(
				'bg'     => '#002b36',
				'panel'  => '#073642',
				'bar'    => '#073642',
				'border' => '#586e75',
				'text'   => '#93a1a1',
				'soft'   => '#839496',
				'muted'  => '#586e75',
				'field'  => '#073642',
				'accent' => '#268bd2',
				'link'   => '#268bd2',
				'warm'   => '#b58900',
				'error'  => '#dc322f',
			),
			'light' => array(
				'bg'     => '#fdf6e3',
				'panel'  => '#eee8d5',
				'bar'    => '#eee8d5',
				'border' => '#93a1a1',
				'text'   => '#073642',
				'soft'   => '#586e75',
				'muted'  => '#839496',
				'field'  => '#eee8d5',
				'accent' => '#1f6f9f',
				'link'   => '#1f6f9f',
				'warm'   => '#7a5c00',
				'error'  => '#b3261e',
			),
		),
		'nord'      => array(
			'label' => __( 'Nord', 'fetchfolio-next' ),
			'dark'  => array(
				'bg'     => '#2e3440',
				'panel'  => '#3b4252',
				'bar'    => '#3b4252',
				'border' => '#4c566a',
				'text'   => '#eceff4',
				'soft'   => '#d8dee9',
				'muted'  => '#7b88a1',
				'field'  => '#3b4252',
				'accent' => '#88c0d0',
				'link'   => '#88c0d0',
				'warm'   => '#ebcb8b',
				'error'  => '#bf616a',
			),
			'light' => array(
				'bg'     => '#eceff4',
				'panel'  => '#ffffff',
				'bar'    => '#e5e9f0',
				'border' => '#9aa5b5',
				'text'   => '#2e3440',
				'soft'   => '#434c5e',
				'muted'  => '#6d7787',
				'field'  => '#ffffff',
				'accent' => '#4a6690',
				'link'   => '#4a6690',
				'warm'   => '#7a5c00',
				'error'  => '#a84a52',
			),
		),
		'dracula'   => array(
			'label' => __( 'Dracula', 'fetchfolio-next' ),
			'dark'  => array(
				'bg'     => '#282a36',
				'panel'  => '#21222c',
				'bar'    => '#21222c',
				'border' => '#44475a',
				'text'   => '#f8f8f2',
				'soft'   => '#d7d9e6',
				'muted'  => '#6272a4',
				'field'  => '#21222c',
				'accent' => '#bd93f9',
				'link'   => '#8be9fd',
				'warm'   => '#f1fa8c',
				'error'  => '#ff5555',
			),
			'light' => array(
				'bg'     => '#fffbeb',
				'panel'  => '#ffffff',
				'bar'    => '#f1eee3',
				'border' => '#cfcfde',
				'text'   => '#1f1f1f',
				'soft'   => '#4d4a3e',
				'muted'  => '#6c664b',
				'field'  => '#ffffff',
				'accent' => '#644ac9',
				'link'   => '#036a96',
				'warm'   => '#a34d14',
				'error'  => '#cb3a2a',
			),
		),
		'gruvbox'   => array(
			'label' => __( 'Gruvbox', 'fetchfolio-next' ),
			'dark'  => array(
				'bg'     => '#282828',
				'panel'  => '#32302f',
				'bar'    => '#3c3836',
				'border' => '#504945',
				'text'   => '#ebdbb2',
				'soft'   => '#d5c4a1',
				'muted'  => '#928374',
				'field'  => '#32302f',
				'accent' => '#83a598',
				'link'   => '#83a598',
				'warm'   => '#fabd2f',
				'error'  => '#fb4934',
			),
			'light' => array(
				'bg'     => '#fbf1c7',
				'panel'  => '#f2e5bc',
				'bar'    => '#ebdbb2',
				'border' => '#bdae93',
				'text'   => '#3c3836',
				'soft'   => '#504945',
				'muted'  => '#928374',
				'field'  => '#f2e5bc',
				'accent' => '#076678',
				'link'   => '#076678',
				'warm'   => '#b57614',
				'error'  => '#9d0006',
			),
		),
	);
}

/**
 * Effective palette for one appearance.
 *
 * A named preset always wins; a custom palette is the stored colors over
 * the terminal defaults, with invalid or missing entries filled in.
 *
 * @param string $mode `dark` or `light`.
 * @return array<string, string>
 */
function ffn_color_palette( string $mode ): array {
	$mode    = 'light' === $mode ? 'light' : 'dark';
	$colors  = ffn_get_option( 'colors' );
	$presets = ffn_color_presets();
	$preset  = is_array( $colors ) ? sanitize_key( (string) ( $colors['preset'] ?? 'terminal' ) ) : 'terminal';

	if ( 'custom' !== $preset && isset( $presets[ $preset ] ) ) {
		return $presets[ $preset ][ $mode ];
	}

	$palette = $presets['terminal'][ $mode ];
	$stored  = is_array( $colors ) && is_array( $colors[ $mode ] ?? null ) ? $colors[ $mode ] : array();
	foreach ( $palette as $key => $default ) {
		$color           = sanitize_hex_color( (string) ( $stored[ $key ] ?? '' ) );
		$palette[ $key ] = $color ? $color : $default;
	}

	return $palette;
}

/**
 * Sanitize one posted palette, falling back to a base palette per key.
 *
 * @param mixed                     $raw      Raw posted values.
 * @param string                    $mode     `dark` or `light`.
 * @param array<string, string>|null $fallback Base palette; defaults to the current one.
 * @return array<string, string>
 */
function ffn_sanitize_palette( $raw, string $mode, ?array $fallback = null ): array {
	$current = $fallback ?? ffn_color_palette( $mode );
	$clean   = array();

	foreach ( ffn_color_keys() as $key => $label ) {
		$color         = is_array( $raw ) ? sanitize_hex_color( (string) ( $raw[ $key ] ?? '' ) ) : null;
		$clean[ $key ] = $color ? $color : ( $current[ $key ] ?? '#000000' );
	}

	return $clean;
}

/**
 * Print the effective palettes as CSS custom properties.
 *
 * Runs late in wp_head so it overrides the theme stylesheet defaults.
 * Every value is a sanitized hex color.
 *
 * @return void
 */
function ffn_render_color_variables(): void {
	$map   = ffn_color_css_variables();
	$dark  = ffn_color_palette( 'dark' );
	$light = ffn_color_palette( 'light' );
	$css   = array( ':root{' );

	foreach ( $map as $key => $variable ) {
		$css[] = $variable . ':' . $dark[ $key ] . ';';
	}
	$css[] = '}';
	$css[] = ':root[data-theme="light"]{';
	foreach ( $map as $key => $variable ) {
		$css[] = $variable . ':' . $light[ $key ] . ';';
	}
	$css[] = '}';

	printf( '<style id="ffn-colors">%s</style>' . "\n", implode( '', $css ) );
}
add_action( 'wp_head', 'ffn_render_color_variables', 20 );
