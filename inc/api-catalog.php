<?php
/**
 * API discovery: API Catalog, OpenAPI description, health status.
 *
 * - /.well-known/api-catalog is an RFC 9727 linkset for the public
 *   WordPress REST API.
 * - /.well-known/openapi.json describes the anonymous read endpoints. It is
 *   built from the routes WordPress has registered, so parameters match the
 *   running site and removed routes are never listed.
 * - /health reports that WordPress answers requests.
 *
 * The rewrite rules live in inc/rewrite.php.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the API discovery query var.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_api_catalog_query_vars( array $vars ): array {
	$vars[] = 'ffn_api_catalog';
	return $vars;
}
add_filter( 'query_vars', 'ffn_api_catalog_query_vars' );

/**
 * Build the RFC 9727 linkset.
 *
 * service-doc points to /llms.txt: it exists on every site, while a starter
 * page would be missing on sites that were set up before it was added.
 *
 * @return array<string, mixed>
 */
function ffn_api_catalog(): array {
	$link = static function ( string $path, string $type ): array {
		return array(
			array(
				'href' => esc_url_raw( home_url( $path ) ),
				'type' => $type,
			),
		);
	};

	return array(
		'linkset' => array(
			array(
				'anchor'       => esc_url_raw( rest_url( 'wp/v2/' ) ),
				'service-desc' => $link( '/.well-known/openapi.json', 'application/vnd.oai.openapi+json' ),
				'service-doc'  => $link( '/llms.txt', 'text/plain' ),
				'status'       => $link( '/health', 'application/health+json' ),
			),
		),
	);
}

/**
 * Reduce a WordPress argument definition to plain JSON Schema.
 *
 * Drops callbacks and the boolean "required" flag, which OpenAPI keeps on
 * the parameter instead.
 *
 * @param array<string, mixed> $definition REST argument definition.
 * @return array<string, mixed>
 */
function ffn_openapi_schema( array $definition ): array {
	$schema = array_intersect_key( $definition, array_flip( rest_get_allowed_schema_keywords() ) );

	foreach ( array( 'items', 'additionalProperties' ) as $keyword ) {
		if ( isset( $schema[ $keyword ] ) && is_array( $schema[ $keyword ] ) ) {
			$schema[ $keyword ] = ffn_openapi_schema( $schema[ $keyword ] );
		}
	}
	foreach ( array( 'properties', 'patternProperties', 'oneOf', 'anyOf' ) as $keyword ) {
		if ( isset( $schema[ $keyword ] ) && is_array( $schema[ $keyword ] ) ) {
			$schema[ $keyword ] = array_map( 'ffn_openapi_schema', $schema[ $keyword ] );
		}
	}
	if ( isset( $schema['enum'] ) ) {
		$schema['enum'] = array_values( $schema['enum'] );
	}

	return $schema;
}

/**
 * Query parameters of a registered GET route.
 *
 * @param array<int, array<string, mixed>> $handlers Route handlers.
 * @return array<int, array<string, mixed>>|null Null when the route has no GET handler.
 */
function ffn_openapi_parameters( array $handlers ): ?array {
	foreach ( $handlers as $handler ) {
		if ( empty( $handler['methods']['GET'] ) ) {
			continue;
		}
		$parameters = array();
		foreach ( $handler['args'] ?? array() as $name => $definition ) {
			$schema    = ffn_openapi_schema( $definition );
			$parameter = array(
				'name'     => (string) $name,
				'in'       => 'query',
				'required' => ! empty( $definition['required'] ),
			);
			if ( isset( $schema['description'] ) ) {
				$parameter['description'] = ffn_plain_text( (string) $schema['description'] );
				unset( $schema['description'] );
			}
			// WordPress reads lists as comma-separated values.
			if ( in_array( 'array', (array) ( $schema['type'] ?? array() ), true ) ) {
				$parameter['style']   = 'form';
				$parameter['explode'] = false;
			}
			$parameter['schema'] = (object) $schema;
			$parameters[]        = $parameter;
		}
		return $parameters;
	}
	return null;
}

/**
 * Build the OpenAPI 3.1 description of the public REST endpoints.
 *
 * @return array<string, mixed>
 */
function ffn_openapi_document(): array {
	$operations = array(
		'/'            => array( 'getApiIndex', 'API index: site details and available routes.', 'object' ),
		'/wp/v2/posts' => array( 'listPosts', 'Published blog posts.', 'array' ),
		'/wp/v2/pages' => array( 'listPages', 'Published pages.', 'array' ),
	);

	$routes = rest_get_server()->get_routes();
	$paths  = array();
	foreach ( $operations as $route => list( $operation_id, $summary, $type ) ) {
		$parameters = isset( $routes[ $route ] ) ? ffn_openapi_parameters( $routes[ $route ] ) : null;
		if ( null === $parameters ) {
			continue;
		}
		$schema = array( 'type' => $type );
		if ( 'array' === $type ) {
			$schema['items'] = array( 'type' => 'object' );
		}
		$responses = array(
			'200' => array(
				'description' => $summary,
				'content'     => array( 'application/json' => array( 'schema' => $schema ) ),
			),
		);
		if ( 'array' === $type ) {
			$responses['400'] = array( 'description' => 'Invalid parameter.' );
		}

		$paths[ '/' . rest_get_url_prefix() . $route ] = array(
			'get' => array(
				'operationId' => $operation_id,
				'summary'     => $summary,
				'parameters'  => $parameters,
				'responses'   => $responses,
			),
		);
	}

	return array(
		'openapi' => '3.1.0',
		'info'    => array(
			'title'       => ffn_plain_text( (string) get_bloginfo( 'name' ) ) . ' — WordPress REST API',
			'version'     => (string) FETCHFOLIO_NEXT_VERSION,
			'description' => 'Public read access to published posts and pages. Values that expose unpublished data, such as context=edit, require authentication.',
		),
		'servers' => array( array( 'url' => esc_url_raw( untrailingslashit( home_url() ) ) ) ),
		'paths'   => $paths,
	);
}

/**
 * Serve the API discovery documents.
 *
 * @return void
 */
function ffn_serve_api_catalog(): void {
	switch ( (string) get_query_var( 'ffn_api_catalog' ) ) {
		case 'catalog':
			// RFC 9727 asks for this relation in the response to HEAD requests.
			header( 'Link: <' . esc_url_raw( home_url( '/.well-known/api-catalog' ) ) . '>; rel="api-catalog"' );
			ffn_json_document_response( ffn_api_catalog(), 'application/linkset+json; profile="https://www.rfc-editor.org/info/rfc9727"' );
			break;

		case 'openapi':
			ffn_json_document_response( ffn_openapi_document(), 'application/vnd.oai.openapi+json' );
			break;

		case 'health':
			ffn_json_document_response( array( 'status' => 'ok' ), 'application/health+json' );
			break;
	}
}
add_action( 'template_redirect', 'ffn_serve_api_catalog', 0 );
