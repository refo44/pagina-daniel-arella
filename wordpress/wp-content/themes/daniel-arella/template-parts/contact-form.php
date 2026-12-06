<?php
/**
 * Contact form of static/contacto/. With a valid address it is sent by the
 * visitor's mail client (mailto); without one it is the mock's visible
 * form. No shortcode, no stored messages.
 *
 * @package Daniel_Arella
 *
 * @var array{email: string} $args
 */

defined( 'ABSPATH' ) || exit;

$daniel_arella_email = isset( $args['email'] ) ? (string) $args['email'] : '';
$daniel_arella_email = is_email( $daniel_arella_email ) ? $daniel_arella_email : '';
?>
<?php if ( '' !== $daniel_arella_email ) : ?>
<form class="form-grid" action="<?php echo esc_url( 'mailto:' . $daniel_arella_email ); ?>" method="post" enctype="text/plain">
<?php else : ?>
<form class="form-grid" data-static-form data-success-message="<?php esc_attr_e( 'Mensaje enviado.', 'daniel-arella' ); ?>">
<?php endif; ?>
	<div class="form-field">
		<label for="contact-name"><?php esc_html_e( 'Nombre', 'daniel-arella' ); ?></label>
		<input id="contact-name" name="name" type="text" autocomplete="name" placeholder="<?php esc_attr_e( 'Tu nombre', 'daniel-arella' ); ?>" required>
	</div>
	<div class="form-field">
		<label for="contact-email"><?php esc_html_e( 'Correo', 'daniel-arella' ); ?></label>
		<input id="contact-email" name="email" type="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Tu correo', 'daniel-arella' ); ?>" required>
	</div>
	<div class="form-field">
		<label for="contact-subject"><?php esc_html_e( 'Asunto', 'daniel-arella' ); ?></label>
		<input id="contact-subject" name="subject" type="text" placeholder="<?php esc_attr_e( 'Asunto', 'daniel-arella' ); ?>" required>
	</div>
	<div class="form-field">
		<label for="contact-message"><?php esc_html_e( 'Mensaje', 'daniel-arella' ); ?></label>
		<textarea id="contact-message" name="message" placeholder="<?php esc_attr_e( 'Escribe aquí', 'daniel-arella' ); ?>" required></textarea>
	</div>
	<div class="button-row">
		<button class="button" type="submit"><?php esc_html_e( 'Enviar', 'daniel-arella' ); ?></button>
		<a class="button-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver', 'daniel-arella' ); ?></a>
	</div>
</form>
<?php if ( '' !== $daniel_arella_email ) : ?>
<p class="content-meta"><?php esc_html_e( 'Correo:', 'daniel-arella' ); ?> <a href="<?php echo esc_url( 'mailto:' . $daniel_arella_email ); ?>"><?php echo esc_html( $daniel_arella_email ); ?></a></p>
<?php endif; ?>
<p class="form-status" data-form-status aria-live="polite"></p>
