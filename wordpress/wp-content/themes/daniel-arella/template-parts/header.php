<?php
/**
 * Site header markup (static/parts/header.html).
 *
 * @package Daniel_Arella
 *
 * @var array{links: array{primary: array<int, array{key: string, label: string, path: string}>, secondary: array<int, array{key: string, label: string, path: string}>}, current: string} $args
 */

defined( 'ABSPATH' ) || exit;

$daniel_arella_links   = $args['links'];
$daniel_arella_current = $args['current'];

$daniel_arella_print_items = static function ( array $items ) use ( $daniel_arella_current ): void {
	foreach ( $items as $item ) {
		printf(
			'<li><a class="site-header__link" data-nav-item="%1$s" href="%2$s"%3$s>%4$s</a></li>' . "\n",
			esc_attr( $item['key'] ),
			esc_url( home_url( $item['path'] ) ),
			$item['key'] === $daniel_arella_current ? ' aria-current="page"' : '',
			esc_html( $item['label'] )
		);
	}
};
?>
<header class="site-header">
	<div class="o-container site-header__inner">
		<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="site-header__logo" aria-hidden="true"></span>
			<span class="site-header__identity">
				<span class="site-header__name"><?php echo esc_html__( 'Daniel Arella', 'daniel-arella' ); ?></span>
				<span class="site-header__tagline"><?php echo esc_html__( 'Cuaderno de las fulminaciones', 'daniel-arella' ); ?></span>
			</span>
		</a>
		<button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="<?php echo esc_attr__( 'Abrir menú de navegación', 'daniel-arella' ); ?>" data-menu-toggle>
			<?php echo esc_html__( 'Menú', 'daniel-arella' ); ?>
		</button>
		<nav class="site-header__nav" id="site-navigation" aria-label="<?php echo esc_attr__( 'Principal', 'daniel-arella' ); ?>" data-menu-panel>
			<ul class="site-header__list">
				<?php $daniel_arella_print_items( $daniel_arella_links['primary'] ); ?>
			</ul>
			<ul class="site-header__list site-header__list--sub">
				<?php $daniel_arella_print_items( $daniel_arella_links['secondary'] ); ?>
			</ul>
		</nav>
	</div>
</header>
