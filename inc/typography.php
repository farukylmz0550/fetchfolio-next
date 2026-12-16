<?php
/**
 * Typography settings.
 *
 * Font choices are limited to stacks of locally available system fonts:
 * the theme never loads an external font service. This module resolves
 * the stored settings and prints them as CSS custom properties.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Available font stacks, all local to the visitor's system.
 *
 * @return array<string, array{label: string, stack: string}>
 */
function ffn_font_stacks(): array {
	return array(
		'monospace' => array(
			'label' => __( 'Monospace (terminal)', 'fetchfolio-next' ),
			'stack' => '"JetBrains Mono", "Fira Code", "Cascadia Code", "Courier New", monospace',
		),
		'ui-mono'   => array(
			'label' => __( 'UI monospace', 'fetchfolio-next' ),
			'stack' => 'ui-monospace, "Cascadia Code", "JetBrains Mono", "Fira Code", Consolas, monospace',
		),
		'courier'   => array(
			'label' => __( 'Courier', 'fetchfolio-next' ),
			'stack' => '"Courier New", Courier, monospace',
		),
		'sans'      => array(
			'label' => __( 'Sans-serif (system)', 'fetchfolio-next' ),
			'stack' => 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
		),
		'serif'     => array(
			'label' => __( 'Serif (system)', 'fetchfolio-next' ),
			'stack' => 'Georgia, "Times New Roman", serif',
		),
	);
}

/**
 * Effective typography settings, validated against the allowed ranges.
 *
 * @return array{heading_font: string, body_font: string, terminal_font: string, font_size: float, line_height: float}
 */
function ffn_typography(): array {
	$stored = ffn_get_option( 'typography' );
	$stacks = ffn_font_stacks();
	$stored = is_array( $stored ) ? $stored : array();

	$font = static function ( $value ) use ( $stacks ): string {
		$value = sanitize_key( (string) $value );
		return isset( $stacks[ $value ] ) ? $value : 'monospace';
	};

	$font_size   = is_numeric( $stored['font_size'] ?? null ) ? (float) $stored['font_size'] : 14.0;
	$line_height = is_numeric( $stored['line_height'] ?? null ) ? (float) $stored['line_height'] : 1.8;

	return array(
		'heading_font'  => $font( $stored['heading_font'] ?? '' ),
		'body_font'     => $font( $stored['body_font'] ?? '' ),
		'terminal_font' => $font( $stored['terminal_font'] ?? '' ),
		'font_size'     => max( 12.0, min( 22.0, $font_size ) ),
		'line_height'   => max( 1.2, min( 2.4, $line_height ) ),
	);
}

/**
 * Print the typography settings as CSS custom properties.
 *
 * Runs late in wp_head so it overrides the theme stylesheet defaults.
 *
 * @return void
 */
function ffn_render_typography_variables(): void {
	$typography = ffn_typography();
	$stacks     = ffn_font_stacks();

	$css = sprintf(
		':root{--ff-font-heading:%1$s;--ff-font-body:%2$s;--ff-font-mono:%3$s;--ff-font-size:%4$spx;--ff-line-height:%5$s;}',
		$stacks[ $typography['heading_font'] ]['stack'],
		$stacks[ $typography['body_font'] ]['stack'],
		$stacks[ $typography['terminal_font'] ]['stack'],
		(float) $typography['font_size'],
		(float) $typography['line_height']
	);

	printf( '<style id="ffn-typography">%s</style>' . "\n", $css );
}
add_action( 'wp_head', 'ffn_render_typography_variables', 21 );
