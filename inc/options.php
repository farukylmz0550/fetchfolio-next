<?php
/**
 * Theme options storage layer.
 *
 * Every setting group lives in its own wp_options row with the `ffn_` prefix.
 * Stored values are arrays; defaults are merged on read so new keys added in
 * later versions keep working without a migration step.
 *
 * Option groups:
 * - ffn_identity  : terminal user/host.
 * - ffn_home      : homepage labels and text (about section).
 * - ffn_profile   : ordered profile fields (label/value/visibility).
 * - ffn_profile_layout: alignment of the profile block (left/center/right).
 * - ffn_ascii     : ASCII Art content (empty string = bundled default file).
 * - ffn_social    : social links (text label + URL + visibility).
 * - ffn_colors    : palette selection and custom palette values.
 * - ffn_ansi      : the 16 standard ANSI colors.
 * - ffn_typography: font and spacing settings.
 * - ffn_strings   : customizable interface strings.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every option group.
 *
 * @return array<string, mixed>
 */
function ffn_option_defaults(): array {
	return array(
		'identity' => array(
			'user' => 'fetch',
			'host' => 'folio',
		),
		'home' => array(
			'about_label' => 'about:',
			'about_text'  => 'Welcome to my terminal. Edit this text from Appearance -> FetchFolio Next.',
		),
		'profile' => array(
			array( 'label' => 'distro', 'value' => 'Linux', 'visible' => true ),
			array( 'label' => 'kernel', 'value' => '6.x', 'visible' => true ),
			array( 'label' => 'shell', 'value' => 'bash', 'visible' => true ),
			array( 'label' => 'wm', 'value' => 'terminal', 'visible' => true ),
			array( 'label' => 'interests', 'value' => 'open source, web', 'visible' => true ),
		),
		'profile_layout' => array(
			'align' => 'left',
		),
		'ascii'  => '',
		'social' => array(),
		'colors' => array(
			'preset' => 'terminal',
			'mode'   => 'dark',
			'dark'   => array(),
			'light'  => array(),
		),
		'ansi' => array(
			'black'   => '#0c0c0d',
			'red'     => '#ef4444',
			'green'   => '#22c55e',
			'yellow'  => '#eab308',
			'blue'    => '#3b82f6',
			'magenta' => '#d946ef',
			'cyan'    => '#06b6d4',
			'white'   => '#e6e6e6',
			'bright-black'   => '#4b5563',
			'bright-red'     => '#f87171',
			'bright-green'   => '#4ade80',
			'bright-yellow'  => '#facc15',
			'bright-blue'    => '#60a5fa',
			'bright-magenta' => '#e879f9',
			'bright-cyan'    => '#22d3ee',
			'bright-white'   => '#ffffff',
		),
		'typography' => array(
			'heading_font' => 'monospace',
			'body_font'    => 'monospace',
			'terminal_font'=> 'monospace',
			'font_size'    => 14,
			'line_height'  => 1.8,
		),
		'strings'  => array(
			'blog_label'       => 'Blog',
			'blog_description' => 'Notes, guides & updates',
			'nav'              => array(),
		),
	);
}

/**
 * Whether an array is a string-keyed (associative) map rather than a list.
 *
 * @param array<mixed> $array Array to inspect.
 * @return bool
 */
function ffn_is_assoc( array $array ): bool {
	if ( array() === $array ) {
		return true;
	}
	return array_keys( $array ) !== range( 0, count( $array ) - 1 );
}

/**
 * Read an option group with defaults applied.
 *
 * @param string $name Option group name without the `ffn_` prefix.
 * @return mixed
 */
function ffn_get_option( string $name ) {
	$defaults = ffn_option_defaults();
	$default  = $defaults[ $name ] ?? null;
	$stored   = get_option( 'ffn_' . $name, null );

	if ( null === $stored ) {
		return $default;
	}

	if ( is_array( $default ) && is_array( $stored ) && ffn_is_assoc( $default ) && ffn_is_assoc( $stored ) ) {
		return array_merge( $default, $stored );
	}

	return $stored;
}

/**
 * Write an option group.
 *
 * @param string $name  Option group name without the `ffn_` prefix.
 * @param mixed  $value Value to store.
 * @return bool
 */
function ffn_update_option( string $name, $value ): bool {
	return update_option( 'ffn_' . $name, $value );
}
