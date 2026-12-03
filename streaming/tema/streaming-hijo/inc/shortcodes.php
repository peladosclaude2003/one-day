<?php
/**
 * Shortcodes para armar páginas en Elementor (widget «Shortcode»).
 *
 *   [st_portada]                                        Portada con los títulos destacados.
 *   [st_fila titulo="Series nuevas" formato="serie"]    Fila deslizable.
 *   [st_fila titulo="Para ver en familia" genero="familiar" estilo="ancho" orden="azar"]
 *   [st_top10 titulo="Top 10 de hoy"]                   Top 10 con números grandes.
 *   [st_mi_lista]                                       Mi lista del visitante (se guarda en su navegador).
 *   [st_rejilla formato="documental" cantidad="24"]     Rejilla de pósteres.
 *
 * Atributos comunes: formato (pelicula, serie, documental), genero (slug), cantidad,
 * orden (recientes, azar, titulo, anio), ids, excluir. Varios valores, separados por comas.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

function st_atts_base() {
	return array(
		'titulo'   => '',
		'formato'  => '',
		'genero'   => '',
		'cantidad' => 16,
		'orden'    => 'recientes',
		'ids'      => '',
		'excluir'  => '',
		'estilo'   => 'poster',
	);
}

add_shortcode( 'st_portada', function ( $atts ) {
	$atts = shortcode_atts( array_merge( st_atts_base(), array( 'cantidad' => 5, 'segundos' => 8, 'h1' => 'si' ) ), $atts, 'st_portada' );
	return st_portada( $atts );
} );

add_shortcode( 'st_fila', function ( $atts ) {
	$atts = shortcode_atts( st_atts_base(), $atts, 'st_fila' );
	if ( ! in_array( $atts['estilo'], array( 'poster', 'ancho' ), true ) ) {
		$atts['estilo'] = 'poster';
	}
	if ( '' === $atts['titulo'] ) {
		$atts['titulo'] = __( 'Recién añadidos', 'streaming' );
	}
	return st_fila( $atts );
} );

add_shortcode( 'st_top10', function ( $atts ) {
	$atts = shortcode_atts( array_merge( st_atts_base(), array( 'titulo' => __( 'Top 10 de hoy', 'streaming' ) ) ), $atts, 'st_top10' );
	return st_top10( $atts );
} );

add_shortcode( 'st_mi_lista', function ( $atts ) {
	$atts = shortcode_atts( array( 'titulo' => __( 'Mi lista', 'streaming' ), 'vista' => 'fila' ), $atts, 'st_mi_lista' );
	$vacio = '<p class="st-lista-vacia" hidden>' . esc_html__( 'Todavía no tiene nada en Mi lista. Pulse «+» en cualquier título para guardarlo aquí.', 'streaming' ) . '</p>';
	if ( 'rejilla' === $atts['vista'] ) {
		return '<section class="st-mi-lista st-mi-lista--rejilla" data-st-mi-lista="rejilla" aria-live="polite"><ul class="st-rejilla" role="list"></ul>' . $vacio . '</section>';
	}
	// En fila, se oculta entera mientras esté vacía (no estorba en la portada).
	return st_fila_envoltura( 'st-mi-lista', $atts['titulo'], '', '', 'poster', ' data-st-mi-lista="fila" hidden' );
} );

add_shortcode( 'st_rejilla', function ( $atts ) {
	$atts     = shortcode_atts( array_merge( st_atts_base(), array( 'cantidad' => 24 ) ), $atts, 'st_rejilla' );
	$consulta = new WP_Query( st_args_consulta( $atts ) );
	$html     = st_rejilla_posts( $consulta->posts );
	wp_reset_postdata();
	return ( $atts['titulo'] ? '<h2 class="st-seccion-titulo">' . esc_html( $atts['titulo'] ) . '</h2>' : '' ) . $html;
} );
