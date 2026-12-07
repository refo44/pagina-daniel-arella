<?php
/**
 * Archive intros and listings: the markup of the static/ archives, filled
 * from the query WordPress resolved for the URL.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Archive intro: kicker, title, description, or the name of the term or the
 * search on a term or search listing.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function daniel_arella_render_archive_intro( array $attributes ): string {
	$variant = (string) ( $attributes['variant'] ?? 'plain' );
	if ( 'term' === $variant ) {
		return daniel_arella_term_heading();
	}

	$title = trim( (string) ( $attributes['title'] ?? '' ) );
	if ( '' === $title ) {
		return '';
	}
	$kicker      = trim( (string) ( $attributes['kicker'] ?? '' ) );
	$description = trim( (string) ( $attributes['description'] ?? '' ) );

	$text  = '' !== $kicker ? '<p class="content-kicker">' . esc_html( $kicker ) . '</p>' : '';
	$text .= '<h1>' . esc_html( $title ) . '</h1>';
	$text .= '' !== $description ? '<p class="u-max-readable">' . esc_html( $description ) . '</p>' : '';

	if ( 'illustrated' === $variant ) {
		$illustration = (string) ( $attributes['illustration'] ?? '' );
		$illustration = in_array( $illustration, array( 'reading', 'sitting-reading' ), true ) ? $illustration : 'reading';
		$src          = get_template_directory_uri() . '/assets/images/illustrations/' . $illustration . '.svg';
		return '<section class="archive-intro archive-intro--illustrated"><div class="o-container"><div>' . $text . '</div>'
			. '<img class="archive-intro__illustration" src="' . esc_url( $src ) . '" alt="" width="1024" height="768" loading="lazy">'
			. '</div></section>';
	}
	if ( 'layout' === $variant ) {
		return '<section class="archive-intro"><div class="o-container archive-intro__layout"><div class="o-stack">' . $text . '</div></div></section>';
	}
	return '<section class="archive-intro"><div class="o-container">' . $text . '</div></section>';
}

/**
 * Heading of a term, category, tag or search listing (static/tema/).
 *
 * @return string
 */
function daniel_arella_term_heading(): string {
	$description = '';
	if ( is_search() ) {
		$eyebrow = __( 'Búsqueda', 'daniel-arella' );
		$title   = get_search_query( false );
	} else {
		$term = get_queried_object();
		if ( ! $term instanceof WP_Term ) {
			return '';
		}
		$eyebrows    = array(
			'topic'    => __( 'Tema', 'daniel-arella' ),
			'period'   => __( 'Periodo', 'daniel-arella' ),
			'form'     => __( 'Forma', 'daniel-arella' ),
			'category' => __( 'Categoría', 'daniel-arella' ),
			'post_tag' => __( 'Etiqueta', 'daniel-arella' ),
		);
		$eyebrow     = $eyebrows[ $term->taxonomy ] ?? '';
		$title       = $term->name;
		$description = trim( wp_strip_all_tags( $term->description ) );
	}

	$html  = '<div class="section-heading">';
	$html .= '' !== $eyebrow ? '<p class="section-heading__eyebrow">' . esc_html( $eyebrow ) . '</p>' : '';
	$html .= '<h1>' . esc_html( $title ) . '</h1></div>';
	$html .= '' !== $description ? '<p class="u-max-readable">' . esc_html( $description ) . '</p>' : '';
	return $html;
}

/**
 * Listing of the current request.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function daniel_arella_render_listing( array $attributes ): string {
	global $wp_query;
	$query = $wp_query instanceof WP_Query ? $wp_query : new WP_Query();

	switch ( (string) ( $attributes['layout'] ?? 'rows' ) ) {
		case 'cards':
			return daniel_arella_listing_cards( $query );
		case 'blog':
			return daniel_arella_listing_blog( $query );
		case 'dated':
			return daniel_arella_listing_dated( (string) $query->get( 'post_type' ) );
		case 'archivo':
			return daniel_arella_listing_archivo();
		default:
			return daniel_arella_listing_rows( $query );
	}
}

/**
 * Empty state of a listing (docs/10).
 *
 * @param string $tag     Element name.
 * @param string $message Copy; defaults to the section copy.
 * @param string $actions Escaped HTML after the copy.
 * @return string
 */
