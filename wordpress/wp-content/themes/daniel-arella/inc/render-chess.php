<?php
/**
 * Chess blocks inside essays and articles (docs/04 section 7). No front-end
 * JavaScript: the solution is a native details element.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Chess block names.
 *
 * @return string[]
 */
function daniel_arella_chess_blocks(): array {
	return array( 'danielarella/chess-notation', 'danielarella/chess-diagram', 'danielarella/chess-exercise' );
}

/**
 * Post types whose editor offers the chess blocks.
 *
 * @return string[]
 */
function daniel_arella_chess_types(): array {
	return array( 'essay', 'post' );
}

/**
 * Inline text from a RichText attribute: plain text, emphasis and breaks.
 *
 * @param mixed $value Attribute value.
 * @return string Safe HTML.
 */
function daniel_arella_chess_text( $value ): string {
	return trim(
		wp_kses(
			(string) $value,
			array(
				'em'     => array(),
				'strong' => array(),
				'br'     => array(),
				'sub'    => array(),
				'sup'    => array(),
			)
		)
	);
}

/**
 * Notation paragraph.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function daniel_arella_render_chess_notation( array $attributes ): string {
	$notation = daniel_arella_chess_text( $attributes['notation'] ?? '' );
	return '' === $notation ? '' : '<p class="chess-notation">' . $notation . '</p>';
}

/**
 * Board diagram. Without an image or an alt text there is no diagram: a
 * reader who cannot see the board depends on that text.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function daniel_arella_render_chess_diagram( array $attributes ): string {
	$image = trim( (string) ( $attributes['image'] ?? '' ) );
	$alt   = trim( (string) ( $attributes['alt'] ?? '' ) );
	if ( '' === $image || '' === $alt ) {
		return '';
	}
	$caption = daniel_arella_chess_text( $attributes['caption'] ?? '' );
	return '<figure class="chess-diagram"><img src="' . esc_url( $image ) . '" alt="' . esc_attr( $alt ) . '" width="480" height="480" loading="lazy">'
		. ( '' !== $caption ? '<figcaption>' . $caption . '</figcaption>' : '' )
		. '</figure>';
}

/**
 * Exercise: level, prompt, the nested diagram, then the solution behind a
 * native details element.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Rendered inner blocks.
 * @return string
 */
function daniel_arella_render_chess_exercise( array $attributes, string $content = '' ): string {
	$prompt   = daniel_arella_chess_text( $attributes['prompt'] ?? '' );
	$notation = daniel_arella_chess_text( $attributes['solutionNotation'] ?? '' );
	$text     = daniel_arella_chess_text( $attributes['solutionText'] ?? '' );
	if ( '' === $prompt && '' === $notation && '' === $text ) {
		return '';
	}
	$level = (string) ( $attributes['level'] ?? '' );
	$level = in_array( $level, array( 'Principiante', 'Intermedio', 'Avanzado' ), true ) ? $level : 'Principiante';

	$solution = '';
	if ( '' !== $notation || '' !== $text ) {
		$solution = '<details class="chess-exercise__solution"><summary>' . esc_html__( 'Ver solución', 'daniel-arella' ) . '</summary>'
			. ( '' !== $notation ? '<p class="chess-notation">' . $notation . '</p>' : '' )
			. ( '' !== $text ? '<p>' . $text . '</p>' : '' )
			. '</details>';
	}
	/* translators: %s: Principiante, Intermedio or Avanzado. */
	$label = sprintf( __( 'Nivel: %s', 'daniel-arella' ), $level );
	return '<div class="chess-exercise"><p class="chess-exercise__level">' . esc_html( $label ) . '</p>'
		. ( '' !== $prompt ? '<p class="chess-exercise__prompt">' . $prompt . '</p>' : '' )
		. trim( $content ) . $solution . '</div>';
}

/**
 * Offer the chess blocks only in essays and articles.
 *
 * @param bool|string[]           $allowed Allowed block names, or true for all.
 * @param WP_Block_Editor_Context $context Editor context.
 * @return bool|string[]
 */
function daniel_arella_allowed_blocks( $allowed, $context ) {
	$post = $context instanceof WP_Block_Editor_Context ? $context->post : null;
	if ( ! $post instanceof WP_Post || in_array( $post->post_type, daniel_arella_chess_types(), true ) ) {
		return $allowed;
	}
	if ( true === $allowed ) {
		$allowed = array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() );
	}
	if ( ! is_array( $allowed ) ) {
		return $allowed;
	}
	return array_values( array_diff( $allowed, daniel_arella_chess_blocks() ) );
}
add_filter( 'allowed_block_types_all', 'daniel_arella_allowed_blocks', 10, 2 );
