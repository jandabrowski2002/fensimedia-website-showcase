<?php
/**
 * Excerpt from the fensimedia-core plugin (inc/images.php). Comments translated to English.
 *
 * The client uploads photos straight from the camera (20 MP, ~10 MB each):
 * - the main file is downscaled to 2400 px on the longer side,
 * - JPEG and PNG are saved as WebP (PNG keeps its alpha channel),
 * - WebP quality 80.
 * The same core filters also apply to client-side image processing in the block editor.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'big_image_size_threshold', static fn() => 2400 );

add_filter(
	'image_editor_output_format',
	static function ( $formats ) {
		if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$formats['image/jpeg'] = 'image/webp';
			$formats['image/png']  = 'image/webp';
		}
		return $formats;
	}
);

add_filter(
	'wp_editor_set_quality',
	static fn( $quality, $mime_type ) => 'image/webp' === $mime_type ? 80 : $quality,
	10,
	2
);
