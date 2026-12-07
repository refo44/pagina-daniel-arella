<?php
/**
 * Labels, dates and summaries the presentation blocks share.
 *
 * Copy follows docs/10 and the static mock. Functions that return HTML
 * return it escaped.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Singular label of a type.
 *
 * @param string $type Post type.
 * @return string
 */
function daniel_arella_type_label( string $type ): string {
	$labels = array(
		'poem'     => __( 'Poema', 'daniel-arella' ),
		'book'     => __( 'Libro', 'daniel-arella' ),
		'essay'    => __( 'Ensayo', 'daniel-arella' ),
		'story'    => __( 'Relato', 'daniel-arella' ),
		'workshop' => __( 'Taller', 'daniel-arella' ),
		'event'    => __( 'Evento', 'daniel-arella' ),
		'post'     => __( 'Artículo', 'daniel-arella' ),
	);
	return $labels[ $type ] ?? '';
}

/**
 * Main action of a card or row (docs/10 sections 4 and 6).
 *
 * @param string $type Post type.
 * @return string
 */
function daniel_arella_read_label( string $type ): string {
	$labels = array(
		'poem'     => __( 'Leer el poema', 'daniel-arella' ),
		'book'     => __( 'Abrir el libro', 'daniel-arella' ),
		'essay'    => __( 'Leer el ensayo', 'daniel-arella' ),
		'story'    => __( 'Leer el relato', 'daniel-arella' ),
		'workshop' => __( 'Ver el taller', 'daniel-arella' ),
		'event'    => __( 'Abrir evento', 'daniel-arella' ),
		'post'     => __( 'Leer el artículo', 'daniel-arella' ),
	);
	return $labels[ $type ] ?? __( 'Abrir', 'daniel-arella' );
}

/**
 * A Y-m-d date in Spanish words: 7 de abril de 2027.
 *
 * @param string $ymd Date.
 * @return string
 */
function daniel_arella_date( string $ymd ): string {
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $ymd );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $ymd ) {
		return '';
	}
	$months = array(
		1 => 'enero',
		'febrero',
		'marzo',
		'abril',
		'mayo',
		'junio',
		'julio',
		'agosto',
		'septiembre',
		'octubre',
		'noviembre',
		'diciembre',
	);
	return sprintf(
		/* translators: 1: day, 2: month name, 3: year. */
		__( '%1$d de %2$s de %3$s', 'daniel-arella' ),
		(int) $date->format( 'j' ),
		$months[ (int) $date->format( 'n' ) ],
		$date->format( 'Y' )
	);
}

/**
 * A time element for a Y-m-d date, or '' when the date is not valid.
 *
 * @param string $ymd Date.
 * @return string Escaped HTML.
 */
function daniel_arella_time( string $ymd ): string {
	$words = daniel_arella_date( $ymd );
	if ( '' === $words ) {
		return '';
	}
	return '<time datetime="' . esc_attr( $ymd ) . '">' . esc_html( $words ) . '</time>';
}

/**
 * Start date of an event or a workshop.
 *
 * @param WP_Post $post Post.
 * @return string Y-m-d or ''.
 */
function daniel_arella_start_date( WP_Post $post ): string {
	if ( ! function_exists( 'da_core_start_date_key' ) ) {
		return '';
	}
	$key = da_core_start_date_key( $post->post_type );
	return '' === $key ? '' : (string) get_post_meta( $post->ID, $key, true );
}

/**
 * First term of a taxonomy, skipping the default category.
 *
 * @param WP_Post $post     Post.
 * @param string  $taxonomy Taxonomy.
 * @return WP_Term|null
 */
function daniel_arella_first_term( WP_Post $post, string $taxonomy ): ?WP_Term {
	$terms = get_the_terms( $post, $taxonomy );
	if ( ! is_array( $terms ) ) {
		return null;
	}
	foreach ( $terms as $term ) {
		if ( 'category' === $taxonomy && (int) get_option( 'default_category' ) === $term->term_id ) {
			continue;
		}
		return $term;
	}
	return null;
}

/**
 * Year of a book: its first edition with a year.
 *
 * @param WP_Post $post Book.
 * @return string
 */
function daniel_arella_book_year( WP_Post $post ): string {
	foreach ( (array) get_post_meta( $post->ID, 'book_editions', true ) as $edition ) {
		if ( is_array( $edition ) && ! empty( $edition['edition_year'] ) ) {
			return (string) $edition['edition_year'];
		}
	}
	return '';
}

