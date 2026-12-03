<?php
/**
 * Piezas reutilizables: tarjeta, fila deslizable, portada, Top 10, rejilla y ficha.
 * Todas devuelven HTML (no lo imprimen) para que sirvan en shortcodes y en la REST.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------ Datos */

/** Tono (0–359) estable por título para los pósteres sin imagen. */
function st_tono( $post_id ) {
	return ( (int) $post_id * 47 + 200 ) % 360;
}

/** [slug, singular] del formato del título. */
function st_formato( $post_id ) {
	$terminos = get_the_terms( $post_id, 'formato' );
	$formatos = st_formatos();
	if ( $terminos && ! is_wp_error( $terminos ) ) {
		$slug = $terminos[0]->slug;
		return array( $slug, isset( $formatos[ $slug ] ) ? $formatos[ $slug ][0] : $terminos[0]->name );
	}
	return array( '', '' );
}

/** Nombres de los géneros, hasta $max. */
function st_generos( $post_id, $max = 2 ) {
	$terminos = get_the_terms( $post_id, 'genero' );
	if ( ! $terminos || is_wp_error( $terminos ) ) {
		return array();
	}
	return array_slice( wp_list_pluck( $terminos, 'name' ), 0, $max );
}

/** 118 → «1 h 58 min». */
function st_duracion_texto( $minutos ) {
	$minutos = (int) $minutos;
	if ( $minutos <= 0 ) {
		return '';
	}
	$h = intdiv( $minutos, 60 );
	$m = $minutos % 60;
	if ( ! $h ) {
		return sprintf( __( '%d min', 'streaming' ), $m );
	}
	return $m ? sprintf( __( '%1$d h %2$d min', 'streaming' ), $h, $m ) : sprintf( __( '%d h', 'streaming' ), $h );
}

/** ¿Se publicó hace menos de 30 días? Muestra la etiqueta «Nuevo». */
function st_es_nuevo( $post_id ) {
	return ( time() - get_post_time( 'U', true, $post_id ) ) < 30 * DAY_IN_SECONDS;
}

/** Etiqueta de clasificación con su explicación. [H2][H10] */
function st_clasif_html( $post_id ) {
	$clasif = st_dato( 'clasificacion', $post_id );
	if ( ! $clasif ) {
		return '';
	}
	$todas = st_clasificaciones();
	return sprintf(
		'<span class="st-clasif" title="%1$s"><span class="screen-reader-text">%2$s </span>%3$s</span>',
		esc_attr( isset( $todas[ $clasif ] ) ? $todas[ $clasif ] : '' ),
		esc_html__( 'Clasificación:', 'streaming' ),
		esc_html( $clasif )
	);
}

/** Línea de datos: «+16 · 2026 · 1 h 58 min · 4K». */
function st_meta_html( $post_id, $con_generos = false ) {
	list( $formato ) = st_formato( $post_id );
	$partes = array();
	$anio   = st_dato( 'anio', $post_id );
	if ( $anio ) {
		$partes[] = esc_html( $anio );
	}
	if ( 'serie' === $formato && st_dato( 'temporadas', $post_id ) ) {
		$t        = (int) st_dato( 'temporadas', $post_id );
		$partes[] = esc_html( sprintf( _n( '%d temporada', '%d temporadas', $t, 'streaming' ), $t ) );
	} elseif ( st_dato( 'duracion', $post_id ) ) {
		$partes[] = esc_html( st_duracion_texto( st_dato( 'duracion', $post_id ) ) );
	}
	if ( $con_generos ) {
		$generos = st_generos( $post_id );
		if ( $generos ) {
			$partes[] = esc_html( implode( ', ', $generos ) );
		}
	}
	$calidad = st_dato( 'calidad', $post_id );
	$html    = '<p class="st-meta">' . st_clasif_html( $post_id );
	foreach ( $partes as $parte ) {
		$html .= '<span class="st-meta__dato">' . $parte . '</span>';
	}
	if ( $calidad ) {
		$html .= '<span class="st-calidad">' . esc_html( $calidad ) . '</span>';
	}
	return $html . '</p>';
}

