/* Selector de «Imagen de fondo» en la ficha del título. */
(function ($) {
	'use strict';
	$(document).on('click', '.st-admin-elegir', function (e) {
		e.preventDefault();
		var id = $(this).data('campo');
		var marco = wp.media({ title: 'Imagen de fondo 16:9', library: { type: 'image' }, button: { text: 'Usar esta imagen' }, multiple: false });
		marco.on('select', function () {
			var img = marco.state().get('selection').first().toJSON();
			var url = (img.sizes && (img.sizes['st-ancho'] || img.sizes.medium_large || img.sizes.full) || img).url;
			var $campo = $('#' + id);
			$campo.val(img.id);
			$campo.siblings('.st-admin-vista').attr('src', url).prop('hidden', false);
			$campo.siblings('.st-admin-quitar').prop('hidden', false);
		});
		marco.open();
	});
	$(document).on('click', '.st-admin-quitar', function (e) {
		e.preventDefault();
		var $campo = $('#' + $(this).data('campo'));
		$campo.val('');
		$campo.siblings('.st-admin-vista').attr('src', '').prop('hidden', true);
		$(this).prop('hidden', true);
	});
})(jQuery);
