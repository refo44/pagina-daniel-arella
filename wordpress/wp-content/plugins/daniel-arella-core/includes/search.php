<?php
/**
 * Archivo search (ADR 0022): /archivo/?q= queries the database.
 *
 * The query matches the title or a topic or period name of published poems,
 * essays, stories and articles, without accents or case. Books, workshops,
 * events and pages stay out. An empty query lists that corpus.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Types the Archivo lists.
 *
 * @return string[]
 */
function da_core_archive_types(): array {
	return array( 'poem', 'essay', 'story', 'post' );
}

/**
 * Taxonomies whose names the Archivo search matches.
 *
 * @return string[]
 */
function da_core_archive_search_taxonomies(): array {
	return array( 'topic', 'period' );
}

/**
 * Items per Archivo page.
 *
 * @return int
 */
function da_core_archive_per_page(): int {
	return 24;
}

/**
 * Lowercase without accents.
 *
 * @param string $text Text.
 * @return string
 */
function da_core_normalize( string $text ): string {
	return mb_strtolower( remove_accents( wp_strip_all_tags( $text ) ), 'UTF-8' );
}

/**
 * Words of a query, normalized.
 *
 * @param string $q Query.
 * @return string[]
 */
function da_core_search_words( string $q ): array {
	$words = preg_split( '/\s+/u', da_core_normalize( $q ) );
	return array_values( array_filter( (array) $words, 'strlen' ) );
}

/**
 * Published Archivo items, as WP_Query sees them.
 *
 * @param string $q     Query; empty lists the whole corpus.
 * @param int    $paged Page, from 1.
 * @return WP_Query
 */
function da_core_archive_search( string $q, int $paged = 1 ): WP_Query {
	$args  = array(
		'post_type'           => da_core_archive_types(),
		'post_status'         => 'publish',
		'posts_per_page'      => da_core_archive_per_page(),
		'paged'               => max( 1, $paged ),
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => false,
	);
	$words = da_core_search_words( $q );
	if ( $words ) {
		$ids              = da_core_archive_matches( $words );
		$args['post__in'] = $ids ? $ids : array( 0 );
	}
	return new WP_Query( $args );
}

/**
 * IDs of published items whose title or topic or period names contain every
 * word.
 *
 * @param string[] $words Normalized words.
 * @return int[]
 */
function da_core_archive_matches( array $words ): array {
	$ids = get_posts(
		array(
			'post_type'              => da_core_archive_types(),
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
		)
	);
	if ( ! $ids ) {
		return array();
	}
	// get_the_title() on a cold cache queries once per id. Prime the posts
	// in one query; terms are loaded next, meta is unused.
	_prime_post_caches( $ids, false, false );
	update_object_term_cache( $ids, da_core_archive_types() );

	$matches = array();
	foreach ( $ids as $id ) {
		$haystack = get_the_title( $id );
		foreach ( da_core_archive_search_taxonomies() as $taxonomy ) {
			$terms = get_the_terms( $id, $taxonomy );
			if ( is_array( $terms ) ) {
				$haystack .= ' ' . implode( ' ', wp_list_pluck( $terms, 'name' ) );
			}
		}
		$haystack = da_core_normalize( $haystack );
		$found    = true;
		foreach ( $words as $word ) {
			if ( ! str_contains( $haystack, $word ) ) {
				$found = false;
				break;
			}
		}
		if ( $found ) {
			$matches[] = (int) $id;
		}
	}
	return $matches;
}

/**
 * Declare the q query var.
 *
 * @param string[] $vars Public query vars.
 * @return string[]
 */
function da_core_search_query_var( array $vars ): array {
	$vars[] = 'q';
	return $vars;
}
add_filter( 'query_vars', 'da_core_search_query_var' );

/**
 * Keep q only on the Archivo page, so ?q= elsewhere (the front page among
 * them) does not change which template answers.
 *
 * @param array<string, mixed> $query_vars Parsed request.
 * @return array<string, mixed>
 */
function da_core_search_request( array $query_vars ): array {
	if ( isset( $query_vars['q'] ) && 'archivo' !== ( $query_vars['pagename'] ?? '' ) ) {
		unset( $query_vars['q'] );
	}
	return $query_vars;
}
add_filter( 'request', 'da_core_search_request' );

/**
 * The Archivo query of the current request.
 *
 * @return WP_Query
 */
function da_core_current_archive_search(): WP_Query {
	$q     = get_query_var( 'q' );
	$paged = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ), 1 );
	return da_core_archive_search( is_string( $q ) ? sanitize_text_field( wp_unslash( $q ) ) : '', $paged );
}
