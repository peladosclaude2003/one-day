<?php
/**
 * Catálogo: tipo de contenido «Título» (películas, series y documentales).
 *
 * - Formato (fijo): Película, Serie, Documental. Cada uno tiene su archivo en /formato/<slug>/.
 * - Género (libre, jerárquico): Drama, Comedia, Naturaleza…
 * - Imagen destacada = póster vertical 2:3. «Imagen de fondo» = 16:9 para la portada y la ficha.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

/** Formatos fijos del catálogo: slug => [singular, plural]. */
function st_formatos() {
	return array(
		'pelicula'   => array( __( 'Película', 'streaming' ), __( 'Películas', 'streaming' ) ),
		'serie'      => array( __( 'Serie', 'streaming' ), __( 'Series', 'streaming' ) ),
		'documental' => array( __( 'Documental', 'streaming' ), __( 'Documentales', 'streaming' ) ),
	);
}

/** Clasificaciones por edad. [H2] las mismas que se usan en cines y televisión. */
function st_clasificaciones() {
	return array(
		'TP'  => __( 'Todo público', 'streaming' ),
		'+7'  => __( 'Mayores de 7 años', 'streaming' ),
		'+12' => __( 'Mayores de 12 años', 'streaming' ),
		'+16' => __( 'Mayores de 16 años', 'streaming' ),
		'+18' => __( 'Solo adultos', 'streaming' ),
	);
}

/**
 * Campos de cada título. tipo: texto, numero, url, casilla, lista, imagen, producto.
 */
function st_campos() {
	return array(
		'anio'          => array( 'etiqueta' => __( 'Año', 'streaming' ), 'tipo' => 'numero', 'min' => 1900, 'max' => 2100 ),
		'duracion'      => array( 'etiqueta' => __( 'Duración (minutos)', 'streaming' ), 'tipo' => 'numero', 'min' => 1, 'max' => 999, 'ayuda' => __( 'Películas y documentales.', 'streaming' ) ),
		'temporadas'    => array( 'etiqueta' => __( 'Temporadas', 'streaming' ), 'tipo' => 'numero', 'min' => 1, 'max' => 99, 'ayuda' => __( 'Solo series.', 'streaming' ) ),
		'clasificacion' => array( 'etiqueta' => __( 'Clasificación', 'streaming' ), 'tipo' => 'lista', 'opciones' => st_clasificaciones() ),
		'calidad'       => array( 'etiqueta' => __( 'Calidad', 'streaming' ), 'tipo' => 'lista', 'opciones' => array( 'HD' => 'HD', '4K' => '4K' ) ),
		'trailer'       => array( 'etiqueta' => __( 'Tráiler (enlace de YouTube o Vimeo)', 'streaming' ), 'tipo' => 'url' ),
		'video'         => array( 'etiqueta' => __( 'Enlace para ver el título', 'streaming' ), 'tipo' => 'url', 'ayuda' => __( 'Página o reproductor donde se ve el título completo. Si está vacío, el botón principal es «Ver tráiler».', 'streaming' ) ),
		'direccion'     => array( 'etiqueta' => __( 'Dirección', 'streaming' ), 'tipo' => 'texto' ),
		'reparto'       => array( 'etiqueta' => __( 'Reparto (separado por comas)', 'streaming' ), 'tipo' => 'texto' ),
		'fondo'         => array( 'etiqueta' => __( 'Imagen de fondo 16:9', 'streaming' ), 'tipo' => 'imagen', 'ayuda' => __( 'Mínimo 1920 × 1080 px. Se usa en la portada y en la ficha.', 'streaming' ) ),
		'destacado'     => array( 'etiqueta' => __( 'Mostrar en la portada', 'streaming' ), 'tipo' => 'casilla' ),
		'top'           => array( 'etiqueta' => __( 'Puesto en el Top 10 (1–10)', 'streaming' ), 'tipo' => 'numero', 'min' => 1, 'max' => 10 ),
		'producto'      => array( 'etiqueta' => __( 'Producto de la tienda', 'streaming' ), 'tipo' => 'producto', 'ayuda' => __( 'Producto de WooCommerce para comprar o alquilar este título.', 'streaming' ) ),
		'accion'        => array( 'etiqueta' => __( 'El producto es para', 'streaming' ), 'tipo' => 'lista', 'opciones' => array( 'comprar' => __( 'Comprar', 'streaming' ), 'alquilar' => __( 'Alquilar', 'streaming' ) ) ),
	);
}

