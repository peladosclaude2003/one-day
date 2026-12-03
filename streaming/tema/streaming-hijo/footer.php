<?php
/**
 * Pie, barra inferior en el móvil, ventana del tráiler y avisos.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) :
	?>
<footer class="st-pie">
	<div class="st-pie__in">
		<div class="st-pie__marca">
			<a class="st-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<p><?php echo esc_html( get_theme_mod( 'st_texto_pie', __( 'Películas, series y documentales para ver cuando usted quiera.', 'streaming' ) ) ); ?></p>
		</div>
		<nav class="st-pie__nav" aria-label="<?php esc_attr_e( 'Pie de página', 'streaming' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'st-pie',
				'container'      => false,
				'menu_class'     => 'st-pie__menu',
				'depth'          => 1,
				'fallback_cb'    => 'st_menu_respaldo',
			) );
			?>
		</nav>
		<p class="st-pie__legal">&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
	</div>
</footer>
<?php endif; ?>

<?php // Barra inferior en el móvil. [H6][H7] lo más usado al alcance del pulgar. ?>
<nav class="st-barra" aria-label="<?php esc_attr_e( 'Accesos rápidos', 'streaming' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><svg class="st-i" aria-hidden="true"><use href="#st-i-inicio"/></svg><span><?php esc_html_e( 'Inicio', 'streaming' ); ?></span></a>
	<button type="button" data-st-abrir-busqueda aria-controls="st-busqueda" aria-expanded="false"><svg class="st-i" aria-hidden="true"><use href="#st-i-buscar"/></svg><span><?php esc_html_e( 'Buscar', 'streaming' ); ?></span></button>
	<?php if ( st_url_mi_lista() ) : ?>
		<a href="<?php echo esc_url( st_url_mi_lista() ); ?>"<?php echo is_page( 'mi-lista' ) ? ' aria-current="page"' : ''; ?>><svg class="st-i" aria-hidden="true"><use href="#st-i-lista"/></svg><span><?php esc_html_e( 'Mi lista', 'streaming' ); ?></span></a>
	<?php endif; ?>
	<?php if ( st_hay_tienda() ) : ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo ( is_shop() || is_product() || is_product_taxonomy() ) ? ' aria-current="page"' : ''; ?>><svg class="st-i" aria-hidden="true"><use href="#st-i-tienda"/></svg><span><?php esc_html_e( 'Tienda', 'streaming' ); ?></span></a>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"<?php echo is_cart() ? ' aria-current="page"' : ''; ?>><svg class="st-i" aria-hidden="true"><use href="#st-i-carrito"/></svg><span><?php esc_html_e( 'Carrito', 'streaming' ); ?></span></a>
	<?php endif; ?>
</nav>

<dialog class="st-modal" id="st-modal" aria-labelledby="st-modal-titulo">
	<div class="st-modal__caja">
		<div class="st-modal__cab">
			<h2 class="st-modal__titulo" id="st-modal-titulo"></h2>
			<button type="button" class="st-cab__ico" data-st-cerrar-modal>
				<svg class="st-i" aria-hidden="true"><use href="#st-i-cerrar"/></svg>
				<span class="screen-reader-text"><?php esc_html_e( 'Cerrar el tráiler', 'streaming' ); ?></span>
			</button>
		</div>
		<div class="st-modal__video"></div>
	</div>
</dialog>

<div class="st-avisos" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
