<?php
/**
 * Catálogo completo, formatos (/formato/serie/) y géneros (/genero/drama/).
 * Un formato se puede filtrar por género: /formato/serie/?genero=drama
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

get_header();

$st_genero_actual = '';
if ( is_tax( 'genero' ) ) {
	$st_genero_actual = get_queried_object()->slug;
} elseif ( ! empty( $_GET['genero'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
	$st_genero_actual = sanitize_title( wp_unslash( $_GET['genero'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

if ( is_tax() ) {
	$st_titulo = single_term_title( '', false );
	if ( is_tax( 'formato' ) && $st_genero_actual ) {
		$st_g = get_term_by( 'slug', $st_genero_actual, 'genero' );
		if ( $st_g ) {
			/* translators: 1: formato, 2: género */
			$st_titulo = sprintf( __( '%1$s · %2$s', 'streaming' ), $st_titulo, $st_g->name );
		}
	}
} else {
	$st_titulo = __( 'Todo el catálogo', 'streaming' );
}
global $wp_query;
?>
<main id="content" class="site-main st-main st-archivo">
	<div class="st-contenedor">
		<header class="st-archivo__cab">
			<h1 class="st-archivo__titulo"><?php echo esc_html( $st_titulo ); ?></h1>
			<p class="st-archivo__cuenta">
				<?php
				/* translators: %d: número de títulos */
				echo esc_html( sprintf( _n( '%d título', '%d títulos', (int) $wp_query->found_posts, 'streaming' ), (int) $wp_query->found_posts ) );
				?>
			</p>
			<?php if ( is_tax() && term_description() ) : ?>
				<div class="st-archivo__desc"><?php echo wp_kses_post( term_description() ); ?></div>
			<?php endif; ?>
		</header>

		<?php echo st_chips_generos( $st_genero_actual ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<?php echo st_rejilla_posts( $wp_query->posts ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<?php
		the_posts_pagination( array(
			'mid_size'           => 1,
			'prev_text'          => __( 'Anterior', 'streaming' ),
			'next_text'          => __( 'Siguiente', 'streaming' ),
			'screen_reader_text' => __( 'Más páginas del catálogo', 'streaming' ),
		) );
		?>
	</div>
</main>
<?php
get_footer();