function daniel_arella_empty_state( string $tag = 'section', string $message = '', string $actions = '' ): string {
	$message = '' !== $message ? $message : __( 'Aún no hay textos en esta sección.', 'daniel-arella' );
	return '<' . $tag . ' class="state-panel o-flow"><p>' . esc_html( $message ) . '</p>' . $actions . '</' . $tag . '>';
}

/**
 * Page links of a query, with the classes of the mock's media pagination.
 *
 * @param WP_Query $query Query.
 * @return string
 */
function daniel_arella_pagination( WP_Query $query ): string {
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) {
		return '';
	}
	$current = max( 1, (int) $query->get( 'paged' ) );
	$item    = static fn ( string $inner ): string => '<li class="media-pagination__item">' . $inner . '</li>';

	$items = '';
	if ( $current > 1 ) {
		$items .= $item( '<a class="media-pagination__link" href="' . esc_url( get_pagenum_link( $current - 1 ) ) . '" aria-label="' . esc_attr__( 'Página anterior', 'daniel-arella' ) . '">' . esc_html__( 'Anterior', 'daniel-arella' ) . '</a>' );
	}
	for ( $page = 1; $page <= $total; $page++ ) {
		$items .= $page === $current
			? $item( '<span class="media-pagination__link media-pagination__current" aria-current="page">' . $page . '</span>' )
			: $item( '<a class="media-pagination__link" href="' . esc_url( get_pagenum_link( $page ) ) . '">' . $page . '</a>' );
	}
	if ( $current < $total ) {
		$items .= $item( '<a class="media-pagination__link" href="' . esc_url( get_pagenum_link( $current + 1 ) ) . '" aria-label="' . esc_attr__( 'Página siguiente', 'daniel-arella' ) . '">' . esc_html__( 'Siguiente', 'daniel-arella' ) . '</a>' );
	}
	return '<nav class="media-pagination" aria-label="' . esc_attr__( 'Paginación', 'daniel-arella' ) . '"><ul class="media-pagination__list">' . $items . '</ul></nav>';
}

/**
 * Excerpt paragraph of a card, or ''.
 *
 * @param WP_Post $post  Post.
 * @param string  $classes Class attribute; '' for none.
 * @return string
 */
function daniel_arella_summary_html( WP_Post $post, string $classes = 'card__excerpt' ): string {
	$summary = daniel_arella_summary( $post );
	if ( '' === $summary ) {
		return '';
	}
	$attr = '' !== $classes ? ' class="' . esc_attr( $classes ) . '"' : '';
	return '<p' . $attr . '>' . esc_html( $summary ) . '</p>';
}

/**
 * Card cover class: books use the book ratio.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function daniel_arella_card_cover( WP_Post $post ): string {
	return daniel_arella_cover( $post, 'book' === $post->post_type ? 'card__cover card__cover--book' : 'card__cover' );
}

/**
 * Type archive cards (static/poem/, static/book/, static/essay/).
 *
 * @param WP_Query $query Query.
 * @return string
 */
function daniel_arella_listing_cards( WP_Query $query ): string {
	if ( ! $query->posts ) {
		return '<section class="section-panel"><div class="o-container">' . daniel_arella_empty_state() . '</div></section>';
	}
	$cards = '';
	foreach ( $query->posts as $post ) {
		$cards .= '<article class="card">' . daniel_arella_card_cover( $post )
			. '<p class="card__meta">' . daniel_arella_card_meta( $post ) . '</p>'
			. '<h2 class="card__title">' . esc_html( get_the_title( $post ) ) . '</h2>'
			. daniel_arella_summary_html( $post )
			. '<div class="card__actions"><a class="button" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( daniel_arella_read_label( $post->post_type ) ) . '</a></div>'
			. '</article>';
	}
	return '<section class="section-panel"><div class="o-container card-grid card-grid--archive">' . $cards . '</div>'
		. daniel_arella_wrap_pagination( $query ) . '</section>';
}

