<?php
/**
 * WooCommerce: carrito en la cabecera, comprar o alquilar desde la ficha del título
 * y enlace de vuelta del producto al título.
 *
 * Cómo se vende un título: se crea un producto simple, «Virtual» (y «Descargable» si se entrega
 * un archivo), y se elige en el campo «Producto de la tienda» del título.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 400,
		'single_image_width'    => 800,
		'product_grid'          => array( 'default_columns' => 4, 'default_rows' => 3, 'min_columns' => 2, 'max_columns' => 5 ),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}, 20 );

/** ¿WooCommerce está activo? */
function st_hay_tienda() {
	return class_exists( 'WooCommerce' ) && function_exists( 'WC' );
}

/** Número de artículos en el carrito. */
function st_carrito_cantidad() {
	return ( st_hay_tienda() && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Ícono del carrito de la cabecera. [H1] la cifra cambia al añadir sin recargar la página.
 */
function st_carrito_html() {
	if ( ! st_hay_tienda() ) {
		return '';
	}
	$n = st_carrito_cantidad();
	return sprintf(
		'<a class="st-cab__ico st-carrito" href="%1$s" aria-label="%2$s"><svg class="st-i" aria-hidden="true"><use href="#st-i-carrito"/></svg><span class="st-carrito__n"%3$s>%4$d</span></a>',
		esc_url( wc_get_cart_url() ),
		/* translators: %d: artículos */
		esc_attr( sprintf( _n( 'Carrito: %d artículo', 'Carrito: %d artículos', $n, 'streaming' ), $n ) ),
		$n ? '' : ' hidden',
		$n
	);
}

add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragmentos ) {
	$fragmentos['a.st-carrito'] = st_carrito_html();
	return $fragmentos;
} );

/**
 * Botón «Comprar · $9,99» o «Alquilar · $4,99» del título. Añade al carrito sin salir de la página.
 * Si ya está en el carrito, lleva al carrito. [H5] no se puede añadir dos veces.
 */
function st_boton_tienda( $post_id ) {
	if ( ! st_hay_tienda() ) {
		return '';
	}
	$producto_id = (int) st_dato( 'producto', $post_id );
	$producto    = $producto_id ? wc_get_product( $producto_id ) : null;
	if ( ! $producto || ! $producto->is_purchasable() || ! $producto->is_in_stock() ) {
		return '';
	}
	$alquila = 'alquilar' === st_dato( 'accion', $post_id );
	$precio  = wp_strip_all_tags( wc_price( wc_get_price_to_display( $producto ) ) );

	if ( WC()->cart && WC()->cart->find_product_in_cart( WC()->cart->generate_cart_id( $producto_id ) ) ) {
		return sprintf(
			'<a class="st-btn st-btn--sec st-btn--en-carrito" href="%1$s"><svg class="st-i" aria-hidden="true"><use href="#st-i-ok"/></svg><span>%2$s</span></a>',
			esc_url( wc_get_cart_url() ),
			esc_html__( 'En su carrito', 'streaming' )
		);
	}

	if ( ! $producto->is_type( 'simple' ) ) {
		return sprintf(
			'<a class="st-btn st-btn--sec" href="%1$s"><svg class="st-i" aria-hidden="true"><use href="#st-i-carrito"/></svg><span>%2$s</span></a>',
			esc_url( $producto->get_permalink() ),
			esc_html__( 'Ver opciones', 'streaming' )
		);
	}

	$texto = $alquila
		/* translators: %s: precio */
		? sprintf( __( 'Alquilar · %s', 'streaming' ), $precio )
		/* translators: %s: precio */
		: sprintf( __( 'Comprar · %s', 'streaming' ), $precio );

	return sprintf(
		'<a class="st-btn st-btn--sec add_to_cart_button ajax_add_to_cart" href="%1$s" data-product_id="%2$d" data-quantity="1" rel="nofollow" aria-label="%3$s"><svg class="st-i" aria-hidden="true"><use href="#st-i-carrito"/></svg><span>%4$s</span></a>',
		esc_url( $producto->add_to_cart_url() ),
		$producto_id,
		/* translators: 1: acción y precio, 2: título */
		esc_attr( sprintf( __( '%1$s: %2$s', 'streaming' ), $texto, get_the_title( $post_id ) ) ),
		esc_html( $texto )
	);
}

/** Nota del alquiler junto al botón, en la ficha. [H10] */
function st_nota_alquiler( $post_id ) {
	if ( ! st_hay_tienda() || 'alquilar' !== st_dato( 'accion', $post_id ) || ! st_dato( 'producto', $post_id ) ) {
		return '';
	}
	return '<p class="st-nota">' . esc_html( get_theme_mod( 'st_texto_alquiler', __( 'El alquiler dura 48 horas desde que empieza a verlo. Tiene 30 días para empezar.', 'streaming' ) ) ) . '</p>';
}

/** En la página del producto, enlace al título del catálogo. */
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product ) {
		return;
	}
	$titulos = get_posts( array(
		'post_type'      => 'titulo',
		'posts_per_page' => 1,
		'meta_key'       => '_st_producto', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => $product->get_id(), // phpcs:ignore WordPress.DB.SlowDBQuery
		'fields'         => 'ids',
	) );
	if ( $titulos ) {
		printf(
			'<p class="st-producto-titulo"><a href="%1$s">%2$s</a></p>',
			esc_url( get_permalink( $titulos[0] ) ),
			esc_html__( 'Ver la ficha, el tráiler y el reparto', 'streaming' )
		);
	}
}, 25 );

/**
 * Los botones de compra aparecen fuera de la tienda (portada, fichas): cargamos el script de
 * «añadir al carrito» y el de fragmentos del carrito en todo el sitio.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! st_hay_tienda() ) {
		return;
	}
	if ( 'yes' === get_option( 'woocommerce_enable_ajax_add_to_cart' ) ) {
		wp_enqueue_script( 'wc-add-to-cart' );
	}
	wp_enqueue_script( 'wc-cart-fragments' );
}, 25 );

/** Productos por página en la tienda. */
add_filter( 'loop_shop_per_page', function () {
	return 12;
} );

/** Sin barra lateral de WooCommerce (Hello no la usa, pero algunos widgets la piden). */
add_action( 'wp', function () {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
} );