/** Lee un campo de un título. */
function st_dato( $clave, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return get_post_meta( $post_id, '_st_' . $clave, true );
}

/**
 * Registro del tipo de contenido y las taxonomías.
 */
add_action( 'init', function () {
	register_post_type( 'titulo', array(
		'labels'        => array(
			'name'               => __( 'Catálogo', 'streaming' ),
			'singular_name'      => __( 'Título', 'streaming' ),
			'menu_name'          => __( 'Catálogo', 'streaming' ),
			'all_items'          => __( 'Todos los títulos', 'streaming' ),
			'add_new'            => __( 'Añadir título', 'streaming' ),
			'add_new_item'       => __( 'Añadir título', 'streaming' ),
			'edit_item'          => __( 'Editar título', 'streaming' ),
			'new_item'           => __( 'Nuevo título', 'streaming' ),
			'view_item'          => __( 'Ver título', 'streaming' ),
			'search_items'       => __( 'Buscar títulos', 'streaming' ),
			'not_found'          => __( 'No hay títulos.', 'streaming' ),
			'not_found_in_trash' => __( 'No hay títulos en la papelera.', 'streaming' ),
			'featured_image'     => __( 'Póster vertical (2:3)', 'streaming' ),
			'set_featured_image' => __( 'Elegir póster', 'streaming' ),
		),
		'public'        => true,
		'has_archive'   => 'catalogo',
		'rewrite'       => array( 'slug' => 'ver', 'with_front' => false ),
		'menu_icon'     => 'dashicons-format-video',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'elementor' ),
		'show_in_rest'  => true,
	) );

	register_taxonomy( 'formato', 'titulo', array(
		'labels'            => array(
			'name'          => __( 'Formatos', 'streaming' ),
			'singular_name' => __( 'Formato', 'streaming' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'formato', 'with_front' => false ),
		// Los formatos son fijos: no se crean ni se borran desde el escritorio.
		'capabilities'      => array(
			'manage_terms' => 'manage_options',
			'edit_terms'   => 'manage_options',
			'delete_terms' => 'do_not_allow',
			'assign_terms' => 'edit_posts',
		),
	) );

	register_taxonomy( 'genero', 'titulo', array(
		'labels'            => array(
			'name'          => __( 'Géneros', 'streaming' ),
			'singular_name' => __( 'Género', 'streaming' ),
			'add_new_item'  => __( 'Añadir género', 'streaming' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'genero', 'with_front' => false ),
	) );

	foreach ( array_keys( st_campos() ) as $clave ) {
		register_post_meta( 'titulo', '_st_' . $clave, array(
			'single'        => true,
			'show_in_rest'  => false,
			'auth_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
} );

/** Crea los formatos al activar el tema y actualiza los enlaces permanentes. */
function st_crear_formatos() {
	foreach ( st_formatos() as $slug => $nombres ) {
		if ( ! term_exists( $slug, 'formato' ) ) {
			wp_insert_term( $nombres[1], 'formato', array( 'slug' => $slug ) );
		}
	}
}
add_action( 'after_switch_theme', function () {
	// init ya corrió: registramos de nuevo por si acaso y vaciamos las reglas.
	st_crear_formatos();
	flush_rewrite_rules();
} );

/**
 * Caja «Datos del título» en el editor.
 */
add_action( 'add_meta_boxes_titulo', function () {
	add_meta_box( 'st-datos', __( 'Datos del título', 'streaming' ), 'st_caja_datos', 'titulo', 'normal', 'high' );
} );

function st_caja_datos( $post ) {
	wp_nonce_field( 'st_guardar_datos', 'st_datos_nonce' );
	echo '<div class="st-admin-campos">';
	foreach ( st_campos() as $clave => $campo ) {
		$nombre = 'st_' . $clave;
		$valor  = get_post_meta( $post->ID, '_st_' . $clave, true );
		echo '<p class="st-admin-campo st-admin-campo--' . esc_attr( $campo['tipo'] ) . '">';
		if ( 'casilla' === $campo['tipo'] ) {
			printf(
				'<label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label>',
				esc_attr( $nombre ),
				checked( $valor, '1', false ),
				esc_html( $campo['etiqueta'] )
			);
		} else {
			printf( '<label for="%1$s"><strong>%2$s</strong></label><br>', esc_attr( $nombre ), esc_html( $campo['etiqueta'] ) );
			switch ( $campo['tipo'] ) {
				case 'numero':
					printf(
						'<input type="number" id="%1$s" name="%1$s" value="%2$s" min="%3$d" max="%4$d" class="small-text">',
						esc_attr( $nombre ),
						esc_attr( $valor ),
						(int) $campo['min'],
						(int) $campo['max']
					);
					break;
				case 'url':
					printf( '<input type="url" id="%1$s" name="%1$s" value="%2$s" class="widefat" placeholder="https://">', esc_attr( $nombre ), esc_attr( $valor ) );
					break;
				case 'lista':
					printf( '<select id="%1$s" name="%1$s"><option value="">—</option>', esc_attr( $nombre ) );
					foreach ( $campo['opciones'] as $op => $texto ) {
						printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $op ), selected( $valor, $op, false ), esc_html( $op === $texto ? $texto : $op . ' · ' . $texto ) );
					}
					echo '</select>';
					break;
				case 'imagen':
					$src = $valor ? wp_get_attachment_image_url( (int) $valor, 'st-ancho' ) : '';
					printf(
						'<input type="hidden" id="%1$s" name="%1$s" value="%2$s"><img class="st-admin-vista" src="%3$s" alt="" %4$s><br><button type="button" class="button st-admin-elegir" data-campo="%1$s">%5$s</button> <button type="button" class="button-link st-admin-quitar" data-campo="%1$s" %4$s>%6$s</button>',
						esc_attr( $nombre ),
						esc_attr( $valor ),
						esc_url( $src ),
						$src ? '' : 'hidden',
						esc_html__( 'Elegir imagen', 'streaming' ),
						esc_html__( 'Quitar', 'streaming' )
					);
					break;
				case 'producto':
					if ( function_exists( 'wc_get_products' ) ) {
						$productos = wc_get_products( array( 'limit' => 200, 'status' => 'publish', 'orderby' => 'title', 'order' => 'ASC' ) );
						printf( '<select id="%1$s" name="%1$s"><option value="">%2$s</option>', esc_attr( $nombre ), esc_html__( '— Sin producto —', 'streaming' ) );
						foreach ( $productos as $producto ) {
							printf(
								'<option value="%1$d" %2$s>%3$s (%4$s)</option>',
								(int) $producto->get_id(),
								selected( (int) $valor, $producto->get_id(), false ),
								esc_html( $producto->get_name() ),
								esc_html( wp_strip_all_tags( wc_price( $producto->get_price() ) ) )
							);
						}
						echo '</select>';
					} else {
						echo '<em>' . esc_html__( 'Active WooCommerce para vender o alquilar títulos.', 'streaming' ) . '</em>';
					}
					break;
				default:
					printf( '<input type="text" id="%1$s" name="%1$s" value="%2$s" class="widefat">', esc_attr( $nombre ), esc_attr( $valor ) );
			}
		}
		if ( ! empty( $campo['ayuda'] ) ) {
			echo '<br><span class="description">' . esc_html( $campo['ayuda'] ) . '</span>';
		}
		echo '</p>';
	}
	echo '</div>';
	echo '<p class="description">' . esc_html__( 'La sinopsis corta va en «Extracto». El texto largo, en el editor.', 'streaming' ) . '</p>';
}

add_action( 'save_post_titulo', function ( $post_id ) {
	if ( ! isset( $_POST['st_datos_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['st_datos_nonce'] ), 'st_guardar_datos' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( st_campos() as $clave => $campo ) {
		$nombre = 'st_' . $clave;
		$crudo  = isset( $_POST[ $nombre ] ) ? wp_unslash( $_POST[ $nombre ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		switch ( $campo['tipo'] ) {
			case 'numero':
				$valor = '' === $crudo ? '' : max( $campo['min'], min( $campo['max'], (int) $crudo ) );
				break;
			case 'imagen':
			case 'producto':
				$valor = absint( $crudo ) ? absint( $crudo ) : '';
				break;
			case 'url':
				$valor = esc_url_raw( $crudo );
				break;
			case 'casilla':
				$valor = $crudo ? '1' : '';
				break;
			case 'lista':
				$valor = array_key_exists( $crudo, $campo['opciones'] ) ? $crudo : '';
				break;
			default:
				$valor = sanitize_text_field( $crudo );
		}
		if ( '' === $valor ) {
			delete_post_meta( $post_id, '_st_' . $clave );
		} else {
			update_post_meta( $post_id, '_st_' . $clave, $valor );
		}
	}
} );

/** Selector de imágenes de WordPress para «Imagen de fondo». */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$pantalla = get_current_screen();
	if ( ! $pantalla || 'titulo' !== $pantalla->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'st-admin', ST_URI . '/assets/js/admin.js', array( 'jquery' ), ST_VERSION, true );
	wp_add_inline_style( 'wp-admin', '.st-admin-campos{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:4px 20px}.st-admin-campo--url,.st-admin-campo--imagen,.st-admin-campo--texto{grid-column:1/-1}.st-admin-vista{display:block;max-width:320px;height:auto;margin:6px 0;border-radius:4px}' );
} );

/** Columnas útiles en la lista del catálogo. [H6] ver de un vistazo qué falta. */
add_filter( 'manage_titulo_posts_columns', function ( $columnas ) {
	$nuevas = array();
	foreach ( $columnas as $clave => $nombre ) {
		if ( 'title' === $clave ) {
			$nuevas['st_poster'] = __( 'Póster', 'streaming' );
		}
		$nuevas[ $clave ] = $nombre;
		if ( 'title' === $clave ) {
			$nuevas['st_anio']      = __( 'Año', 'streaming' );
			$nuevas['st_portada']   = __( 'Portada', 'streaming' );
			$nuevas['st_top']       = __( 'Top', 'streaming' );
			$nuevas['st_producto']  = __( 'Tienda', 'streaming' );
		}
	}
	return $nuevas;
} );

add_action( 'manage_titulo_posts_custom_column', function ( $columna, $post_id ) {
	switch ( $columna ) {
		case 'st_poster':
			echo has_post_thumbnail( $post_id ) ? get_the_post_thumbnail( $post_id, array( 40, 60 ) ) : '—';
			break;
		case 'st_anio':
			echo esc_html( st_dato( 'anio', $post_id ) ? st_dato( 'anio', $post_id ) : '—' );
			break;
		case 'st_portada':
			echo st_dato( 'destacado', $post_id ) ? '✔' : '';
			break;
		case 'st_top':
			echo esc_html( st_dato( 'top', $post_id ) ? '#' . st_dato( 'top', $post_id ) : '' );
			break;
		case 'st_producto':
			$producto = st_dato( 'producto', $post_id );
			echo $producto ? esc_html( 'alquilar' === st_dato( 'accion', $post_id ) ? __( 'Alquiler', 'streaming' ) : __( 'Venta', 'streaming' ) ) : '';
			break;
	}
}, 10, 2 );

/** Archivos del catálogo: 24 por página y los más nuevos primero. */
add_action( 'pre_get_posts', function ( $consulta ) {
	if ( is_admin() || ! $consulta->is_main_query() ) {
		return;
	}
	if ( $consulta->is_post_type_archive( 'titulo' ) || $consulta->is_tax( array( 'formato', 'genero' ) ) ) {
		$consulta->set( 'posts_per_page', 24 );
	}
	// La búsqueda del sitio incluye el catálogo.
	if ( $consulta->is_search() && ! $consulta->get( 'post_type' ) ) {
		$consulta->set( 'post_type', array( 'titulo', 'post', 'page', 'product' ) );
	}
} );