/* ------------------------------------------------------------------ Imágenes */

/**
 * Póster 2:3 (imagen destacada) o, si no hay, un póster tipográfico con el título.
 */
function st_poster_html( $post_id, $carga = 'lazy' ) {
	list( , $formato ) = st_formato( $post_id );
	if ( has_post_thumbnail( $post_id ) ) {
		return '<div class="st-poster">' . get_the_post_thumbnail( $post_id, 'st-poster', array(
			'alt'      => '',
			'loading'  => $carga,
			'decoding' => 'async',
			'sizes'    => '(max-width: 760px) 34vw, 220px',
		) ) . '</div>';
	}
	return sprintf(
		'<div class="st-poster st-poster--vacio" style="--st-h:%1$d" aria-hidden="true"><span class="st-poster__formato">%2$s</span><span class="st-poster__titulo">%3$s</span></div>',
		st_tono( $post_id ),
		esc_html( $formato ),
		esc_html( get_the_title( $post_id ) )
	);
}

/** Imagen 16:9 (fondo, o póster si no hay fondo) para tarjetas anchas, portada y ficha. */
function st_fondo_html( $post_id, $tamano = 'st-fondo', $carga = 'lazy' ) {
	$fondo = (int) st_dato( 'fondo', $post_id );
	if ( ! $fondo && has_post_thumbnail( $post_id ) ) {
		$fondo = (int) get_post_thumbnail_id( $post_id );
	}
	if ( $fondo ) {
		return wp_get_attachment_image( $fondo, $tamano, false, array(
			'alt'           => '',
			'loading'       => $carga,
			'decoding'      => 'async',
			'fetchpriority' => 'eager' === $carga ? 'high' : 'auto',
		) );
	}
	return '';
}

/* ------------------------------------------------------------------ Botones */

/** Botón Mi lista (+ / ✓). El estado real lo pone streaming.js leyendo localStorage. */
function st_boton_lista( $post_id, $con_texto = false ) {
	$titulo = get_the_title( $post_id );
	return sprintf(
		'<button type="button" class="st-btn-lista%1$s" data-st-lista="%2$d" aria-pressed="false" aria-label="%3$s"><svg class="st-i st-i--mas" aria-hidden="true"><use href="#st-i-mas"/></svg><svg class="st-i st-i--ok" aria-hidden="true"><use href="#st-i-ok"/></svg>%4$s</button>',
		$con_texto ? ' st-btn st-btn--sec' : ' st-ico',
		(int) $post_id,
		/* translators: %s: título */
		esc_attr( sprintf( __( 'Mi lista: %s', 'streaming' ), $titulo ) ),
		$con_texto ? '<span>' . esc_html__( 'Mi lista', 'streaming' ) . '</span>' : ''
	);
}

/** Botón de tráiler (abre la ventana del reproductor). Vacío si no hay tráiler. */
function st_boton_trailer( $post_id, $con_texto = false, $principal = false ) {
	$trailer = st_dato( 'trailer', $post_id );
	if ( ! $trailer ) {
		return '';
	}
	$titulo = get_the_title( $post_id );
	if ( $con_texto ) {
		return sprintf(
			'<button type="button" class="st-btn %1$s" data-st-trailer="%2$s" data-st-titulo="%3$s"><svg class="st-i" aria-hidden="true"><use href="#st-i-play"/></svg><span>%4$s</span></button>',
			$principal ? 'st-btn--pri' : 'st-btn--sec',
			esc_url( $trailer ),
			esc_attr( $titulo ),
			esc_html__( 'Ver tráiler', 'streaming' )
		);
	}
	return sprintf(
		'<button type="button" class="st-ico st-ico--play" data-st-trailer="%1$s" data-st-titulo="%2$s" aria-label="%3$s"><svg class="st-i" aria-hidden="true"><use href="#st-i-play"/></svg></button>',
		esc_url( $trailer ),
		esc_attr( $titulo ),
		/* translators: %s: título */
		esc_attr( sprintf( __( 'Ver tráiler de %s', 'streaming' ), $titulo ) )
	);
}

