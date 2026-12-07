<?php
/**
 * Comments of books and articles (docs/10 section 6.7), printed by the
 * core/comments block in legacy mode. The plugin closes comments on every
 * other type.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$daniel_arella_count = (int) get_comments_number();
?>
<section class="o-container o-flow" id="comentarios" aria-labelledby="comentarios-titulo">
	<h2 id="comentarios-titulo"><?php esc_html_e( 'Comentarios', 'daniel-arella' ); ?></h2>
	<?php if ( $daniel_arella_count > 0 ) : ?>
		<ol class="o-flow">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 0,
				)
			);
			?>
		</ol>
		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Anterior', 'daniel-arella' ),
				'next_text' => esc_html__( 'Siguiente', 'daniel-arella' ),
			)
		);
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Todavía no hay comentarios.', 'daniel-arella' ); ?></p>
	<?php endif; ?>
	<?php
	if ( comments_open() ) {
		comment_form(
			array(
				'title_reply'          => esc_html__( 'Deja un comentario', 'daniel-arella' ),
				'title_reply_before'   => '<h3 id="reply-title">',
				'title_reply_after'    => '</h3>',
				'label_submit'         => esc_html__( 'Publicar comentario', 'daniel-arella' ),
				'class_form'           => 'form-grid',
				'class_submit'         => 'button',
				'comment_notes_before' => '<p>' . esc_html__( 'Tu correo no se publicará.', 'daniel-arella' ) . '</p>',
				'comment_notes_after'  => '',
				'logged_in_as'         => '',
				'cancel_reply_link'    => esc_html__( 'Cancelar respuesta', 'daniel-arella' ),
				'fields'               => array(
					'author'  => '<div class="form-field"><label for="author">' . esc_html__( 'Nombre', 'daniel-arella' ) . '</label><input id="author" name="author" type="text" autocomplete="name" maxlength="245" required></div>',
					'email'   => '<div class="form-field"><label for="email">' . esc_html__( 'Correo', 'daniel-arella' ) . '</label><input id="email" name="email" type="email" autocomplete="email" maxlength="100" required></div>',
					// docs/10 lists three fields: no remember-me checkbox.
					'cookies' => '',
				),
				'comment_field'        => '<div class="form-field"><label for="comment">' . esc_html__( 'Comentario', 'daniel-arella' ) . '</label><textarea id="comment" name="comment" maxlength="65525" required></textarea></div>',
			)
		);
	}
	?>
</section>