/**
 * Pagination inside a container, or ''.
 *
 * @param WP_Query $query Query.
 * @return string
 */
function daniel_arella_wrap_pagination( WP_Query $query ): string {
	$nav = daniel_arella_pagination( $query );
	return '' === $nav ? '' : '<div class="o-container">' . $nav . '</div>';
}

/**
 * Blog cards: the whole card is the link (static/blog/).
 *
 * @param WP_Query $query Query.
 * @return string
 */
function daniel_arella_listing_blog( WP_Query $query ): string {
	if ( ! $query->posts ) {
		return '<section class="section-panel"><div class="o-container">' . daniel_arella_empty_state() . '</div></section>';
	}
	$items = '';
	foreach ( $query->posts as $post ) {
		$items .= '<li><article class="card"><a class="card__link" href="' . esc_url( get_permalink( $post ) ) . '">'
			. daniel_arella_card_cover( $post )
			. '<div class="card__body"><p class="card__meta">' . daniel_arella_card_meta( $post ) . '</p>'
			. '<h2 class="card__title">' . esc_html( get_the_title( $post ) ) . '</h2>'
			. daniel_arella_summary_html( $post )
			. '</div></a></article></li>';
	}
	return '<section class="section-panel"><div class="o-container"><ul class="card-grid card-grid--archive" role="list">' . $items . '</ul>'
		. daniel_arella_pagination( $query ) . '</div></section>';
}

/**
 * Events and workshops: upcoming (soonest first), then past (latest first),
 * in two sections (docs/10 section 4.3). Every published item is listed.
 *
 * @param string $type Post type of the archive.
 * @return string
 */
function daniel_arella_listing_dated( string $type ): string {
	if ( ! in_array( $type, array( 'event', 'workshop' ), true ) || ! function_exists( 'da_core_is_upcoming' ) || ! function_exists( 'da_core_start_date_key' ) ) {
		return '';
	}
	$query    = new WP_Query(
		array(
			'post_type'      => $type,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'no_found_rows'  => true,
			'da_dated_order' => da_core_start_date_key( $type ),
		)
	);
	$upcoming = array();
	$past     = array();
	foreach ( $query->posts as $post ) {
		if ( da_core_is_upcoming( $post ) ) {
			$upcoming[] = $post;
		} else {
			$past[] = $post;
		}
	}

	$copy = 'event' === $type
		? array(
			'next_id'    => 'proximos-eventos',
			'next_title' => __( 'Próximos eventos', 'daniel-arella' ),
			'none'       => __( 'No hay próximos eventos programados por ahora.', 'daniel-arella' ),
			'past_id'    => 'eventos-realizados',
			'past_title' => __( 'Eventos realizados', 'daniel-arella' ),
		)
		: array(
			'next_id'    => 'proximos-talleres',
			'next_title' => __( 'Próximos talleres', 'daniel-arella' ),
			'none'       => __( 'No hay talleres programados por ahora.', 'daniel-arella' ),
			'past_id'    => 'talleres-realizados',
			'past_title' => __( 'Talleres realizados', 'daniel-arella' ),
		);

	$next = $upcoming
		? daniel_arella_dated_grid( $upcoming )
		: '<div class="state-panel"><p>' . esc_html( $copy['none'] ) . '</p></div>';
	$html = daniel_arella_dated_section( $copy['next_id'], __( 'Agenda', 'daniel-arella' ), $copy['next_title'], $next );
	if ( $past ) {
		$html .= daniel_arella_dated_section( $copy['past_id'], __( 'Archivo', 'daniel-arella' ), $copy['past_title'], daniel_arella_dated_grid( $past ) );
	}
	return $html;
}

/**
 * One dated section.
 *
 * @param string $id      Heading id.
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $body    Escaped HTML.
 * @return string
 */
