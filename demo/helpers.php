<?php
/**
 * What seed.php and seed-shop.php share: finding what they made before, and
 * importing images.
 *
 * @package Plastc
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

const PLASTC_DEMO_KEY = '_plastc_demo_key';

/**
 * Stops the script when a WordPress call returns an error.
 *
 * @param mixed $result Result of the call.
 * @return mixed The result.
 */
function plastc_demo_check( $result ) {
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	return $result;
}

/**
 * Finds a post that an earlier run created.
 *
 * @param string $key  Demo key.
 * @param string $type Post type.
 * @return int Post ID, or 0.
 */
function plastc_demo_find( $key, $type ) {
	$ids = get_posts(
		array(
			'post_type'   => $type,
			'post_status' => 'any',
			'meta_key'    => PLASTC_DEMO_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Moves a date of the demo content forward by whole weeks, so that the content
 * stays recent and every date keeps its weekday.
 *
 * @param string $date Date as written in the content, 'Y-m-d H:i:s'.
 * @return string
 */
function plastc_demo_date( $date ) {
	// The day after the newest date written in the content, so that nothing lands in the future.
	$newest = new DateTimeImmutable( '2026-12-19', wp_timezone() );
	$today  = new DateTimeImmutable( 'today', wp_timezone() );
	$weeks  = max( 0, intdiv( (int) $newest->diff( $today )->format( '%r%a' ), 7 ) );

	return ( new DateTimeImmutable( $date, wp_timezone() ) )->modify( "+{$weeks} weeks" )->format( 'Y-m-d H:i:s' );
}

/**
 * Imports a file from media/, replacing the attachment when the file has changed.
 *
 * @param string $file File name.
 * @param string $alt  Alternative text.
 * @return int Attachment ID.
 */
function plastc_demo_media( $file, $alt ) {
	$source = __DIR__ . '/media/' . $file;
	if ( ! is_readable( $source ) ) {
		WP_CLI::error( 'Missing image: media/' . $file );
	}
	$hash = md5_file( $source );
	$key  = 'media:' . $file;
	$id   = plastc_demo_find( $key, 'attachment' );

	if ( $id && ( get_post_meta( $id, '_plastc_demo_hash', true ) !== $hash || ! file_exists( get_attached_file( $id ) ) ) ) {
		wp_delete_attachment( $id, true );
		$id = 0;
	}

	if ( ! $id ) {
		$temp = wp_tempnam( $file );
		copy( $source, $temp );
		// Scaling is the slowest part of the seed in Playground, and these images are small enough to load as they are.
		add_filter( 'intermediate_image_sizes_advanced', '__return_empty_array' );
		$id = plastc_demo_check(
			media_handle_sideload(
				array(
					'name'     => basename( $file ),
					'tmp_name' => $temp,
				),
				0,
				pathinfo( $file, PATHINFO_FILENAME )
			)
		);
		remove_filter( 'intermediate_image_sizes_advanced', '__return_empty_array' );
		update_post_meta( $id, PLASTC_DEMO_KEY, $key );
		update_post_meta( $id, '_plastc_demo_hash', $hash );
	}

	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}
