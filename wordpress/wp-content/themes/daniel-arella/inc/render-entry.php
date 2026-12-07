<?php
/**
 * Single views: header, navigation, share row, editions and the data asides
 * of events and workshops. Every block prints nothing outside its single
 * or without data.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Author of the corpus, as the mock prints it.
 *
 * @return string
 */
function daniel_arella_author(): string {
	return 'Daniel Arella';
}

/**
 * A content-meta paragraph.
 *
 * @param string $html Escaped HTML.
 * @return string
 */
function daniel_arella_meta_line( string $html ): string {
	return '<p class="content-meta">' . $html . '</p>';
}

/**
 * A labelled content-meta paragraph, or '' without a value.
 *
 * @param string $label Label.
 * @param string $value Escaped HTML value.
 * @return string
 */
function daniel_arella_labelled( string $label, string $value ): string {
	return '' === $value ? '' : daniel_arella_meta_line( esc_html( $label ) . ': ' . $value );
}

/**
 * Link to a related book, or ''.
 *
 * @param WP_Post $post Post.
 * @param string  $key  Meta key holding a book ID.
 * @return string
 */
function daniel_arella_book_link( WP_Post $post, string $key ): string {
	$book = get_post( (int) get_post_meta( $post->ID, $key, true ) );
	if ( ! $book || 'book' !== $book->post_type || 'publish' !== $book->post_status ) {
		return '';
	}
	return '<a href="' . esc_url( get_permalink( $book ) ) . '">' . esc_html( get_the_title( $book ) ) . '</a>';
}

/**
 * Share button of the mock; main.js opens the share dialog.
 *
 * @return string
 */
function daniel_arella_share_button(): string {
	$icon = get_template_directory_uri() . '/assets/images/icons/share-2.svg#icon';
	return '<button class="button-link" type="button" data-share>'
		. '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="' . esc_url( $icon ) . '"></use></svg>'
		. esc_html__( 'Compartir', 'daniel-arella' ) . '</button>';
}

/**
 * Whether a workshop has a date and that date has passed.
 *
 * @param WP_Post $post Workshop.
 * @return bool
 */
function daniel_arella_is_finished( WP_Post $post ): bool {
	if ( ! function_exists( 'da_core_is_upcoming' ) ) {
		return false;
	}
	return '' !== daniel_arella_start_date( $post ) && ! da_core_is_upcoming( $post );
}

/**
 * Kicker of a single.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function daniel_arella_entry_kicker( WP_Post $post ): string {
	switch ( $post->post_type ) {
		case 'post':
			$category = daniel_arella_first_term( $post, 'category' );
			return $category ? $category->name : daniel_arella_type_label( 'post' );
		case 'essay':
			$topic = daniel_arella_first_term( $post, 'topic' );
			return $topic ? daniel_arella_type_label( 'essay' ) . ' · ' . $topic->name : daniel_arella_type_label( 'essay' );
		case 'workshop':
			return daniel_arella_is_finished( $post ) ? __( 'Taller finalizado', 'daniel-arella' ) : daniel_arella_type_label( 'workshop' );
		default:
			return daniel_arella_type_label( $post->post_type );
	}
}

/**
 * Meta line under the title of a single.
 *
 * @param WP_Post $post Post.
 * @return string Escaped HTML.
 */
function daniel_arella_entry_meta( WP_Post $post ): string {
	switch ( $post->post_type ) {
		case 'poem':
			return esc_html( daniel_arella_author() );
		case 'book':
			return daniel_arella_card_meta( $post );
		case 'event':
			$role  = (string) get_post_meta( $post->ID, 'event_role', true );
			$parts = array_filter( array( esc_html( $role ), daniel_arella_time( daniel_arella_start_date( $post ) ) ) );
			return implode( ' · ', $parts );
		case 'workshop':
			$place = (string) get_post_meta( $post->ID, 'workshop_place', true );
			$parts = array_filter( array( esc_html( $place ), daniel_arella_time( daniel_arella_start_date( $post ) ) ) );
			return implode( ' · ', $parts );
		default:
			return esc_html( daniel_arella_summary( $post ) );
	}
}