/**
 * Card and row meta line (static/ archives).
 *
 * @param WP_Post $post Post.
 * @return string Escaped HTML.
 */
function daniel_arella_card_meta( WP_Post $post ): string {
	$label = daniel_arella_type_label( $post->post_type );
	switch ( $post->post_type ) {
		case 'essay':
		case 'story':
			$topic = daniel_arella_first_term( $post, 'topic' );
			return esc_html( $topic ? $label . ' · ' . $topic->name : $label );
		case 'book':
			$form  = daniel_arella_first_term( $post, 'form' );
			$parts = array_filter( array( $form ? $form->name : $label, daniel_arella_book_year( $post ) ) );
			return esc_html( implode( ' · ', $parts ) );
		case 'post':
			$category = daniel_arella_first_term( $post, 'category' );
			return esc_html( ( $category ? $category->name : $label ) . ' · ' . get_the_date( 'Y', $post ) );
		case 'workshop':
		case 'event':
			$time = daniel_arella_time( daniel_arella_start_date( $post ) );
			if ( '' === $time ) {
				return esc_html( $label );
			}
			if ( 'workshop' === $post->post_type && function_exists( 'da_core_is_upcoming' ) && da_core_is_upcoming( $post ) ) {
				return esc_html( $label . ' · ' . __( 'Inicio', 'daniel-arella' ) ) . ' ' . $time;
			}
			return esc_html( $label ) . ' · ' . $time;
		default:
			return esc_html( $label );
	}
}

/**
 * Short summary of an item: its excerpt, else its abstract. Never text cut
 * from the body, so a poem is not quoted by accident.
 *
 * @param WP_Post $post Post.
 * @return string Plain text.
 */
function daniel_arella_summary( WP_Post $post ): string {
	$summary = trim( $post->post_excerpt );
	if ( '' === $summary ) {
		$keys    = array(
			'essay' => 'essay_abstract',
			'book'  => 'book_abstract',
		);
		$summary = isset( $keys[ $post->post_type ] ) ? trim( (string) get_post_meta( $post->ID, $keys[ $post->post_type ], true ) ) : '';
	}
	return wp_strip_all_tags( $summary );
}

/**
 * Featured image with a class, or ''.
 *
 * @param WP_Post $post  Post.
 * @param string  $classes Class names.
 * @return string HTML from core.
 */
function daniel_arella_cover( WP_Post $post, string $classes ): string {
	if ( ! has_post_thumbnail( $post ) ) {
		return '';
	}
	return (string) get_the_post_thumbnail(
		$post,
		'large',
		array(
			'class'   => $classes,
			'loading' => 'lazy',
		)
	);
}

/**
 * Sign-up request for an upcoming workshop: its own link, else Contacto
 * with the subject filled (docs/10 section 4).
 *
 * @param WP_Post $post Workshop.
 * @return string URL.
 */
function daniel_arella_signup_url( WP_Post $post ): string {
	$url = (string) get_post_meta( $post->ID, 'workshop_signup_url', true );
	if ( '' !== $url ) {
		return $url;
	}
	/* translators: %s: workshop title. */
	$subject = sprintf( __( 'Inscripción a %s', 'daniel-arella' ), get_the_title( $post ) );
	return home_url( '/contacto/?subject=' . rawurlencode( $subject ) );
}

/**
 * Archive link of a type, with a trailing slash.
 *
 * @param string $type Post type.
 * @return string
 */
function daniel_arella_type_archive( string $type ): string {
	if ( 'post' === $type ) {
		return home_url( '/blog/' );
	}
	$link = get_post_type_archive_link( $type );
	return $link ? $link : home_url( '/' );
}

/**
 * The post a single-only block speaks about: its context post, else the
 * queried single, when it is one of the given types.
 *
 * @param WP_Block|null $block Block instance.
 * @param string[]      $types Accepted types.
 * @return WP_Post|null
 */
function daniel_arella_block_post( $block, array $types ): ?WP_Post {
	$id = 0;
	if ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) {
		$id = (int) $block->context['postId'];
	} elseif ( is_singular() ) {
		$id = (int) get_queried_object_id();
	}
	$post = $id ? get_post( $id ) : null;
	return $post && in_array( $post->post_type, $types, true ) ? $post : null;
}
