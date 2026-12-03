<?php
/**
 * Genera el prototipo navegable (streaming/prototipo/*.html) ejecutando el PHP REAL del tema
 * sobre un WordPress simulado que lee datos/demo.json. No hace falta WordPress instalado.
 *
 *   php streaming/fuentes/prototipo.php
 *
 * Simula lo mínimo: entradas, metadatos, términos, WP_Query, shortcodes, menús y un WooCommerce
 * de juguete (para el carrito y los botones de compra). Lo que pinte el prototipo es lo que pinta
 * el tema; las diferencias con un WordPress real son de CSS del padre (Hello) y de Elementor.
 */

error_reporting( E_ALL );
ini_set( 'display_errors', 'stderr' );

$RAIZ  = dirname( __DIR__ );
$TEMA  = $RAIZ . '/tema/streaming-hijo';
$SALIDA = $RAIZ . '/prototipo';
define( 'ABSPATH', '/' );
define( 'DAY_IN_SECONDS', 86400 );

/* ------------------------------------------------------------------ Datos simulados */

$GLOBALS['st_posts'] = array();
$GLOBALS['st_meta']  = array();
$GLOBALS['st_terms'] = array( 'formato' => array(), 'genero' => array() );
$GLOBALS['st_rel']   = array();
$GLOBALS['st_productos'] = array();

