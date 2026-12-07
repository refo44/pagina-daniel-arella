<?php
/**
 * Literary text keeps its own typography.
 *
 * Poems, essays, stories and articles print dashes, ellipses, quotes and
 * chess notation exactly as written. wptexturize keeps its on/off switch in
 * a static, so turning it off on a shielded single holds for the whole
 * request; every other page is texturized as usual.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Types whose singles skip wptexturize.
 *
 * @return string[]
 */
function daniel_arella_literary_types(): array {
	return array( 'poem', 'essay', 'story', 'post' );
}

/**
 * Switch wptexturize off on a literary single.
 */
function daniel_arella_shield_texturize(): void {
	if ( ! is_singular( daniel_arella_literary_types() ) ) {
		return;
	}
	add_filter( 'run_wptexturize', '__return_false' );
	wptexturize( ' ', true );
}
add_action( 'wp', 'daniel_arella_shield_texturize' );
