<?php
/**
 * STREAMING · Tema hijo de Hello Elementor.
 *
 * Organización:
 *   inc/catalogo.php     Tipo de contenido «Título», formatos, géneros y datos de cada título.
 *   inc/plantillas.php   Funciones que pintan tarjetas, filas, portada, Top 10 y rejillas.
 *   inc/shortcodes.php   Shortcodes para usar en Elementor (widget «Shortcode»).
 *   inc/rest.php         Ruta REST que devuelve tarjetas (para «Mi lista»).
 *   inc/tienda.php       WooCommerce: carrito en la cabecera, compra y alquiler desde la ficha.
 *   inc/personalizar.php Color de acento y textos editables en Apariencia > Personalizar.
 *   inc/iconos.php       Íconos SVG propios.
 *   inc/demo.php         Herramientas > Datos de prueba (solo para el sitio de prueba).
 *
 * Heurísticas de Nielsen marcadas en el código como [H1]…[H10].
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

define( 'ST_VERSION', '0.1.0' );
define( 'ST_DIR', get_stylesheet_directory() );
define( 'ST_URI', get_stylesheet_directory_uri() );

require_once ST_DIR . '/inc/catalogo.php';
require_once ST_DIR . '/inc/plantillas.php';
require_once ST_DIR . '/inc/shortcodes.php';
require_once ST_DIR . '/inc/rest.php';
require_once ST_DIR . '/inc/personalizar.php';
require_once ST_DIR . '/inc/iconos.php';
require_once ST_DIR . '/inc/tienda.php';
if ( is_admin() ) {
	require_once ST_DIR . '/inc/demo.php';
}

/**
 * Soportes del tema y menús.
 */
add_action( 'after_setup_theme', function () {
	load_child_theme_textdomain( 'streaming', ST_DIR . '/languages' );

	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 64,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Póster vertical 2:3 y fondo horizontal 16:9.
	add_image_size( 'st-poster', 400, 600, true );
	add_image_size( 'st-ancho', 640, 360, true );
	add_image_size( 'st-fondo', 1920, 1080, true );

	register_nav_menus( array(
		'st-principal' => __( 'Cabecera (principal)', 'streaming' ),
		'st-pie'       => __( 'Pie de página', 'streaming' ),
	) );
}, 20 );

/**
 * Estilos y scripts. El CSS del padre se carga primero; el nuestro lo sobrescribe.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'st-fuentes',
		'https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	// Sin dependencia de nombre: el padre cambia el nombre de su hoja entre versiones. La prioridad 20 basta.
	wp_enqueue_style( 'st-streaming', ST_URI . '/assets/css/streaming.css', array( 'st-fuentes' ), ST_VERSION );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'st-tienda', ST_URI . '/assets/css/tienda.css', array( 'st-streaming' ), ST_VERSION );
	}

	wp_enqueue_script( 'st-streaming', ST_URI . '/assets/js/streaming.js', array(), ST_VERSION, true );
	wp_localize_script( 'st-streaming', 'ST', array(
		'rest'  => esc_url_raw( rest_url( 'streaming/v1/tarjetas' ) ),
		'texto' => array(
			'anadir'      => __( 'Añadir a Mi lista', 'streaming' ),
			'quitar'      => __( 'Quitar de Mi lista', 'streaming' ),
			'anadido'     => __( 'Se añadió a Mi lista', 'streaming' ),
			'quitado'     => __( 'Se quitó de Mi lista', 'streaming' ),
			'deshacer'    => __( 'Deshacer', 'streaming' ),
			'listaVacia'  => __( 'Todavía no tiene nada en Mi lista. Pulse «+» en cualquier título para guardarlo aquí.', 'streaming' ),
			'sinConexion' => __( 'No se pudo cargar Mi lista. Revise su conexión e inténtelo de nuevo.', 'streaming' ),
			'cerrar'         => __( 'Cerrar', 'streaming' ),
			'enCarrito'      => __( 'En su carrito', 'streaming' ),
			'carritoAnadido' => __( 'Se añadió a su carrito', 'streaming' ),
			'verCarrito'     => __( 'Ver carrito', 'streaming' ),
		),
	) );
}, 20 );

/** Conexión previa a Google Fonts para que el texto aparezca antes. */
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/** Hello Elementor: no cargar su cabecera y pie propios (usamos header.php y footer.php del hijo). */
add_filter( 'hello_elementor_header_footer', '__return_false' );

/** Clase en <body> para las páginas que empiezan con una portada a sangre (cabecera transparente). */
add_filter( 'body_class', function ( $clases ) {
	$clases[] = 'st';
	if ( is_singular( 'titulo' ) || is_front_page() || st_pagina_con_portada() ) {
		$clases[] = 'st-con-portada';
	}
	return $clases;
} );
