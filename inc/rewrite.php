<?php
/**
 * URL handling: rewrite rules, permalinks, canonical redirects.
 *
 * - Blog posts are served from /blog/<slug>.
 * - Markdown companions (/about.md, /blog/<slug>.md, /home.md, /blog.md)
 *   get their rewrite rule here and are served by inc/markdown.php.
 * - Technical files (llms.txt, ai.txt, sitemap.xml) get their rules here
 *   and are served by inc/technical-files.php and inc/sitemap.php.
 *   robots.txt is handled by WordPress core (filtered in technical-files).
 * - /.well-known/ai-catalog.json gets its rule here and is served by
 *   inc/ai-catalog.php.
 * - /.well-known/api-catalog, /.well-known/openapi.json, and /health get
 *   their rules here and are served by inc/api-catalog.php.
 * - /.well-known/agent-skills/ gets its rules here and is served by
 *   inc/agent-skills.php.
 * - security.txt gets its rule here and is served by inc/site-files.php.
 * - The homepage lives at /home (the static front page); the root URL
 *   redirects there and the canonical stays /home.
 * - Search queries resolve to the 404 page (no search UI in the theme).
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version of the rule set below. Increase it whenever a rule is added,
 * changed, or removed, so updated sites pick the change up.
 */
define( 'FFN_REWRITE_VERSION', '3' );

/**
 * Register theme rewrite rules.
 *
 * All theme rules live here so the activation flush can register them in
 * one place; each feature serves its own route in its own module.
 *
 * @return void
 */
function ffn_add_rewrite_rules(): void {
	// Agent Skills. Registered first: the Markdown companion rule below
	// would otherwise swallow SKILL.md.
	add_rewrite_rule( '^\.well-known/agent-skills/index\.json/?$', 'index.php?ffn_agent_skills=index', 'top' );
	add_rewrite_rule( '^\.well-known/agent-skills/fetchfolio-next-site/SKILL\.md/?$', 'index.php?ffn_agent_skills=skill', 'top' );

	// Markdown companions: /about.md, /blog/<slug>.md, /home.md, /blog.md.
	// Registered before the blog rule: rules are matched in registration
	// order, and the blog rule's [^/]+ would otherwise swallow ".md".
	add_rewrite_rule( '^(.+)\.md/?$', 'index.php?ffn_markdown=$matches[1]', 'top' );

	// Blog posts at /blog/<slug>; pages keep their own slugs.
	add_rewrite_rule( '^blog/([^/]+)/?$', 'index.php?name=$matches[1]', 'top' );

	// Theme-generated technical files.
	add_rewrite_rule( '^llms\.txt/?$', 'index.php?ffn_llms_txt=1', 'top' );
	add_rewrite_rule( '^ai\.txt/?$', 'index.php?ffn_ai_txt=1', 'top' );
	add_rewrite_rule( '^sitemap\.xml/?$', 'index.php?ffn_sitemap=1', 'top' );

	add_rewrite_rule( '^\.well-known/ai-catalog\.json/?$', 'index.php?ffn_ai_catalog=1', 'top' );
	add_rewrite_rule( '^\.well-known/api-catalog/?$', 'index.php?ffn_api_catalog=catalog', 'top' );
	add_rewrite_rule( '^\.well-known/openapi\.json/?$', 'index.php?ffn_api_catalog=openapi', 'top' );
	add_rewrite_rule( '^health/?$', 'index.php?ffn_api_catalog=health', 'top' );

	// Site metadata files.
	add_rewrite_rule( '^security\.txt/?$', 'index.php?ffn_security_txt=1', 'top' );
	add_rewrite_rule( '^\.well-known/security\.txt/?$', 'index.php?ffn_security_txt=1', 'top' );

	// Theme-owned license and attributions page (not a WP page: it must
	// never be editable through the dashboard).
	add_rewrite_rule( '^licenses/?$', 'index.php?ffn_license=1', 'top' );
}
add_action( 'init', 'ffn_add_rewrite_rules' );

/**
 * Build /blog/<slug> permalinks for posts.
 *
 * @param string  $permalink Original permalink.
 * @param WP_Post $post      Post object.
 * @param bool    $leavename Whether to keep the post name placeholder.
 * @param bool    $sample    Whether this is a sample permalink.
 * @return string
 */
function ffn_blog_post_permalink( string $permalink, $post, bool $leavename = false, bool $sample = false ): string {
	if ( 'post' !== $post->post_type ) {
		return $permalink;
	}
	$slug = $leavename ? '%postname%' : $post->post_name;
	return home_url( '/blog/' . $slug );
}
add_filter( 'post_link', 'ffn_blog_post_permalink', 10, 4 );

/**
 * Keep /blog/<slug> free of a trailing slash in canonical redirects.
 *
 * Normalizes the redirect target first: core's chained-redirect guard
 * re-evaluates the target, and a slash mismatch there would cancel the
 * redirect entirely (e.g. /?p=9 would never reach /blog/<slug>).
 *
 * @param string $redirect_url   Canonical redirect target.
 * @param string $requested_url  Requested URL.
 * @return string|false
 */
function ffn_blog_canonical_no_trailing_slash( $redirect_url, $requested_url ) {
	if ( ! $redirect_url ) {
		return $redirect_url;
	}

	$target_path = (string) wp_parse_url( $redirect_url, PHP_URL_PATH );
	if ( preg_match( '#^/blog/[^/]+/$#', $target_path ) ) {
		$redirect_url = untrailingslashit( $redirect_url );
	}

	$path = (string) wp_parse_url( (string) $requested_url, PHP_URL_PATH );
	if ( ! preg_match( '#^/blog/[^/]+/?$#', $path ) ) {
		return $redirect_url;
	}
	if ( substr( $path, -1 ) === '/' ) {
		// Trailing-slash-only difference; point at the canonical form.
		$target = $redirect_url ? untrailingslashit( $redirect_url ) : untrailingslashit( (string) $requested_url );
		return $target;
	}
	// Already the canonical form: nothing further to redirect.
	return false;
}
add_filter( 'redirect_canonical', 'ffn_blog_canonical_no_trailing_slash', 10, 2 );

