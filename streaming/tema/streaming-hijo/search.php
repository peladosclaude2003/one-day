<?php
/**
 * Resultados de búsqueda: primero los títulos del catálogo (en pósteres), después lo demás.
 * [H9] si no hay resultados, se proponen caminos.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;
$st_titulos = array();
$st_otros   = array();
foreach ( $wp_query->posts as $st_post ) {
	if ( 'titulo' === $st_post->post_type ) {
		$st_titulos[] = $st_post;
	} else {
		$st_otros[] = $st_post;
	}
}
?>
<main id="content" class="site-main st-main st-archivo">
	<div class="st-contenedor">
		<header class="st-archivo__cab">
			<h1 class="st-archivo__titulo">
				<?php
				/* translators: %s: búsqueda */
				echo esc_html( sprintf( __( 'Resultados para «%s»', 'streaming' ), get_search_query() ) );
				?>
			</h1>
			<p class="st-archivo__cuenta">
				<?php
				/* translators: %d: número de resultados */
				echo esc_html( sprintf( _n( '%d resultado', '%d resultados', (int) $wp_query->found_posts, 'streaming' ), (int) $wp_query->found_posts ) );
				?>
			</p>
		</header>

		<?php if ( ! have_posts() ) : ?>
			<div class="st-vacio">
				<p><?php esc_html_e( 'No encontramos nada con esas palabras. Pruebe con menos palabras, revise la ortografía o explore por género:', 'streaming' ); ?></p>
				<?php echo st_chips_generos(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php else : ?>
			<?php if ( $st_titulos ) : ?>
				<h2 class="st-seccion-titulo"><?php esc_html_e( 'En el catálogo', 'streaming' ); ?></h2>
				<?php echo st_rejilla_posts( $st_titulos ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
			<?php if ( $st_otros ) : ?>
				<h2 class="st-seccion-titulo"><?php esc_html_e( 'En la tienda y el sitio', 'streaming' ); ?></h2>
				<ul class="st-resultados" role="list">
					<?php foreach ( $st_otros as $st_post ) : ?>
						<li>
							<a href="<?php echo esc_url( get_permalink( $st_post ) ); ?>">
								<?php echo get_the_post_thumbnail( $st_post, 'thumbnail', array( 'alt' => '' ) ); ?>
								<span>
									<strong><?php echo esc_html( get_the_title( $st_post ) ); ?></strong>
									<small><?php echo esc_html( 'product' === $st_post->post_type ? __( 'Producto', 'streaming' ) : get_post_type_object( $st_post->post_type )->labels->singular_name ); ?></small>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Anterior', 'streaming' ), 'next_text' => __( 'Siguiente', 'streaming' ) ) ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
