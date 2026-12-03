<?php
/**
 * Apariencia > Personalizar > Streaming: color de acento y textos.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( WP_Customize_Manager $wp ) {
	$wp->add_section( 'st_seccion', array(
		'title'    => __( 'Streaming', 'streaming' ),
		'priority' => 30,
	) );

	$wp->add_setting( 'st_acento', array(
		'default'           => '#FFB020',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp->add_control( new WP_Customize_Color_Control( $wp, 'st_acento', array(
		'label'       => __( 'Color de acento (10 %)', 'streaming' ),
		'description' => __( 'Solo para la acción principal, el Top 10 y las marcas de estado. Debe ser claro: el texto encima es oscuro.', 'streaming' ),
		'section'     => 'st_seccion',
	) ) );

	$textos = array(
		'st_texto_alquiler' => array( __( 'Nota del alquiler', 'streaming' ), __( 'El alquiler dura 48 horas desde que empieza a verlo. Tiene 30 días para empezar.', 'streaming' ) ),
		'st_texto_pie'      => array( __( 'Texto del pie', 'streaming' ), __( 'Películas, series y documentales para ver cuando usted quiera.', 'streaming' ) ),
	);
	foreach ( $textos as $id => $t ) {
		$wp->add_setting( $id, array(
			'default'           => $t[1],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp->add_control( $id, array(
			'label'   => $t[0],
			'section' => 'st_seccion',
			'type'    => 'textarea',
		) );
	}
} );

/** Cambia la variable --st-acento si se eligió otro color. */
add_action( 'wp_enqueue_scripts', function () {
	$acento = get_theme_mod( 'st_acento', '#FFB020' );
	if ( $acento && '#FFB020' !== strtoupper( $acento ) ) {
		wp_add_inline_style( 'st-streaming', ':root{--st-acento:' . sanitize_hex_color( $acento ) . '}' );
	}
}, 30 );
