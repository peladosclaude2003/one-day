<?php
/**
 * Cabecera: transparente sobre la portada y sólida al bajar. [H4] la misma en todo el sitio.
 * Con Elementor Pro, una cabecera del Theme Builder la reemplaza.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0B0E14">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Saltar al contenido', 'streaming' ); ?></a>
<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
	$mi_lista = st_url_mi_lista();
	?>
<header class="st-cab" data-st-cab>
	<div class="st-cab__in">
		<div class="st-cab__marca">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="st-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>

		<nav class="st-cab__nav" aria-label="<?php esc_attr_e( 'Principal', 'streaming' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'st-principal',
				'container'      => false,
				'menu_class'     => 'st-menu',
				'depth'          => 1,
				'fallback_cb'    => 'st_menu_respaldo',
			) );
			?>
		</nav>

		<div class="st-cab__acciones">
			<button type="button" class="st-cab__ico" data-st-abrir-busqueda aria-expanded="false" aria-controls="st-busqueda" aria-keyshortcuts="/">
				<svg class="st-i" aria-hidden="true"><use href="#st-i-buscar"/></svg>
				<span class="screen-reader-text"><?php esc_html_e( 'Buscar', 'streaming' ); ?></span>
			</button>
			<?php if ( $mi_lista ) : ?>
				<a class="st-cab__ico st-solo-escritorio" href="<?php echo esc_url( $mi_lista ); ?>">
					<svg class="st-i" aria-hidden="true"><use href="#st-i-lista"/></svg>
					<span class="screen-reader-text"><?php esc_html_e( 'Mi lista', 'streaming' ); ?></span>
					<span class="st-lista-n" data-st-lista-n hidden></span>
				</a>
			<?php endif; ?>
			<?php echo st_carrito_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado dentro. ?>
			<?php if ( st_hay_tienda() ) : ?>
				<a class="st-cab__ico st-solo-escritorio" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<svg class="st-i" aria-hidden="true"><use href="#st-i-usuario"/></svg>
					<span class="screen-reader-text"><?php echo is_user_logged_in() ? esc_html__( 'Mi cuenta', 'streaming' ) : esc_html__( 'Ingresar', 'streaming' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>

	<div class="st-busqueda" id="st-busqueda" hidden>
		<form class="st-busqueda__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="st-busqueda-campo"><?php esc_html_e( 'Buscar películas, series, documentales o productos', 'streaming' ); ?></label>
			<svg class="st-i" aria-hidden="true"><use href="#st-i-buscar"/></svg>
			<input type="search" id="st-busqueda-campo" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Títulos, géneros, personas…', 'streaming' ); ?>" autocomplete="off" enterkeyhint="search">
			<button type="button" class="st-cab__ico" data-st-cerrar-busqueda>
				<svg class="st-i" aria-hidden="true"><use href="#st-i-cerrar"/></svg>
				<span class="screen-reader-text"><?php esc_html_e( 'Cerrar la búsqueda', 'streaming' ); ?></span>
			</button>
		</form>
	</div>
</header>
<?php endif; ?>
