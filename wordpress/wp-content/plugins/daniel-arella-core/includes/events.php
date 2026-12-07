<?php
/**
 * Upcoming and past activities, and where sharing applies (docs/04 section 6).
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Start-date meta key of a dated type, or '' for undated types.
 *
 * @param string $type Post type.
 * @return string
 */
function da_core_start_date_key( string $type ): string {
	$keys = array(
		'event'    => 'event_start_date',
		'workshop' => 'workshop_start_date',
	);
	return $keys[ $type ] ?? '';
}

/**
 * Today in the site's timezone, Y-m-d.
 *
 * @return string
 */
function da_core_today(): string {
	return current_time( 'Y-m-d' );
}

/**
 * Whether an event or a workshop starts today or later.
 *
 * @param int|WP_Post $post Post.
 * @return bool
 */
function da_core_is_upcoming( $post ): bool {
	$post = get_post( $post );
	if ( ! $post ) {
		return false;
	}
	$key = da_core_start_date_key( $post->post_type );
	if ( '' === $key ) {
		return false;
	}
	$start = (string) get_post_meta( $post->ID, $key, true );
	return '' !== $start && $start >= da_core_today();
}

/**
 * Share applies to books and articles always, to events and workshops only
 * while upcoming.
 *
 * @param int|WP_Post $post Post.
 * @return bool
 */
function da_core_share_enabled( $post ): bool {
	$post = get_post( $post );
	if ( ! $post ) {
		return false;
	}
	if ( in_array( $post->post_type, array( 'book', 'post' ), true ) ) {
		return true;
	}
	return da_core_is_upcoming( $post );
}

/**
 * Event and workshop archives: upcoming first (soonest first), then past
 * (latest first). Undated items go last.
 *
 * @param WP_Query $query Query.
 */
function da_core_dated_archive_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( array( 'event', 'workshop' ) ) ) {
		return;
	}
	$query->set( 'da_dated_order', da_core_start_date_key( (string) $query->get( 'post_type' ) ) );
}
add_action( 'pre_get_posts', 'da_core_dated_archive_query' );

/**
 * SQL for the dated order.
 *
 * @param array<string, string> $clauses Query clauses.
 * @param WP_Query              $query   Query.
 * @return array<string, string>
 */
function da_core_dated_archive_clauses( array $clauses, WP_Query $query ): array {
	$key = (string) $query->get( 'da_dated_order' );
	if ( '' === $key ) {
		return $clauses;
	}
	global $wpdb;
	$today              = da_core_today();
	$clauses['join']   .= $wpdb->prepare( " LEFT JOIN {$wpdb->postmeta} AS da_start ON ( da_start.post_id = {$wpdb->posts}.ID AND da_start.meta_key = %s )", $key );
	$clauses['orderby'] = $wpdb->prepare(
		"CASE WHEN da_start.meta_value IS NULL OR da_start.meta_value = '' THEN 2 WHEN da_start.meta_value >= %s THEN 0 ELSE 1 END ASC, CASE WHEN da_start.meta_value >= %s THEN da_start.meta_value END ASC, da_start.meta_value DESC, {$wpdb->posts}.post_date DESC",
		$today,
		$today
	);
	return $clauses;
}
add_filter( 'posts_clauses', 'da_core_dated_archive_clauses', 10, 2 );
