<?php
/**
 * Upload-time image alt text defaults.
 *
 * A filename-derived default only: it is never presented as image
 * understanding, and user-defined alt text is never overwritten.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Humanize an attachment filename into alt text.
 *
 * Splits on separators, drops numeric-only fragments, and requires at
 * least one word of four or more letters — otherwise the filename is
 * treated as meaningless (IMG_0042, DSCN1234) and nothing is generated.
 *
 * @param string $filename File name without extension.
 * @return string Alt text, or an empty string when meaningless.
 */
function ffn_image_alt_from_filename( string $filename ): string {
	$stem  = rawurldecode( $filename );
	$stem  = (string) preg_replace( '/[-_+.]+/', ' ', $stem );
	$words = preg_split( '/\s+/', trim( $stem ) );
	if ( ! is_array( $words ) ) {
		return '';
	}

	$kept       = array();
	$meaningful = false;
	foreach ( $words as $word ) {
		$word = trim( (string) preg_replace( '/\d+$/', '', $word ) );
		if ( '' === $word ) {
			continue;
		}
		$kept[] = $word;
		if ( preg_match( '/\p{L}{4,}/u', $word ) ) {
			$meaningful = true;
		}
	}

	if ( ! $meaningful ) {
		return '';
	}
	return ffn_plain_text( implode( ' ', $kept ) );
}

/**
 * Give freshly uploaded images alt text derived from their filename.
 *
 * Runs once, at upload: user-defined alt text (including a deliberately
 * empty one) is never touched afterwards, and this default is a plain
 * filename transformation — it is not image understanding.
 *
 * @param int $post_id Attachment ID.
 * @return void
 */
function ffn_default_image_alt( int $post_id ): void {
	if ( 'attachment' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( '' !== trim( (string) get_post_meta( $post_id, '_wp_attachment_image_alt', true ) ) ) {
		return;
	}

	$file   = get_attached_file( $post_id );
	$stem   = $file ? (string) pathinfo( $file, PATHINFO_FILENAME ) : '';
	$alt    = ffn_image_alt_from_filename( $stem );
	if ( '' === $alt ) {
		$alt = __( 'Image', 'fetchfolio-next' );
	}
	update_post_meta( $post_id, '_wp_attachment_image_alt', $alt );
}
add_action( 'add_attachment', 'ffn_default_image_alt' );
