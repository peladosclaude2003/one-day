<?php
/**
 * Template Name: Streaming · Ancho completo
 * Template Post Type: page
 *
 * Página sin título ni márgenes, para la portada y páginas armadas con shortcodes o Elementor.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="site-main st-main st-ancho">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( ! st_pagina_con_portada() ) {
			echo '<h1 class="screen-reader-text">' . esc_html( get_the_title() ) . '</h1>';
		}
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