/**
 * Entry header: kicker, title, meta and, for books, events and workshops,
 * the cover.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Inner content.
 * @param WP_Block|null        $block      Block instance.
 * @return string
 */
function daniel_arella_render_entry_header( array $attributes, string $content = '', $block = null ): string {
	$post = daniel_arella_block_post( $block, array( 'poem', 'book', 'essay', 'story', 'workshop', 'event', 'post' ) );
	if ( ! $post ) {
		return '';
	}
	$meta = daniel_arella_entry_meta( $post );
	$head = '<p class="content-kicker">' . esc_html( daniel_arella_entry_kicker( $post ) ) . '</p>'
		. '<h1>' . esc_html( get_the_title( $post ) ) . '</h1>'
		. ( '' !== $meta ? daniel_arella_meta_line( $meta ) : '' );

	switch ( $post->post_type ) {
		case 'book':
		case 'event':
			return $head . daniel_arella_cover( $post, 'book-single__cover' );
		case 'workshop':
			return '<header>' . $head . '</header>' . daniel_arella_cover( $post, 'book-single__cover' );
		default:
			return '<header>' . $head . '</header>';
	}
}

/**
 * Previous or next published item of the same type, by date.
 *
 * @param WP_Post $post     Post.
 * @param bool    $previous Older item when true.
 * @return WP_Post|null
 */
function daniel_arella_adjacent( WP_Post $post, bool $previous ): ?WP_Post {
	$found = get_posts(
		array(
			'post_type'        => $post->post_type,
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			'no_found_rows'    => true,
			'suppress_filters' => false,
			'orderby'          => array(
				'date' => $previous ? 'DESC' : 'ASC',
				'ID'   => $previous ? 'DESC' : 'ASC',
			),
			'date_query'       => array(
				array(
					( $previous ? 'before' : 'after' ) => $post->post_date,
					'inclusive'                        => false,
				),
			),
		)
	);
	return $found ? $found[0] : null;
}

/**
 * Entry navigation of poems, essays and stories (docs/10 section 6).
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Inner content.
 * @param WP_Block|null        $block      Block instance.
 * @return string
 */
function daniel_arella_render_entry_nav( array $attributes, string $content = '', $block = null ): string {
	$post = daniel_arella_block_post( $block, array( 'poem', 'essay', 'story' ) );
	if ( ! $post ) {
		return '';
	}
	$copy                                        = array(
		'poem'  => array( __( 'Navegación del poema', 'daniel-arella' ), __( 'Poema anterior', 'daniel-arella' ), __( 'Siguiente poema', 'daniel-arella' ) ),
		'essay' => array( __( 'Navegación del ensayo', 'daniel-arella' ), __( 'Ensayo anterior', 'daniel-arella' ), __( 'Siguiente ensayo', 'daniel-arella' ) ),
		'story' => array( __( 'Navegación del relato', 'daniel-arella' ), __( 'Relato anterior', 'daniel-arella' ), __( 'Siguiente relato', 'daniel-arella' ) ),
	);
	list( $label, $previous_label, $next_label ) = $copy[ $post->post_type ];

	$link  = static fn ( string $url, string $text ): string => '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	$links = '';
	$older = daniel_arella_adjacent( $post, true );
	$newer = daniel_arella_adjacent( $post, false );
	if ( $older ) {
		$links .= $link( get_permalink( $older ), $previous_label );
	}
	if ( $newer ) {
		$links .= $link( get_permalink( $newer ), $next_label );
	}
	if ( 'poem' === $post->post_type ) {
		$links .= $link( home_url( '/archivo/' ), __( 'Volver al archivo', 'daniel-arella' ) );
	} else {
		$topic = 'essay' === $post->post_type ? daniel_arella_first_term( $post, 'topic' ) : null;
		$url   = $topic ? get_term_link( $topic ) : '';
		if ( $topic && is_string( $url ) ) {
			/* translators: %s: topic name in lowercase. */
			$links .= $link( $url, sprintf( __( 'Más sobre %s', 'daniel-arella' ), mb_strtolower( $topic->name, 'UTF-8' ) ) );
		}
		$links .= $link( daniel_arella_type_archive( $post->post_type ), 'essay' === $post->post_type ? __( 'Explorar ensayos', 'daniel-arella' ) : __( 'Explorar relatos', 'daniel-arella' ) );
	}
	return '<nav class="entry-nav" aria-label="' . esc_attr( $label ) . '">' . $links . '</nav>';
}

