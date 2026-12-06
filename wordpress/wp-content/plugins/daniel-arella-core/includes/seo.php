<?php
/**
 * First-party SEO document. The plugin builds it, the theme prints it.
 *
 * Title pattern, descriptions, Open Graph and Twitter fields follow the
 * static mock's heads (docs/25).
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Archive descriptions from the mock's index pages.
 *
 * @param string $type Post type ('post' for /blog/).
 * @return string
 */
function da_core_archive_description( string $type ): string {
	$copy = array(
		'poem'     => __( 'Archivo de poemas de Daniel Arella.', 'daniel-arella' ),
		'book'     => __( 'Libros y ediciones vinculadas a la obra de Daniel Arella, con fichas editoriales, referencias y descargas cuando aplican.', 'daniel-arella' ),
		'essay'    => __( 'Archivo de ensayos de Daniel Arella.', 'daniel-arella' ),
		'story'    => __( 'Archivo de relatos de Daniel Arella.', 'daniel-arella' ),
		'workshop' => __( 'Archivo y agenda de talleres de Daniel Arella.', 'daniel-arella' ),
		'event'    => __( 'Presentaciones, lecturas y eventos con Daniel Arella.', 'daniel-arella' ),
		'post'     => __( 'Artículos, reflexiones y notas de Daniel Arella.', 'daniel-arella' ),
	);
	return $copy[ $type ] ?? '';
}

/**
 * Owner-written description of a single: the SEO description, else the
 * excerpt where the type has one. '' when neither exists.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function da_core_post_description( WP_Post $post ): string {
	$seo = trim( (string) get_post_meta( $post->ID, '_da_seo_description', true ) );
	if ( '' !== $seo ) {
		return $seo;
	}
	if ( post_type_supports( $post->post_type, 'excerpt' ) && '' !== trim( $post->post_excerpt ) ) {
		return wp_strip_all_tags( $post->post_excerpt );
	}
	return '';
}

/**
 * Default description of a single when no SEO description or excerpt exists.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function da_core_single_description( WP_Post $post ): string {
	$title = wp_strip_all_tags( get_the_title( $post ) );
	switch ( $post->post_type ) {
		case 'book':
			/* translators: %s: book title. */
			return sprintf( __( 'Ficha editorial del libro %s, de Daniel Arella.', 'daniel-arella' ), $title );
		case 'poem':
			/* translators: %s: poem title. */
			return sprintf( __( 'Poema %s de Daniel Arella.', 'daniel-arella' ), $title );
		case 'essay':
			/* translators: %s: essay title. */
			return sprintf( __( 'Ensayo %s de Daniel Arella.', 'daniel-arella' ), $title );
		case 'story':
			/* translators: %s: story title. */
			return sprintf( __( 'Relato %s de Daniel Arella.', 'daniel-arella' ), $title );
		case 'workshop':
			/* translators: %s: workshop title. */
			return sprintf( __( 'Taller %s de Daniel Arella.', 'daniel-arella' ), $title );
		case 'event':
			/* translators: %s: event title. */
			return sprintf( __( 'Ficha de %s con Daniel Arella.', 'daniel-arella' ), $title );
		case 'post':
			/* translators: %s: article title. */
			return sprintf( __( 'Artículo %s de Daniel Arella.', 'daniel-arella' ), $title );
		default:
			return da_core_site_description();
	}
}

/**
 * Site sentence: the tagline, or the mock's description.
 *
 * @return string
 */
function da_core_site_description(): string {
	$tagline = (string) get_bloginfo( 'description' );
	return '' !== $tagline ? $tagline : DA_CORE_SITE_DESCRIPTION;
}

/**
 * "{label} | {site}" or the site name alone.
 *
 * @param string $label Page label.
 * @return string
 */
function da_core_seo_title( string $label ): string {
	$site = (string) get_bloginfo( 'name' );
	return '' === $label ? $site : $label . ' | ' . $site;
}

/**
 * Robots directive for the current request.
 *
 * @param bool $indexable Whether this view may be indexed.
 * @return string
 */
function da_core_seo_robots( bool $indexable ): string {
	if ( ! get_option( 'blog_public' ) ) {
		return 'noindex, nofollow';
	}
	return $indexable ? 'index, follow, max-image-preview:large' : 'noindex, follow';
}

/**
 * Share image of a single: SEO image, else featured image.
 *
 * @param WP_Post $post Post.
 * @return array{url:string, alt:string}
 */