/**
 * Treat search queries as 404.
 *
 * The theme has no search results page: search UI, template, and form were
 * removed, so any ?s= request must resolve like a missing file instead of
 * rendering a half-empty page.
 *
 * @param WP_Query $query Current query.
 * @return void
 */
function ffn_block_search_queries( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	// Check the raw query var too: core skips the is_search flag when a
	// pagename/page_id is present (e.g. /blog/?s=x).
	if ( $query->is_search() || '' !== (string) $query->get( 's' ) ) {
		$query->is_search = false;
		$query->is_404    = true;
		// handle_404() bails when the query is already marked 404, so the
		// status header has to be issued here.
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'pre_get_posts', 'ffn_block_search_queries' );

/**
 * URL of the theme-managed homepage.
 *
 * The homepage is a real WordPress page (page_on_front), so its slug defines
 * the address — /home by default. The root URL never serves the homepage
 * itself; it redirects here instead.
 *
 * @return string
 */
function ffn_home_url(): string {
	$front_id = (int) get_option( 'page_on_front' );
	$slug     = $front_id ? (string) get_post_field( 'post_name', $front_id ) : '';
	if ( '' === $slug ) {
		return home_url( '/' );
	}
	return home_url( '/' . user_trailingslashit( $slug ) );
}

/**
 * Redirect the root URL to /home.
 *
 * Runs before the core canonical redirect (template_redirect priority 9 vs 10)
 * so the visitor lands on the homepage address directly.
 *
 * @return void
 */
function ffn_redirect_root_to_home(): void {
	if ( is_admin() || is_feed() || is_preview() || wp_doing_ajax() ) {
		return;
	}
	$target = ffn_home_url();
	if ( $target === home_url( '/' ) ) {
		return; // No dedicated front page configured.
	}

	$request_path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH );
	$home_path    = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$home_path    = '' === $home_path ? '/' : $home_path;

	// Only the bare root redirects; /home and deeper paths already match.
	if ( $request_path !== $home_path && $request_path !== untrailingslashit( $home_path ) ) {
		return;
	}
	if ( ! is_front_page() ) {
		return;
	}

	wp_safe_redirect( $target, 301 );
	exit;
}
add_action( 'template_redirect', 'ffn_redirect_root_to_home', 9 );

/**
 * Keep the homepage canonical at /home instead of the root URL.
 *
 * Core treats the static front page as canonical at "/" (and redirects
 * /home/ back to it); the theme reverses that so /home is the address.
 *
 * @param string $redirect_url   Canonical redirect target.
 * @param string $requested_url  Requested URL.
 * @return string|false
 */
function ffn_home_canonical_redirect( $redirect_url, $requested_url ) {
	if ( is_admin() || is_feed() || is_preview() ) {
		return $redirect_url;
	}
	if ( ! is_front_page() ) {
		return $redirect_url;
	}

	$target    = ffn_home_url();
	$req_path  = (string) wp_parse_url( (string) $requested_url, PHP_URL_PATH );
	$want_path = (string) wp_parse_url( $target, PHP_URL_PATH );

	// Already at the homepage address: cancel core's redirect to the root
	// (and never force a host-only redirect).
	if ( $req_path === $want_path ) {
		return false;
	}
	return $target;
}
add_filter( 'redirect_canonical', 'ffn_home_canonical_redirect', 10, 2 );

/**
 * Never canonical-redirect a request that the theme forced to 404.
 *
 * Without this, /about/?s=x would canonicalize to /about/ and bypass the
 * search block (core only skips canonical redirects for is_search queries).
 *
 * @param string $redirect_url   Canonical redirect target.
 * @param string $requested_url  Requested URL.
 * @return string|false
 */
function ffn_no_canonical_on_404( $redirect_url, $requested_url ) {
	if ( ! is_admin() && is_404() ) {
		return false;
	}
	return $redirect_url;
}
add_filter( 'redirect_canonical', 'ffn_no_canonical_on_404', 20, 2 );

/**
 * Emit /home as the rel=canonical URL of the homepage.
 *
 * @param string $canonical_url Canonical URL core computed.
 * @param WP_Post $post         Queried post.
 * @return string
 */
function ffn_home_canonical_url( $canonical_url, $post ) {
	if ( (int) $post->ID === (int) get_option( 'page_on_front' ) ) {
		return ffn_home_url();
	}
	return $canonical_url;
}
add_filter( 'get_canonical_url', 'ffn_home_canonical_url', 10, 2 );

/**
 * Flush rewrite rules once after theme activation.
 *
 * @return void
 */
function ffn_flush_rewrite_rules_on_activation(): void {
	ffn_add_rewrite_rules();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'ffn_flush_rewrite_rules_on_activation' );

/**
 * Flush rewrite rules once after a theme update that changed them.
 *
 * WordPress stores the rules in the database and an update does not fire
 * after_switch_theme, so new URLs would answer 404 until someone saved the
 * permalink settings.
 *
 * @return void
 */
function ffn_flush_rewrite_rules_on_update(): void {
	if ( FFN_REWRITE_VERSION === get_option( 'ffn_rewrite_version' ) ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'ffn_rewrite_version', FFN_REWRITE_VERSION );
}
add_action( 'wp_loaded', 'ffn_flush_rewrite_rules_on_update' );