/**
 * Share row of books and articles.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Inner content.
 * @param WP_Block|null        $block      Block instance.
 * @return string
 */
function daniel_arella_render_share( array $attributes, string $content = '', $block = null ): string {
	$post = daniel_arella_block_post( $block, array( 'book', 'post' ) );
	if ( ! $post || ! function_exists( 'da_core_share_enabled' ) || ! da_core_share_enabled( $post ) ) {
		return '';
	}
	if ( 'book' === $post->post_type ) {
		return '<div class="o-container button-row"><a class="button-link" href="' . esc_url( daniel_arella_type_archive( 'book' ) ) . '">' . esc_html__( 'Explorar libros', 'daniel-arella' ) . '</a>'
			. daniel_arella_share_button() . '</div>';
	}
	$links = '<a class="button-link" href="' . esc_url( daniel_arella_type_archive( 'post' ) ) . '">' . esc_html__( 'Ver más artículos', 'daniel-arella' ) . '</a>';
	$topic = daniel_arella_first_term( $post, 'topic' );
	$url   = $topic ? get_term_link( $topic ) : '';
	if ( $topic && is_string( $url ) ) {
		/* translators: %s: topic name in lowercase. */
		$links .= '<a class="button-link" href="' . esc_url( $url ) . '">' . esc_html( sprintf( __( 'Más sobre %s', 'daniel-arella' ), mb_strtolower( $topic->name, 'UTF-8' ) ) ) . '</a>';
	}
	return '<div class="button-row">' . $links . daniel_arella_share_button() . '</div>';
}

/**
 * Attachment link, or ''.
 *
 * @param int    $id    Attachment ID.
 * @param string $label Link text.
 * @return string
 */
function daniel_arella_attachment_link( int $id, string $label ): string {
	$url = $id ? wp_get_attachment_url( $id ) : false;
	return $url ? '<a class="button-link" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '';
}

/**
 * Book editions: bibliographic record, where to find it, downloads and
 * rights (docs/10 section 6.2). Links appear only when they exist.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Inner content.
 * @param WP_Block|null        $block      Block instance.
 * @return string
 */
