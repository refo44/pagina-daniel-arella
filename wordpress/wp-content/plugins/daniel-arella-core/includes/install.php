<?php
/**
 * Activation and deactivation. The only place that writes rewrite rules.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Activate: routes, capabilities, installer leftovers, one flush.
 * Seeds no works and no terms.
 */
function da_core_activate(): void {
	global $wp_rewrite;

	// Structure first: types and taxonomies add their permastructs only
	// when pretty permalinks are on.
	update_option( 'permalink_structure', DA_CORE_PERMALINK_STRUCTURE );
	$wp_rewrite->init();

	da_core_register_taxonomies();
	da_core_register_post_types();
	da_core_blog_rewrites();
	da_core_llms_rewrite();

	da_core_grant_capabilities();
	da_core_retire_factory_content();

	flush_rewrite_rules();
}

/**
 * Deactivate: drop the plugin's routes from the stored rules.
 *
 * The deactivation hook runs while this request still has the custom types,
 * taxonomies and extra rules registered. Flushing first would write those
 * same rules back, including /llms.txt. Native post, page, category and
 * post_tag stay registered.
 *
 * Once WP_Rewrite::rewrite_rules() has run in this request, it has copied
 * every permastruct's generated rules into extra_rules_top, and
 * unregister_post_type() removes only the archive rules from there. The
 * rules under the plugin's slugs go explicitly.
 */
function da_core_deactivate(): void {
	global $wp_rewrite;

	$slugs = array();
	foreach ( array_merge( da_core_post_types(), da_core_taxonomies() ) as $def ) {
		$slugs[] = preg_quote( trim( (string) $def['slug'], '/' ), '#' );
	}

	foreach ( array_keys( da_core_post_types() ) as $type ) {
		unregister_post_type( $type );
	}
	foreach ( array_keys( da_core_taxonomies() ) as $taxonomy ) {
		unregister_taxonomy( $taxonomy );
	}

	unset(
		$wp_rewrite->extra_rules_top['^llms\.txt$'],
		$wp_rewrite->extra_rules_top['^blog/?$'],
		$wp_rewrite->extra_rules_top['^blog/page/([0-9]{1,})/?$']
	);
	$pattern = '#^\^?(?:' . implode( '|', $slugs ) . ')/#';
	foreach ( array_keys( $wp_rewrite->extra_rules_top ) as $regex ) {
		if ( preg_match( $pattern, $regex ) ) {
			unset( $wp_rewrite->extra_rules_top[ $regex ] );
		}
	}

	flush_rewrite_rules();
}

/**
 * Whether a post is still exactly as wp_install_defaults() left it:
 * the installer's slug and title, and never modified after creation.
 *
 * @param WP_Post $post  Post.
 * @param string  $title Installer title.
 * @return bool
 */
function da_core_is_untouched_default( WP_Post $post, string $title ): bool {
	return $title === $post->post_title
		&& 'publish' === $post->post_status
		&& strtotime( $post->post_modified_gmt ) <= strtotime( $post->post_date_gmt );
}

/**
 * Move Hello world, Sample Page and the sample comment to the trash while
 * they are still the installer's defaults. Edited content stays.
 */
function da_core_retire_factory_content(): void {
	$defaults = array(
		array( 'post', 'hello-world', 'Hello world!' ),
		array( 'page', 'sample-page', 'Sample Page' ),
	);
	foreach ( $defaults as list( $type, $slug, $title ) ) {
		$posts = get_posts(
			array(
				'post_type'        => $type,
				'name'             => $slug,
				'post_status'      => 'publish',
				'posts_per_page'   => 1,
				'suppress_filters' => true,
			)
		);
		if ( ! $posts || ! da_core_is_untouched_default( $posts[0], $title ) ) {
			continue;
		}
		foreach ( get_comments( array( 'post_id' => $posts[0]->ID ) ) as $comment ) {
			da_core_retire_factory_comment( $comment );
		}
		wp_trash_post( $posts[0]->ID );
	}
}

/**
 * Trash the installer's sample comment.
 *
 * @param WP_Comment $comment Comment.
 */
function da_core_retire_factory_comment( WP_Comment $comment ): void {
	if ( 'A WordPress Commenter' === $comment->comment_author && 'wapuu@wordpress.example' === $comment->comment_author_email ) {
		wp_trash_comment( $comment );
	}
}
