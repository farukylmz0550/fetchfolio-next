<?php
/**
 * First-activation starter content.
 *
 * Creates the placeholder pages the theme expects (about, projects, blog,
 * privacy), points WordPress at the blog page, and enables clean permalinks.
 * Runs once; later activations never overwrite user edits.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Import starter pages and configure the reading basics on first activation.
 *
 * @return void
 */
function ffn_import_starter_content(): void {
	if ( get_option( 'ffn_starter_content_version' ) ) {
		return;
	}

	$pages = array(
		'home'    => array(
			'title'   => __( 'Home', 'fetchfolio-next' ),
			'content' => '',
		),
		'about'    => array(
			'title'   => __( 'About', 'fetchfolio-next' ),
			'content' => __( 'Write your introduction here. This page is linked from the homepage as about:.', 'fetchfolio-next' ),
		),
		'projects' => array(
			'title'   => __( 'Projects', 'fetchfolio-next' ),
			'content' => __( 'Describe your projects here. This page is linked from the homepage as projects:.', 'fetchfolio-next' ),
		),
		'blog'     => array(
			'title'   => __( 'Blog', 'fetchfolio-next' ),
			'content' => '',
		),
		'privacy-policy' => array(
			'title'   => __( 'Privacy Policy', 'fetchfolio-next' ),
			'content' => __( 'Describe how your site handles visitor data here. You can edit this page at any time.', 'fetchfolio-next' ),
		),
	);

	$page_ids = array();
	$order    = 0;
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		$id       = wp_insert_post(
			array(
				'ID'           => $existing ? $existing->ID : 0,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_content' => $page['content'],
				'menu_order'   => $order,
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			$page_ids[ $slug ] = $id;
		}
		$order++;
	}

	// Reading settings: the Home page is the static front page at /home,
	// the Blog page lists posts at /blog.
	if ( isset( $page_ids['home'] ) ) {
		if ( 'posts' === get_option( 'show_on_front' ) || '' === (string) get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
		}
		if ( ! get_option( 'page_on_front' ) ) {
			update_option( 'page_on_front', $page_ids['home'] );
		}
	}
	if ( isset( $page_ids['blog'] ) ) {
		update_option( 'page_for_posts', $page_ids['blog'] );
	}
	if ( isset( $page_ids['privacy-policy'] ) ) {
		update_option( 'wp_privacy_policy_page', $page_ids['privacy-policy'] );
	}

	// Clean URLs are a theme requirement; only set them when the site has none.
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules( false );

	update_option( 'ffn_starter_content_version', '1' );
}
add_action( 'after_switch_theme', 'ffn_import_starter_content' );