/**
 * Botón principal de la portada y la ficha: «Ver ahora» si hay enlace, si no «Ver tráiler».
 * [H7] la acción principal siempre en el mismo sitio y con el mismo color.
 */
function st_boton_principal( $post_id ) {
	$video = st_dato( 'video', $post_id );
	if ( $video ) {
		return sprintf(
			'<a class="st-btn st-btn--pri" href="%1$s"><svg class="st-i" aria-hidden="true"><use href="#st-i-play"/></svg><span>%2$s</span></a>',
			esc_url( $video ),
			esc_html__( 'Ver ahora', 'streaming' )
		);
	}
	return st_boton_trailer( $post_id, true, true );
}

/* ------------------------------------------------------------------ Tarjeta */

/**
 * Tarjeta de un título.
 *
 * @param int   $post_id ID del título.
 * @param array $args    estilo: poster|ancho. carga: lazy|eager.
 */
function st_tarjeta( $post_id, $args = array() ) {
	$args   = wp_parse_args( $args, array( 'estilo' => 'poster', 'carga' => 'lazy' ) );
	$titulo = get_the_title( $post_id );
	$enlace = get_permalink( $post_id );
	$imagen = 'ancho' === $args['estilo'] ? st_fondo_html( $post_id, 'st-ancho', $args['carga'] ) : st_poster_html( $post_id, $args['carga'] );

	if ( 'ancho' === $args['estilo'] && ! $imagen ) {
		list( , $formato ) = st_formato( $post_id );
		$imagen = sprintf(
			'<div class="st-poster st-poster--vacio st-poster--ancho" style="--st-h:%1$d" aria-hidden="true"><span class="st-poster__formato">%2$s</span><span class="st-poster__titulo">%3$s</span></div>',
			st_tono( $post_id ),
			esc_html( $formato ),
			esc_html( $titulo )
		);
	} elseif ( 'ancho' === $args['estilo'] ) {
		$imagen = '<div class="st-poster st-poster--ancho">' . $imagen . '</div>';
	}

	$etiqueta = st_es_nuevo( $post_id ) ? '<span class="st-etiqueta">' . esc_html__( 'Nuevo', 'streaming' ) . '</span>' : '';

	return sprintf(
		'<article class="st-card st-card--%1$s" data-st-id="%2$d">
			<a class="st-card__enlace" href="%3$s">%4$s%5$s<span class="screen-reader-text">%6$s</span></a>
			<div class="st-card__info">
				<div class="st-card__acciones">%7$s%8$s<a class="st-ico st-ico--mas-info" href="%3$s" tabindex="-1" aria-hidden="true"><svg class="st-i"><use href="#st-i-abajo"/></svg></a></div>
				<h3 class="st-card__titulo">%9$s</h3>
				%10$s
			</div>
		</article>',
		esc_attr( $args['estilo'] ),
		(int) $post_id,
		esc_url( $enlace ),
		$imagen,
		$etiqueta,
		esc_html( $titulo ),
		st_boton_trailer( $post_id ),
		st_boton_lista( $post_id ),
		esc_html( $titulo ),
		st_meta_html( $post_id, true )
	);
}

/* ------------------------------------------------------------------ Consultas */

/**
 * Argumentos de WP_Query a partir de los atributos de un shortcode.
 * formato, genero (slugs separados por comas), orden, cantidad, ids, excluir, destacados, top.
 */
