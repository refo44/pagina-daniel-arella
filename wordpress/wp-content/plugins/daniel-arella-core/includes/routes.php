<?php
/**
 * Public routes (ADR 0012, ADR 0017, ADR 0023, ADR 0025, docs/15).
 *
 * Articles: /blog/{slug}/ and the listing at /blog/. Feeds, date archives
 * and author archives answer 404. The native sitemap is the only one.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Article permalink structure set at activation.
 */
const DA_CORE_PERMALINK_STRUCTURE = '/blog/%postname%/';

/**
 * /blog/ and its pages are the posts listing (home.html). No Page is needed.
 */
function da_core_blog_rewrites(): void {
	add_rewrite_rule( '^blog/?$', 'index.php?post_type=post', 'top' );
	add_rewrite_rule( '^blog/page/([0-9]{1,})/?$', 'index.php?post_type=post&paged=$matches[1]', 'top' );
}
add_action( 'init', 'da_core_blog_rewrites' );

/**
 * Query vars that open a feed, a date archive or an author archive.
 *
 * @return string[]
 */
function da_core_closed_query_vars(): array {
	return array( 'feed', 'withcomments', 'withoutcomments', 'year', 'monthnum', 'day', 'm', 'w', 'author', 'author_name' );
}

/**
 * Turn closed routes into a real 404 before WordPress queries.
 *
 * @param array<string, mixed> $query_vars Parsed request.
 * @return array<string, mixed>
 */
function da_core_close_routes( array $query_vars ): array {
	if ( is_admin() ) {
		return $query_vars;
	}
	foreach ( da_core_closed_query_vars() as $var ) {
		if ( isset( $query_vars[ $var ] ) && '' !== $query_vars[ $var ] ) {
			return array( 'error' => '404' );
		}
	}
	return $query_vars;
}
add_filter( 'request', 'da_core_close_routes', 20 );

/**
 * The head announces no RSS or Atom.
 */
function da_core_remove_feed_links(): void {
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_theme_support( 'automatic-feed-links' );
}
add_action( 'after_setup_theme', 'da_core_remove_feed_links', 99 );

/**
 * No user list in the sitemap: author archives are not public.
 *
 * @param WP_Sitemaps_Provider|false $provider Provider.
 * @param string                     $name     Provider name.
 * @return WP_Sitemaps_Provider|false
 */
function da_core_sitemap_providers( $provider, string $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'da_core_sitemap_providers', 10, 2 );

/**
 * A sitemap request is not a 404 because no post matched it. Since WP 7.x a
 * sitemap query is not is_home(), so a site with nothing published yet would
 * answer the index with 404. The sitemap server still answers 404 for a
 * provider or page that does not exist.
 *
 * @param bool     $preempt  Whether to skip core 404 handling.
 * @param WP_Query $wp_query Main query.
 * @return bool
 */
function da_core_sitemap_not_404( $preempt, WP_Query $wp_query ): bool {
	return $wp_query->is_sitemap() ? true : (bool) $preempt;
}
add_filter( 'pre_handle_404', 'da_core_sitemap_not_404', 10, 2 );