function daniel_arella_render_editions( array $attributes, string $content = '', $block = null ): string {
	$post = daniel_arella_block_post( $block, array( 'book' ) );
	if ( ! $post ) {
		return '';
	}
	$editions = array_values( array_filter( (array) get_post_meta( $post->ID, 'book_editions', true ), 'is_array' ) );
	$rights   = trim( (string) get_post_meta( $post->ID, 'book_rights_note', true ) );
	if ( ! $editions && '' === $rights ) {
		return '';
	}

	$featured = (int) get_post_meta( $post->ID, 'book_featured_edition', true );
	$main     = $editions[ $featured - 1 ] ?? ( $editions[0] ?? array() );
	$field    = static fn ( string $key ): string => trim( (string) ( $main[ $key ] ?? '' ) );

	$panels = '';
	if ( $main ) {
		$panels .= '<div><h2>' . esc_html__( 'Ficha bibliográfica', 'daniel-arella' ) . '</h2>'
			. daniel_arella_labelled( __( 'Autor', 'daniel-arella' ), esc_html( daniel_arella_author() ) )
			. daniel_arella_labelled( __( 'Editorial', 'daniel-arella' ), esc_html( $field( 'edition_publisher' ) ) )
			. daniel_arella_labelled( __( 'Año', 'daniel-arella' ), esc_html( $field( 'edition_year' ) ) )
			. daniel_arella_labelled( __( 'Edición', 'daniel-arella' ), esc_html( $field( 'edition_label' ) ) )
			. daniel_arella_labelled( __( 'Formato', 'daniel-arella' ), esc_html( $field( 'edition_format' ) ) )
			. daniel_arella_labelled( __( 'ISBN', 'daniel-arella' ), esc_html( $field( 'edition_isbn' ) ) )
			. '</div>';
	}

	if ( count( $editions ) > 1 ) {
		$lines = '';
		foreach ( $editions as $edition ) {
			$parts  = array_filter( array_map( 'trim', array( (string) ( $edition['edition_label'] ?? '' ), (string) ( $edition['edition_publisher'] ?? '' ), (string) ( $edition['edition_year'] ?? '' ) ) ) );
			$lines .= $parts ? daniel_arella_meta_line( esc_html( implode( ' · ', $parts ) ) ) : '';
		}
		$panels .= '<div><h2>' . esc_html__( 'Edición', 'daniel-arella' ) . '</h2>' . $lines . '</div>';
	}

	$buy       = '';
	$downloads = '';
	foreach ( $editions as $edition ) {
		foreach ( (array) ( $edition['edition_buy_links'] ?? array() ) as $link ) {
			$url   = is_array( $link ) ? (string) ( $link['link_url'] ?? '' ) : '';
			$label = is_array( $link ) ? trim( (string) ( $link['link_label'] ?? '' ) ) : '';
			if ( '' === $url ) {
				continue;
			}
			$buy .= daniel_arella_meta_line( '<a href="' . esc_url( $url ) . '">' . esc_html( '' !== $label ? $label : $url ) . '</a>' );
		}
		$downloads .= daniel_arella_attachment_link( (int) ( $edition['edition_pdf'] ?? 0 ), __( 'Descargar PDF', 'daniel-arella' ) );
		$downloads .= daniel_arella_attachment_link( (int) ( $edition['edition_epub'] ?? 0 ), __( 'Descargar EPUB', 'daniel-arella' ) );
	}
	if ( '' !== $downloads ) {
		$panels .= '<div class="button-row">' . $downloads . '</div>';
	}
	if ( '' !== $buy ) {
		$panels .= '<div><h2>' . esc_html__( 'Dónde encontrar el libro', 'daniel-arella' ) . '</h2>' . $buy . '</div>';
	}
	if ( '' !== $rights ) {
		$panels .= '<div><h2>' . esc_html__( 'Derechos', 'daniel-arella' ) . '</h2>' . daniel_arella_meta_line( nl2br( esc_html( $rights ) ) ) . '</div>';
	}
	return '<aside class="content-panel o-stack">' . $panels . '</aside>';
}

/**
 * Date range in words, or ''.
 *
 * @param string $start Y-m-d.
 * @param string $end   Y-m-d.
 * @return string Escaped HTML.
 */
function daniel_arella_date_range( string $start, string $end ): string {
	$from = daniel_arella_time( $start );
	$to   = $end !== $start ? daniel_arella_time( $end ) : '';
	if ( '' === $from ) {
		return '';
	}
	/* translators: 1: start date, 2: end date. */
	return '' === $to ? $from : sprintf( esc_html__( '%1$s al %2$s', 'daniel-arella' ), $from, $to );
}

/**
 * Aside of an event or a workshop: back links, then the data.
 *
 * @param string $actions Escaped HTML links.
 * @param string $title   Panel heading.
 * @param string $lines   Escaped HTML lines.
 * @return string
 */
function daniel_arella_data_aside( string $actions, string $title, string $lines ): string {
	return '<aside class="content-panel o-stack"><div class="button-row">' . $actions . '</div>'
		. '<div><h2>' . esc_html( $title ) . '</h2>' . $lines . '</div></aside>';
}

/**
 * Event data (static/eventos/).
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Inner content.
 * @param WP_Block|null        $block      Block instance.
 * @return string
 */