function daniel_arella_dated_section( string $id, string $eyebrow, string $title, string $body ): string {
	return '<section class="section-panel" aria-labelledby="' . esc_attr( $id ) . '"><div class="o-container">'
		. '<div class="section-heading"><p class="section-heading__eyebrow">' . esc_html( $eyebrow ) . '</p>'
		. '<h2 id="' . esc_attr( $id ) . '">' . esc_html( $title ) . '</h2></div>'
		. $body . '</div></section>';
}

/**
 * Cards of events or workshops. Upcoming workshops offer the sign-up
 * request first (docs/10 section 4.3).
 *
 * @param WP_Post[] $posts Posts.
 * @return string
 */
function daniel_arella_dated_grid( array $posts ): string {
	$cards = '';
	foreach ( $posts as $post ) {
		$actions = '';
		if ( 'workshop' === $post->post_type && function_exists( 'da_core_is_upcoming' ) && da_core_is_upcoming( $post ) ) {
			$actions .= '<a class="button" href="' . esc_url( daniel_arella_signup_url( $post ) ) . '">' . esc_html__( 'Solicitar inscripción', 'daniel-arella' ) . '</a>';
		}
		$actions .= '<a class="button-link" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( daniel_arella_read_label( $post->post_type ) ) . '</a>';

		$cards .= '<article class="card">' . daniel_arella_card_cover( $post )
			. '<div class="card__body"><p class="card__meta">' . daniel_arella_card_meta( $post ) . '</p>'
			. '<h3 class="card__title">' . esc_html( get_the_title( $post ) ) . '</h3>'
			. daniel_arella_summary_html( $post )
			. '<div class="card__actions">' . $actions . '</div></div></article>';
	}
	return '<div class="card-grid card-grid--archive">' . $cards . '</div>';
}

/**
 * Archive rows (static/tema/ajedrez/).
 *
 * @param WP_Post[] $posts Posts.
 * @return string
 */
function daniel_arella_rows( array $posts ): string {
	$rows = '';
	foreach ( $posts as $post ) {
		$rows .= '<article class="archive-row"><p class="archive-row__meta">' . daniel_arella_card_meta( $post ) . '</p>'
			. '<h2 class="archive-row__title">' . esc_html( get_the_title( $post ) ) . '</h2>'
			. daniel_arella_summary_html( $post, '' )
			. '<div class="card__actions"><a class="button-link" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( daniel_arella_read_label( $post->post_type ) ) . '</a></div>'
			. '</article>';
	}
	return $rows;
}

/**
 * Rows of the main query: terms, categories, tags, search and index.
 *
 * @param WP_Query $query Query.
 * @return string
 */
function daniel_arella_listing_rows( WP_Query $query ): string {
	if ( ! $query->posts ) {
		return daniel_arella_empty_state( 'section', $query->is_search() ? __( 'No hay textos que coincidan con la búsqueda.', 'daniel-arella' ) : '' );
	}
	return '<div class="archive-list">' . daniel_arella_rows( $query->posts ) . '</div>' . daniel_arella_pagination( $query );
}

/**
 * Archivo: the plugin search of /archivo/?q= (ADR 0022), never /?s=.
 *
 * @return string
 */
function daniel_arella_listing_archivo(): string {
	if ( ! function_exists( 'da_core_current_archive_search' ) ) {
		return '';
	}
	$query = da_core_current_archive_search();
	if ( $query->posts ) {
		$inner = daniel_arella_rows( $query->posts );
	} else {
		$searched = '' !== trim( (string) get_query_var( 'q' ) );
		$actions  = '<div class="button-row"><a class="button" href="' . esc_url( home_url( '/archivo/' ) ) . '">' . esc_html__( 'Explorar archivo', 'daniel-arella' ) . '</a>'
			. '<a class="button-link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Volver', 'daniel-arella' ) . '</a></div>';
		$inner    = daniel_arella_empty_state(
			'div',
			$searched ? __( 'No hay textos que coincidan con la búsqueda.', 'daniel-arella' ) : '',
			$searched ? $actions : ''
		);
	}
	return '<section class="section-panel"><div class="o-container archive-list">' . $inner . '</div>'
		. daniel_arella_wrap_pagination( $query ) . '</section>';
}
