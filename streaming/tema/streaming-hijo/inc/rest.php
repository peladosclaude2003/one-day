<?php
/**
 * GET /wp-json/streaming/v1/tarjetas?ids=3,8,15
 * Devuelve el HTML de las tarjetas, en el mismo orden. Lo usa «Mi lista», que vive en el navegador.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', function () {
	register_rest_route( 'streaming/v1', '/tarjetas', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array(
			'ids' => array(
				'required'          => true,
				'sanitize_callback' => function ( $valor ) {
					return array_slice( wp_parse_id_list( $valor ), 0, 60 );
				},
			),
		),
		'callback'            => function ( WP_REST_Request $peticion ) {
			$ids = $peticion->get_param( 'ids' );
			if ( ! $ids ) {
				return array( 'tarjetas' => array() );
			}
			$posts = get_posts( array(
				'post_type'      => 'titulo',
				'post_status'    => 'publish',
				'post__in'       => $ids,
				'orderby'        => 'post__in',
				'posts_per_page' => count( $ids ),
			) );
			$tarjetas = array();
			foreach ( $posts as $post ) {
				$tarjetas[] = array( 'id' => $post->ID, 'html' => st_tarjeta( $post->ID ) );
			}
			return array( 'tarjetas' => $tarjetas );
		},
	) );
} );
