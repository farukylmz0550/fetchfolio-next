<?php
/**
 * Color markers for ASCII Art.
 *
 * Art can carry per-character colors without raw escape sequences:
 * {red} paints the following text red until {/} resets it. Markers are
 * converted to ANSI SGR sequences before rendering, so the existing ANSI
 * renderer, stripping and grid measurement handle them unchanged.
 * Unknown markers stay literal text.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Marker names mapped to their ANSI SGR foreground code.
 *
 * @return array<string, int>
 */
function ffn_ascii_color_markers(): array {
	return array(
		'black'          => 30,
		'red'            => 31,
		'green'          => 32,
		'yellow'         => 33,
		'blue'           => 34,
		'magenta'        => 35,
		'cyan'           => 36,
		'white'          => 37,
		'bright-black'   => 90,
		'bright-red'     => 91,
		'bright-green'   => 92,
		'bright-yellow'  => 93,
		'bright-blue'    => 94,
		'bright-magenta' => 95,
		'bright-cyan'    => 96,
		'bright-white'   => 97,
	);
}

/**
 * Convert color markers in ASCII Art to ANSI SGR escape sequences.
 *
 * {name} opens a color, {/} resets all attributes. Unknown markers are
 * left untouched so ordinary braces in art survive.
 *
 * @param string $art Raw ASCII Art.
 * @return string Art with ANSI escapes.
 */
function ffn_ascii_prepare( string $art ): string {
	$markers = ffn_ascii_color_markers();

	return (string) preg_replace_callback(
		'/\{(\/|[a-z][a-z-]*)\}/',
		static function ( array $match ) use ( $markers ): string {
			if ( '/' === $match[1] ) {
				return "\x1b[0m";
			}
			if ( isset( $markers[ $match[1] ] ) ) {
				return "\x1b[" . $markers[ $match[1] ] . 'm';
			}
			return $match[0];
		},
		$art
	);
}
