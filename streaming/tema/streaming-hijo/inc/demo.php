<?php
/**
 * Herramientas > Datos de prueba (streaming). SOLO PARA EL SITIO DE PRUEBA.
 *
 * Crea los géneros y 18 títulos inventados (datos/demo.json), productos virtuales para los que
 * se venden o alquilan, y las páginas Inicio (como portada) y Mi lista. Todo lo creado lleva la
 * marca _st_demo y se puede borrar con un clic.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

/** Tráiler de ejemplo: «Big Buck Bunny» (Blender Foundation, licencia CC BY 3.0). */
define( 'ST_TRAILER_DEMO', 'https://www.youtube.com/watch?v=aqz-KE-bpKQ' );

add_action( 'admin_menu', function () {
	add_management_page(
		__( 'Datos de prueba (streaming)', 'streaming' ),
		__( 'Datos de prueba (streaming)', 'streaming' ),
		'manage_options',
		'st-demo',
		'st_demo_pagina'
	);
} );

function st_demo_pagina() {
	$creados = get_posts( array( 'post_type' => array( 'titulo', 'product', 'page' ), 'post_status' => 'any', 'meta_key' => '_st_demo', 'posts_per_page' => -1, 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Datos de prueba (streaming)', 'streaming' ); ?></h1>
		<?php if ( isset( $_GET['st_hecho'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p><?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['st_hecho'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Crea 18 títulos inventados (películas, series y documentales), sus géneros, productos de la tienda para 6 de ellos y las páginas «Inicio» y «Mi lista». Úselo solo en el sitio de prueba.', 'streaming' ); ?></p>
		<p><?php echo esc_html( sprintf( __( 'Elementos de prueba que existen ahora: %d.', 'streaming' ), count( $creados ) ) ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-right:12px">
			<?php wp_nonce_field( 'st_demo' ); ?>
			<input type="hidden" name="action" value="st_demo_crear">
			<?php submit_button( __( 'Crear datos de prueba', 'streaming' ), 'primary', 'submit', false, $creados ? array( 'disabled' => 'disabled' ) : array() ); ?>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block" onsubmit="return confirm('<?php echo esc_js( __( '¿Borrar definitivamente todos los datos de prueba?', 'streaming' ) ); ?>');">
			<?php wp_nonce_field( 'st_demo' ); ?>
			<input type="hidden" name="action" value="st_demo_borrar">
			<?php submit_button( __( 'Borrar datos de prueba', 'streaming' ), 'delete', 'submit', false, $creados ? array() : array( 'disabled' => 'disabled' ) ); ?>
		</form>
	</div>
	<?php
}

function st_demo_volver( $mensaje ) {
	wp_safe_redirect( add_query_arg( array( 'page' => 'st-demo', 'st_hecho' => rawurlencode( $mensaje ) ), admin_url( 'tools.php' ) ) );
	exit;
}

add_action( 'admin_post_st_demo_crear', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tiene permiso.', 'streaming' ) );
	}
	check_admin_referer( 'st_demo' );

	$datos = json_decode( (string) file_get_contents( ST_DIR . '/datos/demo.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( empty( $datos['titulos'] ) ) {
		st_demo_volver( __( 'No se pudo leer datos/demo.json.', 'streaming' ) );
	}
	st_crear_formatos();

	$n     = 0;
	$total = count( $datos['titulos'] );
	foreach ( $datos['titulos'] as $i => $t ) {
		// Fechas escalonadas: los primeros salen como «Nuevo».
		$fecha = gmdate( 'Y-m-d H:i:s', time() - ( $i * 4 + 1 ) * DAY_IN_SECONDS );
		$id    = wp_insert_post( array(
			'post_type'     => 'titulo',
			'post_status'   => 'publish',
			'post_title'    => $t['titulo'],
			'post_excerpt'  => $t['sinopsis'],
			'post_content'  => '<p>' . $t['sinopsis'] . '</p><p>' . __( 'Texto de prueba: aquí va la sinopsis larga, sin revelar el final.', 'streaming' ) . '</p>',
			'post_date_gmt' => $fecha,
			'post_date'     => get_date_from_gmt( $fecha ),
		), true );
		if ( is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_st_demo', 1 );
		wp_set_object_terms( $id, $t['formato'], 'formato' );
		$generos = array();
		foreach ( $t['generos'] as $g ) {
			$existe    = term_exists( $g, 'genero' );
			$generos[] = $existe ? (int) $existe['term_id'] : (int) wp_insert_term( $g, 'genero' )['term_id'];
		}
		wp_set_object_terms( $id, $generos, 'genero' );

		$meta = array(
			'anio'          => $t['anio'],
			'clasificacion' => $t['clasificacion'],
			'calidad'       => $t['calidad'],
			'trailer'       => ST_TRAILER_DEMO,
			'direccion'     => __( 'Nombre de prueba', 'streaming' ),
			'reparto'       => __( 'Actriz de prueba, Actor de prueba, Elenco de prueba', 'streaming' ),
		);
		foreach ( array( 'duracion', 'temporadas', 'top' ) as $clave ) {
			if ( ! empty( $t[ $clave ] ) ) {
				$meta[ $clave ] = $t[ $clave ];
			}
		}
		if ( ! empty( $t['destacado'] ) ) {
			$meta['destacado'] = '1';
		}
		if ( ! empty( $t['producto'] ) && class_exists( 'WC_Product_Simple' ) ) {
			$producto = new WC_Product_Simple();
			$producto->set_name( ( 'alquilar' === $t['producto']['accion'] ? __( 'Alquiler 48 h: ', 'streaming' ) : __( 'Compra: ', 'streaming' ) ) . $t['titulo'] );
			$producto->set_regular_price( $t['producto']['precio'] );
			$producto->set_virtual( true );
			$producto->set_sold_individually( true );
			$producto->set_short_description( $t['sinopsis'] );
			$producto->set_status( 'publish' );
			$pid = $producto->save();
			update_post_meta( $pid, '_st_demo', 1 );
			$meta['producto'] = $pid;
			$meta['accion']   = $t['producto']['accion'];
		}
		foreach ( $meta as $clave => $valor ) {
			update_post_meta( $id, '_st_' . $clave, $valor );
		}
		$n++;
	}

	// Páginas.
	$inicio = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => __( 'Inicio', 'streaming' ),
		'post_name'    => 'inicio',
		'post_content' => implode( "\n\n", array(
			'[st_portada]',
			'[st_mi_lista]',
			'[st_top10 titulo="Top 10 de hoy"]',
			'[st_fila titulo="Series que enganchan" formato="serie"]',
			'[st_fila titulo="Películas para el fin de semana" formato="pelicula" estilo="ancho"]',
			'[st_fila titulo="Documentales" formato="documental"]',
			'[st_fila titulo="Para ver en familia" genero="familiar" orden="azar"]',
		) ),
	) );
	update_post_meta( $inicio, '_st_demo', 1 );
	update_post_meta( $inicio, '_wp_page_template', 'template-ancho.php' );

	if ( ! get_page_by_path( 'mi-lista' ) ) {
		$lista = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => __( 'Mi lista', 'streaming' ),
			'post_name'    => 'mi-lista',
			'post_content' => '[st_mi_lista vista="rejilla"]',
		) );
		update_post_meta( $lista, '_st_demo', 1 );
	}

	update_option( 'st_demo_portada_anterior', array( get_option( 'show_on_front' ), get_option( 'page_on_front' ) ) );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $inicio );
	flush_rewrite_rules();

	/* translators: 1: creados, 2: total */
	st_demo_volver( sprintf( __( 'Listo: %1$d de %2$d títulos creados. «Inicio» es ahora la portada del sitio.', 'streaming' ), $n, $total ) );
} );

add_action( 'admin_post_st_demo_borrar', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tiene permiso.', 'streaming' ) );
	}
	check_admin_referer( 'st_demo' );
	$ids = get_posts( array( 'post_type' => array( 'titulo', 'product', 'page' ), 'post_status' => 'any', 'meta_key' => '_st_demo', 'posts_per_page' => -1, 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
	$anterior = get_option( 'st_demo_portada_anterior' );
	if ( is_array( $anterior ) ) {
		update_option( 'show_on_front', $anterior[0] );
		update_option( 'page_on_front', $anterior[1] );
		delete_option( 'st_demo_portada_anterior' );
	}
	/* translators: %d: elementos */
	st_demo_volver( sprintf( __( 'Se borraron %d elementos de prueba. Los géneros se conservan.', 'streaming' ), count( $ids ) ) );
} );