function sim_slug( $s ) {
	$s = strtolower( strtr( $s, array( 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n', 'Á' => 'a', 'É' => 'e', 'Ó' => 'o', 'Ú' => 'u', 'Í' => 'i' ) ) );
	return trim( preg_replace( '/[^a-z0-9]+/', '-', $s ), '-' );
}
function sim_term( $tax, $nombre, $slug = null ) {
	$slug = $slug ? $slug : sim_slug( $nombre );
	if ( ! isset( $GLOBALS['st_terms'][ $tax ][ $slug ] ) ) {
		$GLOBALS['st_terms'][ $tax ][ $slug ] = (object) array( 'term_id' => crc32( $tax . $slug ) % 100000, 'slug' => $slug, 'name' => $nombre, 'taxonomy' => $tax, 'parent' => 0 );
	}
	return $GLOBALS['st_terms'][ $tax ][ $slug ];
}
sim_term( 'formato', 'Películas', 'pelicula' );
sim_term( 'formato', 'Series', 'serie' );
sim_term( 'formato', 'Documentales', 'documental' );

$demo = json_decode( file_get_contents( $TEMA . '/datos/demo.json' ), true );
$ahora = time();
foreach ( $demo['titulos'] as $i => $t ) {
	$id = 101 + $i;
	$GLOBALS['st_posts'][ $id ] = (object) array(
		'ID' => $id, 'post_type' => 'titulo', 'post_title' => $t['titulo'], 'post_name' => sim_slug( $t['titulo'] ),
		'post_excerpt' => $t['sinopsis'], 'post_status' => 'publish',
		'post_content' => '<p>' . $t['sinopsis'] . '</p><p>Texto de prueba: aquí va la sinopsis larga, sin revelar el final.</p>',
		'fecha' => $ahora - ( $i * 4 + 1 ) * DAY_IN_SECONDS,
	);
	$GLOBALS['st_rel'][ $id ]['formato'] = array( $GLOBALS['st_terms']['formato'][ $t['formato'] ] );
	foreach ( $t['generos'] as $g ) {
		$GLOBALS['st_rel'][ $id ]['genero'][] = sim_term( 'genero', $g );
	}
	$m = array( 'anio' => $t['anio'], 'clasificacion' => $t['clasificacion'], 'calidad' => $t['calidad'], 'trailer' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'direccion' => 'Nombre de prueba', 'reparto' => 'Actriz de prueba, Actor de prueba, Elenco de prueba' );
	foreach ( array( 'duracion', 'temporadas', 'top' ) as $k ) {
		if ( ! empty( $t[ $k ] ) ) {
			$m[ $k ] = $t[ $k ];
		}
	}
	if ( ! empty( $t['destacado'] ) ) {
		$m['destacado'] = '1';
	}
	if ( ! empty( $t['producto'] ) ) {
		$pid = 900 + $i;
		$GLOBALS['st_productos'][ $pid ] = $t['producto']['precio'];
		$m['producto'] = $pid;
		$m['accion']   = $t['producto']['accion'];
	}
	foreach ( $m as $k => $v ) {
		$GLOBALS['st_meta'][ $id ][ '_st_' . $k ] = $v;
	}
}

/* ------------------------------------------------------------------ Estado de la «petición» */

$GLOBALS['sim'] = array( 'pagina' => 'inicio', 'objeto' => null, 'post' => null, 'body' => array() );

/* ------------------------------------------------------------------ Funciones de WordPress simuladas */

function add_action() {}
function add_filter() {}
function register_post_type() {}
function register_taxonomy() {}
function register_post_meta() {}
function register_nav_menus() {}
function add_theme_support() {}
function add_image_size() {}
function load_child_theme_textdomain() {}
function is_admin() { return false; }
function apply_filters( $h, $v ) { return $v; }
function __( $s ) { return $s; }
function _n( $a, $b, $n ) { return 1 === (int) $n ? $a : $b; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_url( $s ) { return esc_html( $s ); }
function esc_url_raw( $s ) { return $s; }
function esc_js( $s ) { return addslashes( $s ); }
function esc_html__( $s ) { return esc_html( $s ); }
function esc_attr__( $s ) { return esc_attr( $s ); }
function esc_html_e( $s ) { echo esc_html( $s ); }
function esc_attr_e( $s ) { echo esc_attr( $s ); }
function wp_kses_post( $s ) { return $s; }
function sanitize_title( $s ) { return sim_slug( $s ); }
function sanitize_hex_color( $s ) { return $s; }
function wp_unslash( $s ) { return $s; }
function wp_strip_all_tags( $s ) { return trim( strip_tags( $s ) ); }
function wp_parse_args( $a, $d ) { return array_merge( $d, (array) $a ); }
function wp_parse_id_list( $l ) { return array_values( array_unique( array_filter( array_map( 'absint', is_array( $l ) ? $l : preg_split( '/[\s,]+/', (string) $l ) ) ) ) ); }
function absint( $n ) { return abs( (int) $n ); }
function wp_list_pluck( $l, $c ) { return array_map( function ( $o ) use ( $c ) { return $o->$c; }, $l ); }
function is_wp_error( $x ) { return $x instanceof WP_Error; }
class WP_Error {}
function untrailingslashit( $s ) { return rtrim( $s, '/' ); }
function add_query_arg( $k, $v = null, $url = null ) {
	if ( is_array( $k ) ) { return $GLOBALS['sim']['archivo'] ?? ''; }
	return $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . $k . '=' . $v;
}
function home_url( $p = '/' ) { return '/' === $p ? 'index.html' : ltrim( $p, '/' ); }
function get_the_ID() { return $GLOBALS['sim']['post'] ? $GLOBALS['sim']['post']->ID : 0; }
function get_post( $id = null ) { return $id ? ( $GLOBALS['st_posts'][ $id ] ?? null ) : $GLOBALS['sim']['post']; }
function get_post_meta( $id, $k, $s = true ) { return $GLOBALS['st_meta'][ $id ][ $k ] ?? ''; }
function get_the_terms( $id, $tax ) { return $GLOBALS['st_rel'][ $id ][ $tax ] ?? false; }
function get_the_title( $p = null ) { $p = is_object( $p ) ? $p : get_post( $p ); return $p ? $p->post_title : ''; }
function get_permalink( $p = null ) { $p = is_object( $p ) ? $p : get_post( $p ); return $p ? ( 'page' === $p->post_type ? $p->post_name . '.html' : 'ver-' . $p->post_name . '.html' ) : ''; }
function get_post_time( $f, $gmt, $id ) { return $GLOBALS['st_posts'][ $id ]->fecha; }
function has_post_thumbnail() { return false; }
function get_the_post_thumbnail() { return ''; }
function get_post_thumbnail_id() { return 0; }
function wp_get_attachment_image() { return ''; }
function has_excerpt( $id ) { return '' !== get_post( $id )->post_excerpt; }
function get_the_excerpt( $id = null ) { return get_post( $id )->post_excerpt; }
function get_post_field( $f, $id ) { return get_post( $id )->$f; }
function wp_trim_words( $t, $n ) { return implode( ' ', array_slice( explode( ' ', strip_tags( $t ) ), 0, $n ) ) . '…'; }
function current_user_can() { return false; }
function get_term_link( $t, $tax = '' ) {
	$slug = is_object( $t ) ? $t->slug : $t;
	$tax  = is_object( $t ) ? $t->taxonomy : $tax;
	return isset( $GLOBALS['st_terms'][ $tax ][ $slug ] ) ? $tax . '-' . $slug . '.html' : new WP_Error();
}
function get_terms( $a ) { $t = array_values( $GLOBALS['st_terms'][ $a['taxonomy'] ] ); usort( $t, function ( $x, $y ) { return strcmp( $x->name, $y->name ); } ); return $t; }
function get_term_by( $f, $v, $tax ) { return $GLOBALS['st_terms'][ $tax ][ $v ] ?? false; }
function is_tax( $tax = '' ) { $o = $GLOBALS['sim']['objeto']; return $o && ( ! $tax || $o->taxonomy === $tax ); }
function get_queried_object() { return $GLOBALS['sim']['objeto']; }
function single_term_title() { return $GLOBALS['sim']['objeto']->name; }
function term_description() { return ''; }
function get_post_type_archive_link() { return 'catalogo.html'; }
function get_page_by_path( $p ) { return 'mi-lista' === $p ? (object) array( 'ID' => 2, 'post_type' => 'page', 'post_name' => 'mi-lista', 'post_status' => 'publish', 'post_title' => 'Mi lista' ) : null; }
function is_front_page() { return 'inicio' === $GLOBALS['sim']['pagina']; }
function is_page( $s = '' ) { return $GLOBALS['sim']['pagina'] === $s; }
function is_singular() { return in_array( $GLOBALS['sim']['pagina'], array( 'titulo', 'inicio', 'mi-lista' ), true ); }
function has_shortcode( $c, $s ) { return false !== strpos( $c, '[' . $s ); }
function get_theme_mod( $k, $d = '' ) { return $d; }
function get_option( $k ) { return 'woocommerce_enable_ajax_add_to_cart' === $k ? 'yes' : ''; }
function shortcode_atts( $d, $a ) { $a = (array) $a; $o = array(); foreach ( $d as $k => $v ) { $o[ $k ] = array_key_exists( $k, $a ) ? $a[ $k ] : $v; } return $o; }
$GLOBALS['sim_sc'] = array();
function add_shortcode( $n, $f ) { $GLOBALS['sim_sc'][ $n ] = $f; }
function do_shortcode( $c ) {
	return preg_replace_callback( '/\[(st_\w+)([^\]]*)\]/', function ( $m ) {
		preg_match_all( '/(\w+)="([^"]*)"/', $m[2], $p, PREG_SET_ORDER );
		$a = array();
		foreach ( $p as $x ) { $a[ $x[1] ] = $x[2]; }
		return call_user_func( $GLOBALS['sim_sc'][ $m[1] ], $a );
	}, $c );
}

class WP_Query {
	public $posts = array();
	public $found_posts = 0;
	function __construct( $a ) {
		$r = array_values( array_filter( $GLOBALS['st_posts'], function ( $p ) use ( $a ) {
			if ( ! empty( $a['post__in'] ) && ! in_array( $p->ID, $a['post__in'], true ) ) { return false; }
			if ( ! empty( $a['post__not_in'] ) && in_array( $p->ID, $a['post__not_in'], true ) ) { return false; }
			foreach ( $a['tax_query'] ?? array() as $tq ) {
				$slugs = wp_list_pluck( get_the_terms( $p->ID, $tq['taxonomy'] ) ?: array(), 'slug' );
				if ( ! array_intersect( $slugs, $tq['terms'] ) ) { return false; }
			}
			if ( ! empty( $a['meta_key'] ) ) {
				$v = get_post_meta( $p->ID, $a['meta_key'] );
				if ( '' === $v || ( isset( $a['meta_value'] ) && (string) $v !== (string) $a['meta_value'] ) ) { return false; }
			}
			return true;
		} ) );
		$o = $a['orderby'] ?? 'date';
		if ( 'rand' === $o ) { mt_srand( count( $r ) * 7 ); shuffle( $r ); }
		if ( 'title' === $o ) { usort( $r, function ( $x, $y ) { return strcoll( $x->post_title, $y->post_title ); } ); }
		if ( 'meta_value_num' === $o ) {
			usort( $r, function ( $x, $y ) use ( $a ) { $d = (float) get_post_meta( $x->ID, $a['meta_key'] ) <=> (float) get_post_meta( $y->ID, $a['meta_key'] ); return 'DESC' === ( $a['order'] ?? 'DESC' ) ? -$d : $d; } );
		}
		if ( 'post__in' === $o ) { usort( $r, function ( $x, $y ) use ( $a ) { return array_search( $x->ID, $a['post__in'], true ) <=> array_search( $y->ID, $a['post__in'], true ); } ); }
		if ( 'date' === $o ) { usort( $r, function ( $x, $y ) { return $y->fecha <=> $x->fecha; } ); }
		$this->found_posts = count( $r );
		$n = $a['posts_per_page'] ?? 10;
		$this->posts = $n > 0 ? array_slice( $r, 0, $n ) : $r;
	}
	function have_posts() { return (bool) $this->posts; }
}
function wp_reset_postdata() {}
function get_posts( $a ) { $q = new WP_Query( $a ); return $q->posts; }

/* Bucle principal */
$GLOBALS['sim_bucle'] = 0;
function have_posts() { return 0 === $GLOBALS['sim_bucle']++ && $GLOBALS['sim']['post']; }
function the_post() {}
function get_the_content() { return $GLOBALS['sim']['post']->post_content; }
function the_content() { echo do_shortcode( $GLOBALS['sim']['post']->post_content ); }
function the_excerpt() { echo '<p>' . esc_html( $GLOBALS['sim']['post']->post_excerpt ) . '</p>'; }
function the_posts_pagination() {}
function get_search_query() { return ''; }

/* Plantilla */
function language_attributes() { echo 'lang="es"'; }
function bloginfo( $k ) { echo 'name' === $k ? 'Estrena' : 'UTF-8'; }
function get_bloginfo() { return 'Estrena'; }
function has_custom_logo() { return false; }
function body_class() { echo 'class="' . esc_attr( implode( ' ', $GLOBALS['sim']['body'] ) ) . '"'; }
function wp_body_open() { echo st_iconos_svg(); }
function wp_nav_menu( $a ) { call_user_func( $a['fallback_cb'], $a ); }
function get_header() { global $TEMA; include $TEMA . '/header.php'; }
function get_footer() { global $TEMA; include $TEMA . '/footer.php'; }
function wp_head() {
	echo '<title>' . esc_html( $GLOBALS['sim']['titulo'] ) . ' · Estrena (prototipo)</title>' . "\n";
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap">' . "\n";
	// Lo esencial del reinicio de Hello Elementor, para parecerse al sitio real.
	echo '<style>*,*::before,*::after{box-sizing:border-box}body{margin:0}img{max-width:100%;height:auto}.screen-reader-text{clip:rect(1px,1px,1px,1px);height:1px;overflow:hidden;position:absolute!important;width:1px;word-wrap:normal!important}</style>' . "\n";
	echo '<link rel="stylesheet" href="../tema/streaming-hijo/assets/css/streaming.css">' . "\n";
	echo '<link rel="stylesheet" href="../tema/streaming-hijo/assets/css/tienda.css">' . "\n";
}
function wp_footer() {
	echo '<script>window.ST=' . json_encode( array( 'rest' => 'tarjetas.json', 'texto' => (object) array() ) ) . ';</script>' . "\n";
	echo '<script src="../tema/streaming-hijo/assets/js/streaming.js"></script>' . "\n";
}

/* WooCommerce de juguete: carrito vacío, productos simples virtuales. */
class WooCommerce {}
class Sim_Carrito { function get_cart_contents_count() { return 0; } function find_product_in_cart() { return ''; } function generate_cart_id( $id ) { return $id; } }
class Sim_Producto {
	public $id;
	function __construct( $id ) { $this->id = $id; }
	function is_purchasable() { return true; }
	function is_in_stock() { return true; }
	function is_type( $t ) { return 'simple' === $t; }
	function get_permalink() { return 'tienda.html'; }
	function add_to_cart_url() { return '?add-to-cart=' . $this->id; }
}
function WC() { static $wc; if ( ! $wc ) { $wc = new stdClass(); $wc->cart = new Sim_Carrito(); } return $wc; }
function wc_get_product( $id ) { return isset( $GLOBALS['st_productos'][ $id ] ) ? new Sim_Producto( $id ) : null; }
function wc_get_price_to_display( $p ) { return $GLOBALS['st_productos'][ $p->id ]; }
function wc_price( $v ) { return '<span class="woocommerce-Price-amount">$' . number_format( (float) $v, 2, ',', '.' ) . '</span>'; }
function wc_get_cart_url() { return 'carrito.html'; }
function wc_get_page_permalink( $p ) { return 'shop' === $p ? 'tienda.html' : 'cuenta.html'; }
function is_shop() { return false; }
function is_product() { return false; }
function is_product_taxonomy() { return false; }
function is_cart() { return false; }
function is_user_logged_in() { return false; }

/* ------------------------------------------------------------------ Cargar el tema */

foreach ( array( 'catalogo', 'plantillas', 'shortcodes', 'iconos', 'tienda' ) as $f ) {
	require $TEMA . '/inc/' . $f . '.php';
}

function sim_pagina( $archivo, $pagina, $titulo, $body, $plantilla, $post = null, $objeto = null ) {
	global $TEMA, $SALIDA, $wp_query;
	$GLOBALS['sim'] = array( 'pagina' => $pagina, 'titulo' => $titulo, 'post' => $post, 'objeto' => $objeto, 'body' => $body, 'archivo' => $archivo );
	$GLOBALS['sim_bucle'] = 0;
	ob_start();
	include $TEMA . '/' . $plantilla;
	file_put_contents( $SALIDA . '/' . $archivo, ob_get_clean() );
	echo "  $archivo\n";
}

@mkdir( $SALIDA );
echo "Generando el prototipo:\n";

// Portada: la misma página «Inicio» que crea Herramientas > Datos de prueba.
$inicio = (object) array( 'ID' => 1, 'post_type' => 'page', 'post_name' => 'index', 'post_title' => 'Inicio', 'post_excerpt' => '', 'post_content' => implode( "\n", array(
	'[st_portada]',
	'[st_mi_lista]',
	'[st_top10 titulo="Top 10 de hoy"]',
	'[st_fila titulo="Series que enganchan" formato="serie"]',
	'[st_fila titulo="Películas para el fin de semana" formato="pelicula" estilo="ancho"]',
	'[st_fila titulo="Documentales" formato="documental"]',
	'[st_fila titulo="Para ver en familia" genero="familiar" orden="azar"]',
) ) );
sim_pagina( 'index.html', 'inicio', 'Inicio', array( 'st', 'st-con-portada', 'home' ), 'template-ancho.php', $inicio );

$lista = (object) array( 'ID' => 2, 'post_type' => 'page', 'post_name' => 'mi-lista', 'post_title' => 'Mi lista', 'post_excerpt' => '', 'post_content' => '<div class="st-contenedor st-archivo__cab"><h1 class="st-archivo__titulo">Mi lista</h1></div>[st_mi_lista vista="rejilla"]' );
sim_pagina( 'mi-lista.html', 'mi-lista', 'Mi lista', array( 'st' ), 'template-ancho.php', $lista );

foreach ( $GLOBALS['st_posts'] as $p ) {
	sim_pagina( get_permalink( $p ), 'titulo', $p->post_title, array( 'st', 'st-con-portada', 'single-titulo' ), 'single-titulo.php', $p );
}

foreach ( array( 'formato', 'genero' ) as $tax ) {
	foreach ( $GLOBALS['st_terms'][ $tax ] as $term ) {
		$wp_query = new WP_Query( array( 'posts_per_page' => 24, 'tax_query' => array( array( 'taxonomy' => $tax, 'terms' => array( $term->slug ) ) ) ) );
		sim_pagina( $tax . '-' . $term->slug . '.html', 'archivo', $term->name, array( 'st', 'archive' ), 'archive-titulo.php', null, $term );
	}
}
$wp_query = new WP_Query( array( 'posts_per_page' => 24 ) );
sim_pagina( 'catalogo.html', 'archivo', 'Todo el catálogo', array( 'st', 'archive' ), 'archive-titulo.php' );

// Respuesta de la ruta REST para «Mi lista» (el prototipo la sirve como archivo).
$tarjetas = array();
foreach ( $GLOBALS['st_posts'] as $p ) {
	$tarjetas[] = array( 'id' => $p->ID, 'html' => st_tarjeta( $p->ID ) );
}
file_put_contents( $SALIDA . '/tarjetas.json', json_encode( array( 'tarjetas' => $tarjetas ), JSON_UNESCAPED_UNICODE ) );
echo "  tarjetas.json\nListo.\n";