function daniel_arella_render_event_meta( array $attributes, string $content = '', $block = null ): string {
	$post = daniel_arella_block_post( $block, array( 'event' ) );
	if ( ! $post || ! function_exists( 'da_core_share_enabled' ) ) {
		return '';
	}
	$meta  = static fn ( string $key ): string => trim( (string) get_post_meta( $post->ID, $key, true ) );
	$lines = daniel_arella_labelled( __( 'Fecha', 'daniel-arella' ), daniel_arella_date_range( $meta( 'event_start_date' ), $meta( 'event_end_date' ) ) )
		. daniel_arella_labelled( __( 'Lugar', 'daniel-arella' ), esc_html( $meta( 'event_place' ) ) )
		. daniel_arella_labelled( __( 'Participación', 'daniel-arella' ), esc_html( $meta( 'event_role' ) ) )
		. daniel_arella_labelled( __( 'Programa', 'daniel-arella' ), nl2br( esc_html( $meta( 'event_program' ) ) ) )
		. daniel_arella_labelled( __( 'Libro presentado', 'daniel-arella' ), daniel_arella_book_link( $post, 'event_book' ) );
	if ( '' === $lines ) {
		return '';
	}
	$actions = '<a class="button-link" href="' . esc_url( daniel_arella_type_archive( 'event' ) ) . '">' . esc_html__( 'Volver a eventos', 'daniel-arella' ) . '</a>'
		. '<a class="button-link" href="' . esc_url( home_url( '/contacto/' ) ) . '">' . esc_html__( 'Contacto', 'daniel-arella' ) . '</a>'
		. ( da_core_share_enabled( $post ) ? daniel_arella_share_button() : '' );
	return daniel_arella_data_aside( $actions, __( 'Datos del evento', 'daniel-arella' ), $lines );
}

/**
 * Workshop data (static/talleres/): sign-up while upcoming, programme PDF
 * when there is one.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Inner content.
 * @param WP_Block|null        $block      Block instance.
 * @return string
 */
function daniel_arella_render_workshop_meta( array $attributes, string $content = '', $block = null ): string {
	$post = daniel_arella_block_post( $block, array( 'workshop' ) );
	if ( ! $post || ! function_exists( 'da_core_share_enabled' ) || ! function_exists( 'da_core_is_upcoming' ) ) {
		return '';
	}
	$meta     = static fn ( string $key ): string => trim( (string) get_post_meta( $post->ID, $key, true ) );
	$upcoming = da_core_is_upcoming( $post );
	$status   = daniel_arella_is_finished( $post ) ? __( 'finalizado', 'daniel-arella' ) : $meta( 'workshop_status' );
	$lines    = daniel_arella_labelled( __( 'Estado', 'daniel-arella' ), esc_html( $status ) )
		. daniel_arella_labelled( __( 'Fecha', 'daniel-arella' ), daniel_arella_date_range( $meta( 'workshop_start_date' ), $meta( 'workshop_end_date' ) ) )
		. daniel_arella_labelled( __( 'Lugar o modalidad', 'daniel-arella' ), esc_html( $meta( 'workshop_place' ) ) )
		. daniel_arella_labelled( __( 'Libro', 'daniel-arella' ), daniel_arella_book_link( $post, 'workshop_book' ) );
	$pdf      = daniel_arella_attachment_link( (int) $meta( 'workshop_program_pdf' ), __( 'Descargar programa (PDF)', 'daniel-arella' ) );
	$lines   .= '' !== $pdf ? '<p>' . $pdf . '</p>' : '';
	if ( '' === $lines ) {
		return '';
	}
	$actions  = $upcoming ? '<a class="button" href="' . esc_url( daniel_arella_signup_url( $post ) ) . '">' . esc_html__( 'Solicitar inscripción', 'daniel-arella' ) . '</a>' : '';
	$actions .= '<a class="button-link" href="' . esc_url( daniel_arella_type_archive( 'workshop' ) ) . '">' . esc_html__( 'Volver a talleres', 'daniel-arella' ) . '</a>'
		. '<a class="button-link" href="' . esc_url( home_url( '/contacto/' ) ) . '">' . esc_html__( 'Contacto', 'daniel-arella' ) . '</a>'
		. ( da_core_share_enabled( $post ) ? daniel_arella_share_button() : '' );
	return daniel_arella_data_aside( $actions, __( 'Datos del taller', 'daniel-arella' ), $lines );
}
