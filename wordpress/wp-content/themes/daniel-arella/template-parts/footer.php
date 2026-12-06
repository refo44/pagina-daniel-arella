<?php
/**
 * Site footer markup (static/parts/footer.html).
 *
 * The mailing-list form keeps the mock's markup and its client-side
 * confirmation; there is no subscription backend yet.
 *
 * @package Daniel_Arella
 *
 * @var array{links: array<int, array{label: string, path: string}>} $args
 */

defined( 'ABSPATH' ) || exit;

$daniel_arella_new_tab = '<span class="u-visually-hidden"> ' . esc_html__( '(abre en nueva pestaña)', 'daniel-arella' ) . '</span>';
?>
<footer class="site-footer">
	<div class="o-container site-footer__inner">
		<div class="site-footer__newsletter">
			<p class="site-footer__newsletter-title"><?php esc_html_e( 'Lista de correos', 'daniel-arella' ); ?></p>
			<p class="site-footer__newsletter-desc"><?php esc_html_e( 'Recibe novedades y nuevos textos por correo.', 'daniel-arella' ); ?></p>
			<form class="site-footer__form" data-static-form data-success-message="<?php echo esc_attr__( 'Listo. Ya estás en la lista.', 'daniel-arella' ); ?>">
				<label for="footer-email" class="u-visually-hidden"><?php esc_html_e( 'Tu correo', 'daniel-arella' ); ?></label>
				<input id="footer-email" class="site-footer__input" name="email" type="email" autocomplete="email" required placeholder="<?php echo esc_attr__( 'Tu correo', 'daniel-arella' ); ?>">
				<button class="site-footer__submit" type="submit"><?php esc_html_e( 'Suscribirme', 'daniel-arella' ); ?></button>
			</form>
			<p class="form-status site-footer__status" data-form-status aria-live="polite"></p>
		</div>
		<div class="site-footer__links">
			<p class="site-footer__links-title" id="footer-enlaces"><?php esc_html_e( 'Mapa del sitio', 'daniel-arella' ); ?></p>
			<ul class="site-footer__nav" aria-labelledby="footer-enlaces">
				<?php foreach ( $args['links'] as $daniel_arella_link ) : ?>
					<li><a href="<?php echo esc_url( home_url( $daniel_arella_link['path'] ) ); ?>"><?php echo esc_html( $daniel_arella_link['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="site-footer__legal">
			<p><?php esc_html_e( '© 2026 Daniel Arella. Derechos reservados. El contenido de este sitio (textos e imágenes) es propiedad del autor. Se permite citar fragmentos con atribución al autor.', 'daniel-arella' ); ?></p>
		</div>
		<div class="footer-credits">
			<p><?php esc_html_e( 'Sitio creado por:', 'daniel-arella' ); ?> <a href="https://www.linkedin.com/in/rafaelfigueredo/" target="_blank" rel="noopener noreferrer" class="footer-credits__link">Rafael Figueredo Oropeza<?php echo wp_kses_post( $daniel_arella_new_tab ); ?></a> · <a href="mailto:refo44@gmail.com" class="footer-credits__link">refo44@gmail.com</a> · <a href="https://www.instagram.com/ref8chan/" target="_blank" rel="noopener noreferrer" class="footer-credits__link">@ref8chan<?php echo wp_kses_post( $daniel_arella_new_tab ); ?></a></p>
		</div>
	</div>
</footer>
