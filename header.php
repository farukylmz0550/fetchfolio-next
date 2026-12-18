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
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="dark">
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
	</header>