function st_args_consulta( $atts ) {
	$args = array(
		'post_type'           => 'titulo',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, min( 40, (int) $atts['cantidad'] ) ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$tax = array();
	if ( ! empty( $atts['formato'] ) ) {
		$tax[] = array( 'taxonomy' => 'formato', 'field' => 'slug', 'terms' => array_map( 'trim', explode( ',', $atts['formato'] ) ) );
	}
	if ( ! empty( $atts['genero'] ) ) {
		$tax[] = array( 'taxonomy' => 'genero', 'field' => 'slug', 'terms' => array_map( 'trim', explode( ',', $atts['genero'] ) ) );
	}
	if ( $tax ) {
		$args['tax_query'] = $tax; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( ! empty( $atts['ids'] ) ) {
		$args['post__in'] = wp_parse_id_list( $atts['ids'] );
		$args['orderby']  = 'post__in';
	}
	if ( ! empty( $atts['excluir'] ) ) {
		$args['post__not_in'] = wp_parse_id_list( $atts['excluir'] );
	}
	switch ( isset( $atts['orden'] ) ? $atts['orden'] : 'recientes' ) {
		case 'azar':
			$args['orderby'] = 'rand';
			break;
		case 'titulo':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'anio':
			$args['meta_key'] = '_st_anio'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;
		default:
			if ( empty( $args['orderby'] ) ) {
				$args['orderby'] = 'date';
				$args['order']   = 'DESC';
			}
	}
	return $args;
}

/** Enlace «Ver todo» de una fila: archivo del formato o del género, si hay uno solo. */
function st_enlace_ver_todo( $atts ) {
	foreach ( array( 'genero', 'formato' ) as $tax ) {
		if ( ! empty( $atts[ $tax ] ) && false === strpos( $atts[ $tax ], ',' ) ) {
			$enlace = get_term_link( trim( $atts[ $tax ] ), $tax );
			if ( ! is_wp_error( $enlace ) ) {
				return $enlace;
			}
		}
	}
	return '';
}

/* ------------------------------------------------------------------ Fila */

/**
 * Fila deslizable con flechas. [H3] se puede mover con flechas, rueda, arrastre o teclado.
 */
function st_fila( $atts ) {
	static $n = 0;
	$n++;
	$consulta = new WP_Query( st_args_consulta( $atts ) );
	if ( ! $consulta->have_posts() ) {
		return '';
	}
	$id      = 'st-fila-' . $n;
	$ver     = st_enlace_ver_todo( $atts );
	$tarjetas = '';
	foreach ( $consulta->posts as $post ) {
		$tarjetas .= '<li class="st-fila__item">' . st_tarjeta( $post->ID, array( 'estilo' => $atts['estilo'] ) ) . '</li>';
	}
	wp_reset_postdata();
	return st_fila_envoltura( $id, $atts['titulo'], $ver, $tarjetas, $atts['estilo'] );
}

/** Marco común de las filas (también lo usa «Mi lista», que se llena desde JavaScript). */
function st_fila_envoltura( $id, $titulo, $ver, $items, $estilo = 'poster', $extra = '' ) {
	return sprintf(
		'<section class="st-fila st-fila--%1$s" aria-labelledby="%2$s"%8$s>
			<div class="st-fila__cab">
				<h2 class="st-fila__titulo" id="%2$s">%3$s</h2>
				%4$s
			</div>
			<div class="st-fila__marco">
				<button type="button" class="st-fila__flecha st-fila__flecha--ant" aria-label="%5$s" hidden><svg class="st-i" aria-hidden="true"><use href="#st-i-izq"/></svg></button>
				<ul class="st-fila__pista" role="list">%6$s</ul>
				<button type="button" class="st-fila__flecha st-fila__flecha--sig" aria-label="%7$s" hidden><svg class="st-i" aria-hidden="true"><use href="#st-i-der"/></svg></button>
			</div>
		</section>',
		esc_attr( $estilo ),
		esc_attr( $id ),
		esc_html( $titulo ),
		$ver ? '<a class="st-fila__todo" href="' . esc_url( $ver ) . '">' . esc_html__( 'Ver todo', 'streaming' ) . '<svg class="st-i" aria-hidden="true"><use href="#st-i-der"/></svg></a>' : '',
		esc_attr__( 'Títulos anteriores', 'streaming' ),
		$items,
		esc_attr__( 'Más títulos', 'streaming' ),
		$extra
	);
}

/* ------------------------------------------------------------------ Top 10 */

function st_top10( $atts ) {
	$args = st_args_consulta( array_merge( $atts, array( 'cantidad' => 10, 'orden' => 'top' ) ) );
	// Solo los que tienen puesto, ordenados por él.
	$args['meta_key'] = '_st_top'; // phpcs:ignore WordPress.DB.SlowDBQuery
	$args['orderby']  = 'meta_value_num';
	$args['order']    = 'ASC';
	$consulta         = new WP_Query( $args );
	if ( ! $consulta->have_posts() ) {
		return '';
	}
	$items = '';
	foreach ( $consulta->posts as $i => $post ) {
		$items .= sprintf(
			'<li class="st-fila__item st-top__item"><span class="st-top__num" aria-hidden="true">%1$d</span><span class="screen-reader-text">%2$s</span>%3$s</li>',
			$i + 1,
			/* translators: %d: puesto */
			esc_html( sprintf( __( 'Puesto %d.', 'streaming' ), $i + 1 ) ),
			st_tarjeta( $post->ID )
		);
	}
	wp_reset_postdata();
	static $n = 0;
	$n++;
	return st_fila_envoltura( 'st-top-' . $n, $atts['titulo'], '', $items, 'top' );
}

/* ------------------------------------------------------------------ Portada */

/**
 * Portada con los títulos marcados «Mostrar en la portada».
 * [H3] se puede pausar; [H1] puntos que dicen cuál se ve. Respeta «reducir movimiento».
 */
function st_portada( $atts ) {
	$args = st_args_consulta( array_merge( $atts, array( 'orden' => 'recientes' ) ) );
	if ( empty( $args['post__in'] ) ) {
		$args['meta_key']   = '_st_destacado'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$consulta = new WP_Query( $args );
	if ( ! $consulta->have_posts() ) {
		return current_user_can( 'edit_posts' )
			? '<p class="st-aviso-admin">' . esc_html__( 'La portada está vacía: marque «Mostrar en la portada» en algún título del catálogo.', 'streaming' ) . '</p>'
			: '';
	}
	$total   = count( $consulta->posts );
	$diapos  = '';
	$puntos  = '';
	foreach ( $consulta->posts as $i => $post ) {
		$diapos .= st_portada_diapo( $post->ID, $i, $total, 'si' === $atts['h1'] && 0 === $i );
		$puntos .= sprintf(
			'<button type="button" class="st-portada__punto" data-st-ir="%1$d" aria-label="%2$s"%3$s></button>',
			$i,
			/* translators: %s: título */
			esc_attr( sprintf( __( 'Ver «%s»', 'streaming' ), get_the_title( $post->ID ) ) ),
			0 === $i ? ' aria-current="true"' : ''
		);
	}
	wp_reset_postdata();

	$controles = $total > 1 ? sprintf(
		'<div class="st-portada__controles"><div class="st-portada__puntos">%1$s</div><button type="button" class="st-portada__pausa" aria-label="%2$s" data-st-pausar="%2$s" data-st-seguir="%3$s"><svg class="st-i st-i--pausa" aria-hidden="true"><use href="#st-i-pausa"/></svg><svg class="st-i st-i--seguir" aria-hidden="true"><use href="#st-i-play"/></svg></button></div>',
		$puntos,
		esc_attr__( 'Pausar el pase automático', 'streaming' ),
		esc_attr__( 'Reanudar el pase automático', 'streaming' )
	) : '';

	return sprintf(
		'<section class="st-portada" aria-roledescription="%1$s" aria-label="%2$s" data-st-intervalo="%3$d">%4$s%5$s</section>',
		esc_attr__( 'carrusel', 'streaming' ),
		esc_attr__( 'Destacados', 'streaming' ),
		max( 4, (int) $atts['segundos'] ) * 1000,
		$diapos,
		$controles
	);
}

function st_portada_diapo( $post_id, $i, $total, $es_h1, $es_ficha = false ) {
	list( , $formato ) = st_formato( $post_id );
	$generos            = st_generos( $post_id, 2 );
	$etiqueta_h         = $es_h1 ? 'h1' : 'h2';
	$sinopsis           = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_trim_words( get_post_field( 'post_content', $post_id ), 30 );
	$top                = (int) st_dato( 'top', $post_id );
	$fondo              = st_fondo_html( $post_id, 'st-fondo', 0 === $i ? 'eager' : 'lazy' );

	return sprintf(
		'<div class="st-portada__diapo%1$s" role="group" aria-roledescription="%2$s" aria-label="%3$s"%4$s>
			<div class="st-portada__fondo%5$s" style="--st-h:%6$d">%7$s</div>
			<div class="st-portada__contenido">
				<p class="st-portada__formato">%8$s</p>
				<%9$s class="st-portada__titulo">%10$s</%9$s>
				%11$s
				%12$s
				<p class="st-portada__sinopsis">%13$s</p>
				<div class="st-portada__botones">%14$s%15$s%16$s%17$s</div>
			</div>
		</div>',
		0 === $i ? ' is-activa' : '',
		esc_attr__( 'diapositiva', 'streaming' ),
		/* translators: 1: número, 2: total */
		esc_attr( sprintf( __( '%1$d de %2$d', 'streaming' ), $i + 1, $total ) ),
		0 === $i ? '' : ' aria-hidden="true" inert',
		$fondo ? '' : ' st-portada__fondo--vacio',
		st_tono( $post_id ),
		$fondo,
		esc_html( implode( ' · ', array_filter( array_merge( array( $formato ), $generos ) ) ) ),
		$etiqueta_h,
		esc_html( get_the_title( $post_id ) ),
		$top ? '<p class="st-portada__top"><span class="st-top-sello" aria-hidden="true">TOP<br>10</span>' . esc_html( sprintf( __( 'N.º %d en el Top 10 de hoy', 'streaming' ), $top ) ) . '</p>' : '',
		st_meta_html( $post_id ),
		esc_html( $sinopsis ),
		st_boton_principal( $post_id ),
		// En la ficha no hace falta «Más información»: ya se está en ella.
		$es_ficha ? '' : '<a class="st-btn st-btn--sec" href="' . esc_url( get_permalink( $post_id ) ) . '"><svg class="st-i" aria-hidden="true"><use href="#st-i-info"/></svg><span>' . esc_html__( 'Más información', 'streaming' ) . '</span></a>',
		function_exists( 'st_boton_tienda' ) ? st_boton_tienda( $post_id ) : '',
		st_boton_lista( $post_id )
	);
}

/* ------------------------------------------------------------------ Rejilla */

/** Chips de géneros para filtrar los archivos. [H6] a la vista en lugar de un menú escondido. */
function st_chips_generos( $actual = '' ) {
	$generos = get_terms( array( 'taxonomy' => 'genero', 'hide_empty' => true, 'parent' => 0 ) );
	if ( ! $generos || is_wp_error( $generos ) ) {
		return '';
	}
	$base = is_tax( 'formato' ) ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 'titulo' );
	$html = '<nav class="st-chips" aria-label="' . esc_attr__( 'Filtrar por género', 'streaming' ) . '"><ul role="list">';
	$html .= sprintf( '<li><a class="st-chip" href="%1$s"%2$s>%3$s</a></li>', esc_url( $base ), $actual ? '' : ' aria-current="page"', esc_html__( 'Todos', 'streaming' ) );
	foreach ( $generos as $genero ) {
		$html .= sprintf(
			'<li><a class="st-chip" href="%1$s"%2$s>%3$s</a></li>',
			esc_url( is_tax( 'formato' ) ? add_query_arg( 'genero', $genero->slug, $base ) : get_term_link( $genero ) ),
			$actual === $genero->slug ? ' aria-current="page"' : '',
			esc_html( $genero->name )
		);
	}
	return $html . '</ul></nav>';
}

/** Rejilla a partir de una lista de posts. */
function st_rejilla_posts( $posts ) {
	if ( ! $posts ) {
		return '<div class="st-vacio"><p>' . esc_html__( 'No hay títulos que coincidan.', 'streaming' ) . '</p><a class="st-btn st-btn--sec" href="' . esc_url( get_post_type_archive_link( 'titulo' ) ) . '">' . esc_html__( 'Ver todo el catálogo', 'streaming' ) . '</a></div>';
	}
	$html = '<ul class="st-rejilla" role="list">';
	foreach ( $posts as $post ) {
		$html .= '<li>' . st_tarjeta( $post->ID ) . '</li>';
	}
	return $html . '</ul>';
}

/* ------------------------------------------------------------------ Ficha */

/** Cabecera de la ficha de un título (usa la misma estructura que la portada). */
function st_ficha_cabecera( $post_id ) {
	return '<section class="st-portada st-portada--ficha" aria-label="' . esc_attr( get_the_title( $post_id ) ) . '">' . st_portada_diapo( $post_id, 0, 1, true, true ) . '</section>';
}

/* ------------------------------------------------------------------ Navegación */

/** Dirección de la página «Mi lista» (slug mi-lista), si existe. */
function st_url_mi_lista() {
	static $url = null;
	if ( null === $url ) {
		$pagina = get_page_by_path( 'mi-lista' );
		$url    = ( $pagina && 'publish' === $pagina->post_status ) ? get_permalink( $pagina ) : '';
	}
	return $url;
}

/**
 * Menú de respaldo mientras no se cree uno en Apariencia > Menús.
 * Inicio, Películas, Series, Documentales, Mi lista y Tienda.
 */
function st_menu_respaldo( $args = array() ) {
	$enlaces = array( home_url( '/' ) => __( 'Inicio', 'streaming' ) );
	foreach ( st_formatos() as $slug => $nombres ) {
		$enlace = get_term_link( $slug, 'formato' );
		if ( ! is_wp_error( $enlace ) ) {
			$enlaces[ $enlace ] = $nombres[1];
		}
	}
	if ( st_url_mi_lista() ) {
		$enlaces[ st_url_mi_lista() ] = __( 'Mi lista', 'streaming' );
	}
	if ( function_exists( 'st_hay_tienda' ) && st_hay_tienda() ) {
		$enlaces[ wc_get_page_permalink( 'shop' ) ] = __( 'Tienda', 'streaming' );
	}
	$actual = home_url( add_query_arg( array() ) );
	$clase  = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'st-menu';
	$html   = '<ul class="' . esc_attr( $clase ) . '">';
	foreach ( $enlaces as $url => $texto ) {
		$es = untrailingslashit( strtok( $actual, '?' ) ) === untrailingslashit( $url );
		$html .= sprintf( '<li><a href="%1$s"%2$s>%3$s</a></li>', esc_url( $url ), $es ? ' aria-current="page"' : '', esc_html( $texto ) );
	}
	$html .= '</ul>';
	if ( ! isset( $args['echo'] ) || $args['echo'] ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba.
	}
	return $html;
}

/* ------------------------------------------------------------------ Portada en la página */

/**
 * ¿La página actual tiene el shortcode de portada? Así la cabecera empieza transparente.
 */
function st_pagina_con_portada() {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_post();
	if ( ! $post ) {
		return false;
	}
	if ( has_shortcode( $post->post_content, 'st_portada' ) ) {
		return true;
	}
	$elementor = get_post_meta( $post->ID, '_elementor_data', true );
	return is_string( $elementor ) && false !== strpos( $elementor, '[st_portada' );
}
