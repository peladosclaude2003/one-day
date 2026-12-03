<?php
/**
 * Íconos propios en un único SVG al principio de <body>. Se usan con <use href="#st-i-…"/>.
 * Trazo de 2 px, esquinas redondeadas, 24 × 24.
 *
 * @package streaming
 */

defined( 'ABSPATH' ) || exit;

function st_iconos_svg() {
	$t = 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
	$i = array(
		'play'     => '<path d="M7 4.8v14.4a1 1 0 0 0 1.5.86l11.6-7.2a1 1 0 0 0 0-1.72L8.5 3.94A1 1 0 0 0 7 4.8Z" fill="currentColor"/>',
		'pausa'    => '<rect x="6" y="4.5" width="4" height="15" rx="1" fill="currentColor"/><rect x="14" y="4.5" width="4" height="15" rx="1" fill="currentColor"/>',
		'mas'      => '<path ' . $t . ' d="M12 5v14M5 12h14"/>',
		'ok'       => '<path ' . $t . ' d="m5 12.5 4.5 4.5L19 7.5"/>',
		'info'     => '<circle ' . $t . ' cx="12" cy="12" r="9"/><path ' . $t . ' d="M12 11v5.5M12 7.6v.1"/>',
		'abajo'    => '<path ' . $t . ' d="m6 9.5 6 6 6-6"/>',
		'izq'      => '<path ' . $t . ' d="m14.5 5.5-6.5 6.5 6.5 6.5"/>',
		'der'      => '<path ' . $t . ' d="m9.5 5.5 6.5 6.5-6.5 6.5"/>',
		'buscar'   => '<circle ' . $t . ' cx="11" cy="11" r="6.5"/><path ' . $t . ' d="m20 20-4.2-4.2"/>',
		'carrito'  => '<path ' . $t . ' d="M3.5 4.5h2.2l2.1 10.2a1.6 1.6 0 0 0 1.6 1.3h7.9a1.6 1.6 0 0 0 1.6-1.2l1.6-6.3H6.6"/><circle cx="10" cy="19.6" r="1.4" fill="currentColor"/><circle cx="17" cy="19.6" r="1.4" fill="currentColor"/>',
		'usuario'  => '<circle ' . $t . ' cx="12" cy="8.5" r="3.8"/><path ' . $t . ' d="M4.8 20a7.2 7.2 0 0 1 14.4 0"/>',
		'inicio'   => '<path ' . $t . ' d="M4 10.5 12 4l8 6.5V19a1 1 0 0 1-1 1h-4.5v-5.5h-5V20H5a1 1 0 0 1-1-1Z"/>',
		'lista'    => '<path ' . $t . ' d="M6 4.5h12a1 1 0 0 1 1 1v14.2l-7-4.2-7 4.2V5.5a1 1 0 0 1 1-1Z"/>',
		'tienda'   => '<path ' . $t . ' d="M4.5 9h15l-1.2 10.2a1 1 0 0 1-1 .8H6.7a1 1 0 0 1-1-.8Z"/><path ' . $t . ' d="M8.5 9V7.5a3.5 3.5 0 0 1 7 0V9"/>',
		'menu'     => '<path ' . $t . ' d="M4 7h16M4 12h16M4 17h16"/>',
		'cerrar'   => '<path ' . $t . ' d="m6 6 12 12M18 6 6 18"/>',
	);
	$html = '<svg xmlns="http://www.w3.org/2000/svg" class="st-sprite" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">';
	foreach ( $i as $id => $trazo ) {
		$html .= '<symbol id="st-i-' . $id . '" viewBox="0 0 24 24">' . $trazo . '</symbol>';
	}
	return $html . '</svg>';
}

add_action( 'wp_body_open', function () {
	echo st_iconos_svg(); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fijo, sin datos del usuario.
}, 1 );
