<?php
/**
 * Theme header: terminal window chrome.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ffn_identity = ffn_get_option( 'identity' );
$ffn_user     = $ffn_identity['user'] ?? 'fetch';
$ffn_host     = $ffn_identity['host'] ?? 'folio';
$ffn_colors   = ffn_get_option( 'colors' );
$ffn_mode     = ( $ffn_colors['mode'] ?? 'dark' ) === 'light' ? 'light' : 'dark';
?>
<!doctype html>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr( $ffn_mode ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="dark light">
	<script>
	try {
		var ffnSavedTheme = localStorage.getItem('fetchfolio-next-theme');
		if (ffnSavedTheme === 'light' || ffnSavedTheme === 'dark') {
			document.documentElement.dataset.theme = ffnSavedTheme;
		}
	} catch (e) {}
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( is_front_page() ? 'home' : 'page' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'fetchfolio-next' ); ?></a>
<div class="terminal-window">
	<header class="terminal-bar">
		<span class="terminal-dot dot-red" aria-hidden="true"></span>
		<span class="terminal-dot dot-yellow" aria-hidden="true"></span>
		<span class="terminal-dot dot-green" aria-hidden="true"></span>
		<span class="terminal-title"><?php echo esc_html( $ffn_user . '@' . $ffn_host . ':' . ffn_terminal_path() ); ?></span>
		<button class="theme-toggle" type="button" data-ffn-theme-toggle
			data-ffn-light-text="<?php esc_attr_e( 'Light', 'fetchfolio-next' ); ?>"
			data-ffn-dark-text="<?php esc_attr_e( 'Dark', 'fetchfolio-next' ); ?>"
			data-ffn-light-aria="<?php esc_attr_e( 'Switch to light theme', 'fetchfolio-next' ); ?>"
			data-ffn-dark-aria="<?php esc_attr_e( 'Switch to dark theme', 'fetchfolio-next' ); ?>"
			aria-label="<?php esc_attr_e( 'Switch to light theme', 'fetchfolio-next' ); ?>"
			aria-pressed="false"><span aria-hidden="true">☼</span><span class="theme-toggle-label"><?php esc_html_e( 'Light', 'fetchfolio-next' ); ?></span></button>
	</header>
