/* ==========================================================================
   STREAMING · comportamiento común. Sin dependencias.
   Cabecera, búsqueda, filas, portada, Mi lista, tráiler, avisos y carrito.
   ========================================================================== */
(function () {
	'use strict';

	var ST = window.ST || { texto: {} };
	var T = ST.texto || {};
	var reducir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (sel, raiz) { return (raiz || document).querySelector(sel); };
	var $$ = function (sel, raiz) { return Array.prototype.slice.call((raiz || document).querySelectorAll(sel)); };
	var t = function (clave, respaldo) { return T[clave] || respaldo; };

	/* ---------- Avisos [H1] con «Deshacer» [H3] ---------------------------- */

	function avisar(texto, accion) {
		var zona = $('.st-avisos');
		if (!zona) { return; }
		var aviso = document.createElement('div');
		aviso.className = 'st-aviso';
		var p = document.createElement('span');
		p.textContent = texto;
		aviso.appendChild(p);
		if (accion) {
			var b = document.createElement(accion.href ? 'a' : 'button');
			if (accion.href) { b.href = accion.href; b.className = 'st-aviso__enlace'; } else { b.type = 'button'; }
			b.textContent = accion.texto;
			b.addEventListener('click', function () { if (accion.fn) { accion.fn(); } quitar(); });
			aviso.appendChild(b);
		}
		zona.appendChild(aviso);
		var temporizador = setTimeout(quitar, 5000);
		function quitar() {
			clearTimeout(temporizador);
			if (aviso.parentNode) { aviso.parentNode.removeChild(aviso); }
		}
		// Solo un aviso a la vez.
		while (zona.children.length > 1) { zona.removeChild(zona.firstChild); }
	}

	/* ---------- Cabecera ---------------------------------------------------- */

	var cab = $('[data-st-cab]');
	if (cab) {
		var sinPortada = !document.body.classList.contains('st-con-portada');
		var alBajar = function () { cab.classList.toggle('is-solida', sinPortada || window.scrollY > 40); };
		alBajar();
		window.addEventListener('scroll', alBajar, { passive: true });
	}

	/* ---------- Búsqueda: botón, tecla «/» [H7] y Esc ---------------------- */

	var busqueda = $('#st-busqueda');
	var abridores = $$('[data-st-abrir-busqueda]');
	function busquedaAbierta(abrir) {
		if (!busqueda) { return; }
		busqueda.hidden = !abrir;
		abridores.forEach(function (b) { b.setAttribute('aria-expanded', abrir ? 'true' : 'false'); });
		if (abrir) {
			if (cab) { cab.classList.add('is-solida'); }
			var campo = $('input[type="search"]', busqueda);
			if (campo) { campo.focus(); campo.select(); }
		} else if (cab && window.scrollY <= 40 && document.body.classList.contains('st-con-portada')) {
			cab.classList.remove('is-solida');
		}
	}
	abridores.forEach(function (b) {
		b.addEventListener('click', function () { busquedaAbierta(busqueda.hidden); });
	});
	$$('[data-st-cerrar-busqueda]').forEach(function (b) {
		b.addEventListener('click', function () { busquedaAbierta(false); abridores[0] && abridores[0].focus(); });
	});
	document.addEventListener('keydown', function (e) {
		var enCampo = /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName) || e.target.isContentEditable;
		if (e.key === '/' && !enCampo && busqueda) { e.preventDefault(); busquedaAbierta(true); }
		if (e.key === 'Escape' && busqueda && !busqueda.hidden) { busquedaAbierta(false); }
	});

	/* ---------- Filas deslizables [H3] -------------------------------------- */

	function prepararFila(fila) {
		var pista = $('.st-fila__pista', fila);
		var ant = $('.st-fila__flecha--ant', fila);
		var sig = $('.st-fila__flecha--sig', fila);
		if (!pista || !ant || !sig || fila.dataset.stLista) { return; }
		fila.dataset.stLista = '1';
		var actualizar = function () {
			var max = pista.scrollWidth - pista.clientWidth;
			ant.hidden = pista.scrollLeft <= 4;
			sig.hidden = pista.scrollLeft >= max - 4;
		};
		var mover = function (dir) {
			var paso = pista.clientWidth * 0.85;
			pista.scrollBy({ left: dir * paso, behavior: reducir ? 'auto' : 'smooth' });
		};
		ant.addEventListener('click', function () { mover(-1); });
		sig.addEventListener('click', function () { mover(1); });
		pista.addEventListener('scroll', actualizar, { passive: true });
		window.addEventListener('resize', actualizar);
		actualizar();
	}
	$$('.st-fila').forEach(prepararFila);

	/* ---------- Portada: pase automático con pausa [H3] -------------------- */

	$$('.st-portada[data-st-intervalo]').forEach(function (portada) {
		var diapos = $$('.st-portada__diapo', portada);
		var puntos = $$('.st-portada__punto', portada);
		var pausa = $('.st-portada__pausa', portada);
		if (diapos.length < 2) { return; }
		var actual = 0;
		var reloj = null;
		var pausadaPorUsuario = reducir;
		var intervalo = parseInt(portada.dataset.stIntervalo, 10) || 8000;

		function ir(n) {
			actual = (n + diapos.length) % diapos.length;
			diapos.forEach(function (d, i) {
				var activa = i === actual;
				d.classList.toggle('is-activa', activa);
				if (activa) { d.removeAttribute('aria-hidden'); d.removeAttribute('inert'); }
				else { d.setAttribute('aria-hidden', 'true'); d.setAttribute('inert', ''); }
				// Cargar ya la imagen de la siguiente para que no aparezca en blanco.
				var img = $('img[loading="lazy"]', d);
				if (img && (i === actual || i === (actual + 1) % diapos.length)) { img.loading = 'eager'; }
			});
			puntos.forEach(function (p, i) {
				if (i === actual) { p.setAttribute('aria-current', 'true'); } else { p.removeAttribute('aria-current'); }
			});
		}
		function arrancar() {
			parar();
			if (!pausadaPorUsuario && !document.hidden) { reloj = setInterval(function () { ir(actual + 1); }, intervalo); }
		}
		function parar() { clearInterval(reloj); reloj = null; }
		function marcarPausa() {
			portada.classList.toggle('is-pausada', pausadaPorUsuario);
			if (pausa) { pausa.setAttribute('aria-label', pausadaPorUsuario ? pausa.dataset.stSeguir : pausa.dataset.stPausar); }
		}

		puntos.forEach(function (p) {
			p.addEventListener('click', function () { ir(parseInt(p.dataset.stIr, 10)); arrancar(); });
		});
		if (pausa) {
			pausa.addEventListener('click', function () { pausadaPorUsuario = !pausadaPorUsuario; marcarPausa(); arrancar(); });
		}
		// No cambiar mientras la persona está leyendo o usando los botones.
		portada.addEventListener('mouseenter', parar);
		portada.addEventListener('mouseleave', arrancar);
		portada.addEventListener('focusin', parar);
		portada.addEventListener('focusout', function (e) { if (!portada.contains(e.relatedTarget)) { arrancar(); } });
		document.addEventListener('visibilitychange', arrancar);
		// Deslizar con el dedo.
		var x0 = null;
		portada.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		portada.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 50) { ir(actual + (dx < 0 ? 1 : -1)); arrancar(); }
			x0 = null;
		});
		marcarPausa();
		arrancar();
	});

	/* ---------- Mi lista (en el navegador) [H1][H3] ------------------------ */

	var CLAVE = 'st-lista';
	function leerLista() {
		try { return (JSON.parse(localStorage.getItem(CLAVE)) || []).map(Number).filter(Boolean); } catch (e) { return []; }
	}
	function guardarLista(lista) {
		try { localStorage.setItem(CLAVE, JSON.stringify(lista)); } catch (e) { /* modo privado: se pierde al cerrar */ }
		pintarBotones();
		pintarMiLista();
	}
	function pintarBotones(raiz) {
		var lista = leerLista();
		$$('[data-st-lista]', raiz).forEach(function (b) {
			var esta = lista.indexOf(Number(b.dataset.stLista)) !== -1;
			b.setAttribute('aria-pressed', esta ? 'true' : 'false');
			b.title = esta ? t('quitar', 'Quitar de Mi lista') : t('anadir', 'Añadir a Mi lista');
		});
		$$('[data-st-lista-n]').forEach(function (n) { n.textContent = lista.length; n.hidden = !lista.length; });
	}
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-st-lista]');
		if (!b) { return; }
		e.preventDefault();
		var id = Number(b.dataset.stLista);
		var lista = leerLista();
		var antes = lista.slice();
		var i = lista.indexOf(id);
		if (i === -1) { lista.unshift(id); } else { lista.splice(i, 1); }
		guardarLista(lista);
		avisar(i === -1 ? t('anadido', 'Se añadió a Mi lista') : t('quitado', 'Se quitó de Mi lista'), {
			texto: t('deshacer', 'Deshacer'),
			fn: function () { guardarLista(antes); }
		});
	});

	var cacheTarjetas = {};
	function pintarMiLista() {
		var zonas = $$('[data-st-mi-lista]');
		if (!zonas.length) { return; }
		var lista = leerLista();
		var faltan = lista.filter(function (id) { return !cacheTarjetas[id]; });
		var pintar = function () {
			zonas.forEach(function (zona) {
				var esFila = zona.dataset.stMiLista === 'fila';
				var destino = $(esFila ? '.st-fila__pista' : '.st-rejilla', zona);
				var vacio = $('.st-lista-vacia', zona);
				var html = lista.filter(function (id) { return cacheTarjetas[id]; }).map(function (id) {
					return '<li' + (esFila ? ' class="st-fila__item"' : '') + '>' + cacheTarjetas[id] + '</li>';
				}).join('');
				destino.innerHTML = html;
				if (esFila) { zona.hidden = !html; } else if (vacio) { vacio.hidden = !!html; }
				pintarBotones(zona);
				if (esFila) { prepararFila(zona); zona.dispatchEvent(new Event('scroll')); }
			});
		};
		if (!faltan.length || !ST.rest) { pintar(); return; }
		fetch(ST.rest + (ST.rest.indexOf('?') === -1 ? '?' : '&') + 'ids=' + faltan.join(','), { credentials: 'same-origin' })
			.then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.json(); })
			.then(function (datos) {
				(datos.tarjetas || []).forEach(function (c) { cacheTarjetas[c.id] = c.html; });
				// Los que ya no existen salen de la lista. [H5]
				var validos = lista.filter(function (id) { return cacheTarjetas[id]; });
				if (validos.length !== lista.length) { try { localStorage.setItem(CLAVE, JSON.stringify(validos)); } catch (e) {} lista = validos; }
				pintar();
			})
			.catch(function () {
				zonas.forEach(function (zona) {
					var vacio = $('.st-lista-vacia', zona);
					if (vacio) { vacio.textContent = t('sinConexion', 'No se pudo cargar Mi lista.'); vacio.hidden = false; }
				});
			});
	}
	pintarBotones();
	pintarMiLista();
	// Si se cambia la lista en otra pestaña.
	window.addEventListener('storage', function (e) { if (e.key === CLAVE) { pintarBotones(); pintarMiLista(); } });

	/* ---------- Tráiler en ventana [H3] Esc o clic fuera para cerrar ------- */

	var modal = $('#st-modal');
	function urlIncrustada(url) {
		var m;
		if ((m = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/))) {
			return 'https://www.youtube-nocookie.com/embed/' + m[1] + '?autoplay=1&rel=0&modestbranding=1';
		}
		if ((m = url.match(/vimeo\.com\/(?:video\/)?(\d+)/))) {
			return 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1';
		}
		if (/\.(mp4|webm)(\?|$)/i.test(url)) { return { video: url }; }
		return null;
	}
	var quienAbrio = null;
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-st-trailer]');
		if (!b) { return; }
		var destino = urlIncrustada(b.dataset.stTrailer);
		if (!modal || !destino || typeof modal.showModal !== 'function') { window.open(b.dataset.stTrailer, '_blank', 'noopener'); return; }
		e.preventDefault();
		quienAbrio = b;
		$('.st-modal__titulo', modal).textContent = b.dataset.stTitulo || '';
		var caja = $('.st-modal__video', modal);
		if (typeof destino === 'string') {
			caja.innerHTML = '<iframe src="' + destino + '" title="' + (b.dataset.stTitulo || '').replace(/"/g, '&quot;') + '" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
		} else {
			caja.innerHTML = '<video src="' + destino.video + '" controls autoplay playsinline></video>';
		}
		modal.showModal();
	});
	if (modal) {
		var cerrar = function () { modal.close(); };
		$$('[data-st-cerrar-modal]', modal).forEach(function (b) { b.addEventListener('click', cerrar); });
		modal.addEventListener('click', function (e) { if (e.target === modal) { cerrar(); } });
		// Al cerrar (botón, Esc o clic fuera) se detiene el video y el foco vuelve al botón. [H3]
		modal.addEventListener('close', function () {
			$('.st-modal__video', modal).innerHTML = '';
			if (quienAbrio) { quienAbrio.focus(); }
		});
	}

	/* ---------- Carrito (WooCommerce) [H1] --------------------------------- */

	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function (e, fragmentos, hash, $boton) {
			var carrito = $('.st-carrito');
			var urlCarrito = (window.wc_add_to_cart_params && window.wc_add_to_cart_params.cart_url) || (carrito && carrito.href);
			if ($boton && $boton[0] && $boton[0].classList.contains('st-btn')) {
				var b = $boton[0];
				b.classList.remove('ajax_add_to_cart', 'add_to_cart_button', 'added', 'loading');
				b.classList.add('st-btn--en-carrito');
				b.href = urlCarrito;
				b.removeAttribute('aria-label');
				var texto = b.querySelector('span');
				if (texto) { texto.textContent = t('enCarrito', 'En su carrito'); }
				var uso = b.querySelector('use');
				if (uso) { uso.setAttribute('href', '#st-i-ok'); }
			}
			carrito = $('.st-carrito');
			if (carrito) {
				carrito.classList.remove('is-latido');
				void carrito.offsetWidth;
				carrito.classList.add('is-latido');
			}
			avisar(t('carritoAnadido', 'Se añadió a su carrito'), urlCarrito ? { texto: t('verCarrito', 'Ver carrito'), href: urlCarrito } : null);
		});
	}
})();