function da_core_seo_image( WP_Post $post ): array {
	$id = (int) get_post_meta( $post->ID, '_da_seo_image', true );
	if ( ! $id ) {
		$id = (int) get_post_thumbnail_id( $post );
	}
	$url = $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( '' === $url ) {
		return array(
			'url' => '',
			'alt' => '',
		);
	}
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	if ( '' === $alt && 'book' === $post->post_type ) {
		/* translators: %s: book title. */
		$alt = sprintf( __( 'Portada de %s', 'daniel-arella' ), wp_strip_all_tags( get_the_title( $post ) ) );
	}
	return array(
		'url' => $url,
		'alt' => $alt,
	);
}

/**
 * Build the SEO document for a post, or for the current main query.
 *
 * @param WP_Post|null $post A single to describe; null for the current request.
 * @return array{title:string, description:string, canonical:string, robots:string, og:array<string, string>, twitter:array<string, string>}
 */
function da_core_seo_document( ?WP_Post $post = null ): array {
	$indexable   = true;
	$image       = array(
		'url' => '',
		'alt' => '',
	);
	$type        = 'website';
	$label       = '';
	$description = da_core_site_description();
	$canonical   = '';

	if ( null === $post && ( is_singular() && ! is_front_page() ) ) {
		$post = get_queried_object() instanceof WP_Post ? get_queried_object() : null;
	}

	if ( $post instanceof WP_Post ) {
		$custom      = trim( (string) get_post_meta( $post->ID, '_da_seo_title', true ) );
		$label       = '' !== $custom ? $custom : wp_strip_all_tags( get_the_title( $post ) );
		$own         = da_core_post_description( $post );
		$description = '' !== $own ? $own : da_core_single_description( $post );
		$canonical   = (string) get_permalink( $post );
		$indexable   = ! get_post_meta( $post->ID, '_da_seo_noindex', true ) && 'publish' === $post->post_status;
		$image       = da_core_seo_image( $post );
		$type        = 'page' === $post->post_type ? 'website' : 'article';
	} elseif ( is_front_page() && 'post' !== get_query_var( 'post_type' ) ) {
		$canonical = home_url( '/' );
		$front     = get_queried_object();
		if ( $front instanceof WP_Post ) {
			$seo         = trim( (string) get_post_meta( $front->ID, '_da_seo_description', true ) );
			$description = '' !== $seo ? $seo : $description;
			$image       = da_core_seo_image( $front );
		}
	} elseif ( is_home() ) {
		$label       = __( 'Blog', 'daniel-arella' );
		$description = da_core_archive_description( 'post' );
		$paged       = max( 1, (int) get_query_var( 'paged' ) );
		$canonical   = home_url( user_trailingslashit( 1 === $paged ? 'blog' : 'blog/page/' . $paged ) );
	} elseif ( is_post_type_archive() ) {
		$type_key    = (string) get_query_var( 'post_type' );
		$object      = get_post_type_object( $type_key );
		$label       = $object ? $object->labels->name : '';
		$description = da_core_archive_description( $type_key );
		$canonical   = (string) get_post_type_archive_link( $type_key );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term        = get_queried_object();
		$label       = $term instanceof WP_Term ? $term->name : '';
		$description = $term instanceof WP_Term && '' !== trim( $term->description ) ? wp_strip_all_tags( $term->description ) : $description;
		$canonical   = $term instanceof WP_Term ? (string) get_term_link( $term ) : '';
	} elseif ( is_search() ) {
		$label     = __( 'Búsqueda', 'daniel-arella' );
		$indexable = false;
	} elseif ( is_404() ) {
		$label     = '404';
		$indexable = false;
	}

	$title = da_core_seo_title( $label );
	$og    = array(
		'og:locale'      => 'es_VE',
		'og:type'        => $type,
		'og:site_name'   => (string) get_bloginfo( 'name' ),
		'og:title'       => $title,
		'og:description' => $description,
	);
	if ( '' !== $canonical ) {
		$og['og:url'] = $canonical;
	}
	$twitter = array(
		'twitter:card'        => '' !== $image['url'] ? 'summary_large_image' : 'summary',
		'twitter:title'       => $title,
		'twitter:description' => $description,
	);
	if ( '' !== $image['url'] ) {
		$og['og:image']           = $image['url'];
		$twitter['twitter:image'] = $image['url'];
		if ( '' !== $image['alt'] ) {
			$og['og:image:alt']           = $image['alt'];
			$twitter['twitter:image:alt'] = $image['alt'];
		}
	}

	return array(
		'title'       => $title,
		'description' => $description,
		'canonical'   => $canonical,
		'robots'      => da_core_seo_robots( $indexable ),
		'og'          => $og,
		'twitter'     => $twitter,
	);
}
