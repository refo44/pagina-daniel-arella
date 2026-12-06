<?php
/**
 * Comments only on book and post, all held for moderation (docs/04 section 8).
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Types that accept comments.
 *
 * @return string[]
 */
function da_core_comment_types(): array {
	return array( 'book', 'post' );
}

/**
 * Closed everywhere but on books and articles.
 *
 * @param bool        $open    Core decision.
 * @param int|WP_Post $post_id Post.
 * @return bool
 */
function da_core_comments_open( $open, $post_id ): bool {
	$type = get_post_type( $post_id );
	return $open && in_array( $type, da_core_comment_types(), true );
}
add_filter( 'comments_open', 'da_core_comments_open', 10, 2 );
add_filter( 'pings_open', '__return_false' );

/**
 * Every new comment waits for approval. Spam and trash keep their verdict.
 *
 * @param int|string|WP_Error $approved Core verdict.
 * @return int|string|WP_Error
 */
function da_core_hold_comments( $approved ) {
	if ( is_wp_error( $approved ) || in_array( $approved, array( 'spam', 'trash' ), true ) ) {
		return $approved;
	}
	return 0;
}
add_filter( 'pre_comment_approved', 'da_core_hold_comments', 99 );
