<?php
/**
 * Ficha de un título: portada con botones, sinopsis, datos y «Más como esto».
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$st_id      = get_the_ID();
	$st_generos = get_the_terms( $st_id, 'genero' );
	list( , $st_formato ) = st_formato( $st_id );
	$st_clasifs = st_clasificaciones();
	$st_clasif  = st_dato( 'clasificacion' );
	?>
<main id="content" class="site-main st-main st-ficha">
	<?php echo st_ficha_cabecera( $st_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado dentro. ?>

	<div class="st-contenedor st-ficha__cuerpo">
		<div class="st-ficha__texto">
			<?php echo st_nota_alquiler( $st_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<h2 class="st-seccion-titulo"><?php esc_html_e( 'Sinopsis', 'streaming' ); ?></h2>
			<div class="st-prosa">
				<?php
				if ( get_the_content() ) {
					the_content();
				} else {
					the_excerpt();
				}
				?>
			</div>
		</div>

		<aside class="st-ficha__datos" aria-label="<?php esc_attr_e( 'Datos del título', 'streaming' ); ?>">
			<dl>
				<?php if ( $st_formato ) : ?>
					<div><dt><?php esc_html_e( 'Formato', 'streaming' ); ?></dt><dd><?php echo esc_html( $st_formato ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $st_generos && ! is_wp_error( $st_generos ) ) : ?>
					<div><dt><?php esc_html_e( 'Géneros', 'streaming' ); ?></dt><dd>
						<?php
						echo implode( ', ', array_map( function ( $g ) { // phpcs:ignore WordPress.Security.EscapeOutput
							return '<a href="' . esc_url( get_term_link( $g ) ) . '">' . esc_html( $g->name ) . '</a>';
						}, $st_generos ) );
						?>
					</dd></div>
				<?php endif; ?>
				<?php if ( st_dato( 'direccion' ) ) : ?>
					<div><dt><?php esc_html_e( 'Dirección', 'streaming' ); ?></dt><dd><?php echo esc_html( st_dato( 'direccion' ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( st_dato( 'reparto' ) ) : ?>
					<div><dt><?php esc_html_e( 'Reparto', 'streaming' ); ?></dt><dd><?php echo esc_html( st_dato( 'reparto' ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $st_clasif ) : ?>
					<div><dt><?php esc_html_e( 'Clasificación', 'streaming' ); ?></dt><dd><?php echo esc_html( $st_clasif . ( isset( $st_clasifs[ $st_clasif ] ) ? ' · ' . $st_clasifs[ $st_clasif ] : '' ) ); ?></dd></div>
				<?php endif; ?>
			</dl>
		</aside>
	</div>

	<?php
	echo st_fila( array( // phpcs:ignore WordPress.Security.EscapeOutput
		'titulo'   => __( 'Más como esto', 'streaming' ),
		'formato'  => '',
		'genero'   => ( $st_generos && ! is_wp_error( $st_generos ) ) ? $st_generos[0]->slug : '',
		'cantidad' => 12,
		'orden'    => 'azar',
		'ids'      => '',
		'excluir'  => (string) $st_id,
		'estilo'   => 'poster',
	) );
	?>
</main>
	<?php
endwhile;

get_footer();
