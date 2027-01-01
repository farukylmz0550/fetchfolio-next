<?php
/**
 * Agent Skills discovery at /.well-known/agent-skills/.
 *
 * Publishes the bundled SKILL.md and an index that follows the Agent Skills
 * discovery draft v0.2.0
 * (https://github.com/cloudflare/agent-skills-discovery-rfc). The digest and
 * the description are read from the file itself, so they never go stale.
 *
 * The rewrite rules live in inc/rewrite.php.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Agent Skills query var.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_agent_skills_query_vars( array $vars ): array {
	$vars[] = 'ffn_agent_skills';
	return $vars;
}
add_filter( 'query_vars', 'ffn_agent_skills_query_vars' );

/**
 * Path of the bundled skill file.
 *
 * @return string
 */
function ffn_agent_skill_path(): string {
	return get_template_directory() . '/assets/agent-skills/fetchfolio-next-site/SKILL.md';
}

/**
 * Build the discovery index.
 *
 * @return array<string, mixed>
 */
function ffn_agent_skills_index(): array {
	$path   = ffn_agent_skill_path();
	$skills = array();
	if ( is_readable( $path ) ) {
		preg_match( '/^description:\s*(.+)$/m', (string) file_get_contents( $path ), $match );
		$skills[] = array(
			'name'        => 'fetchfolio-next-site',
			'type'        => 'skill-md',
			'description' => trim( $match[1] ?? '' ),
			'url'         => esc_url_raw( home_url( '/.well-known/agent-skills/fetchfolio-next-site/SKILL.md' ) ),
			'digest'      => 'sha256:' . hash_file( 'sha256', $path ),
		);
	}

	return array(
		'$schema' => 'https://schemas.agentskills.io/discovery/0.2.0/schema.json',
		'skills'  => $skills,
	);
}

/**
 * Serve the discovery index and the skill file.
 *
 * @return void
 */
function ffn_serve_agent_skills(): void {
	$document = (string) get_query_var( 'ffn_agent_skills' );
	if ( 'index' === $document ) {
		ffn_json_document_response( ffn_agent_skills_index(), 'application/json' );
	}
	if ( 'skill' !== $document ) {
		return;
	}

	$path = ffn_agent_skill_path();
	if ( ! is_readable( $path ) ) {
		ffn_markdown_not_found();
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/markdown; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );
	// Sent byte for byte: clients verify the digest from the index.
	readfile( $path );
	exit;
}
add_action( 'template_redirect', 'ffn_serve_agent_skills', 0 );
