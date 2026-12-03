# STREAMING · Resumen del proyecto para retomarlo

Para retomar el trabajo en otra conversación: suba este archivo y diga «sigamos con el proyecto STREAMING».

Última actualización: 3 de diciembre de 2026. **Versión del tema hijo: 0.1.0.**

## El encargo

Una plataforma tipo streaming (películas, series y documentales) con tienda y carrito, hecha en WordPress + Elementor (versión gratuita) sobre **Hello Elementor**, con un tema hijo propio: **STREAMING · Tema hijo** (`tema/streaming-hijo/`). Se sigue la forma de trabajo del proyecto PETCIMAGENES: tema hijo, shortcodes para Elementor, heurísticas de Nielsen marcadas como [H1]…[H10] y trato de usted.

- El nombre de la marca todavía no está decidido. «Estrena» aparece **solo en el prototipo**. En WordPress se muestra el *Título del sitio* o el logo de *Apariencia > Personalizar > Identidad del sitio*.
- Los 18 títulos de prueba son inventados. No se usan nombres, pósteres ni marcas de obras o plataformas reales.

## Decisiones de diseño

- **Modo oscuro, regla 60-30-10**:
  - 60 % fondo `#0B0E14`.
  - 30 % superficies `#141924` y `#1C2231`, y texto `#F2F4F8` y `#B0B8C9`.
  - 10 % ámbar `#FFB020`, solo para la acción principal, el Top 10, la pestaña activa y la etiqueta «Nuevo». El ámbar se cambia en *Personalizar > Streaming*.
- **Sobre el ámbar, el texto va siempre en oscuro.**
- **Tipografía**: Sora (títulos) e Inter (texto), de Google Fonts.
- **Pósteres tipográficos**: si un título no tiene imagen, se genera un póster con su nombre y un degradado propio. Así el catálogo nunca se ve roto.
- **Móvil**: el menú se convierte en pestañas deslizables y aparece una barra inferior con Inicio, Buscar, Mi lista, Tienda y Carrito.

## Qué hace el tema (versión 0.1.0)

| Pieza | Detalle |
|---|---|
| Catálogo | Tipo de contenido **Título** (`/ver/<título>/`) con **Formato** fijo (Película, Serie, Documental) y **Género** libre. Datos: año, duración o temporadas, clasificación (TP, +7, +12, +16, +18), calidad (HD o 4K), tráiler, enlace para ver, dirección, reparto, imagen de fondo 16:9, «Mostrar en la portada», puesto en el Top 10 y producto de la tienda. Imagen destacada = póster 2:3 |
| Portada | Carrusel de destacados con pase automático, pausa, puntos, deslizamiento con el dedo y respeto de «reducir movimiento» |
| Filas | Filas deslizables con flechas (solo con ratón), tarjetas que se amplían y muestran tráiler, Mi lista y datos |
| Top 10 | Fila con números grandes en contorno |
| Mi lista | Se guarda en el navegador del visitante, sin necesidad de cuenta. Tiene aviso con «Deshacer» y contador en la cabecera |
| Tráiler | Ventana con YouTube (sin cookies) o Vimeo, que se carga solo al pulsar. Se cierra con Esc y devuelve el foco |
| Ficha | Portada del título, sinopsis, datos y «Más como esto» |
| Archivos | Catálogo, formato y género en rejilla, con filtro por género en chips. Se puede filtrar `/formato/serie/?genero=drama` |
| Búsqueda | Botón y tecla «/». Resultados del catálogo en pósteres; productos y páginas en lista |
| Tienda | Carrito en la cabecera, que se actualiza sin recargar. Botón «Comprar · $9,99» o «Alquilar · $4,99» en la portada y en la ficha, que pasa a «En su carrito». Nota del alquiler editable. Enlace del producto a su ficha. Estilos oscuros para la tienda, el producto, el carrito, el pago (clásico y por bloques) y Mi cuenta |
| Datos de prueba | *Herramientas > Datos de prueba (streaming)*: crea géneros, 18 títulos, 6 productos virtuales y las páginas Inicio (como portada) y Mi lista. Se borran con un clic |

## Shortcodes (widget «Shortcode» de Elementor)

```
[st_portada]                                             portada con los títulos «Mostrar en la portada»
[st_mi_lista]                                            fila Mi lista (oculta si está vacía)
[st_mi_lista vista="rejilla"]                            página Mi lista
[st_top10 titulo="Top 10 de hoy"]
[st_fila titulo="Series que enganchan" formato="serie"]
[st_fila titulo="Para el fin de semana" formato="pelicula" estilo="ancho"]
[st_fila titulo="En familia" genero="familiar" orden="azar" cantidad="12"]
[st_rejilla formato="documental" cantidad="24"]
```

Atributos: `formato` (pelicula, serie, documental), `genero` (slug), `cantidad`, `orden` (recientes, azar, titulo, anio), `ids`, `excluir` y `estilo` (poster, ancho). Para indicar varios valores, sepárelos con comas.

## Cómo montarlo en el sitio de prueba

1. Instale **Hello Elementor**, **Elementor** y **WooCommerce**.
2. *Apariencia > Temas > Añadir > Subir tema*: `streaming-hijo.zip`. Actívelo.
3. *Ajustes > Enlaces permanentes > Guardar*, para registrar `/ver/`, `/formato/` y `/genero/`.
4. *Herramientas > Datos de prueba (streaming) > Crear datos de prueba*.
5. Si arma la portada con Elementor:
   - Use la plantilla de página **«Streaming · Ancho completo»** o «Elementor ancho completo».
   - Ponga un contenedor de ancho completo, sin relleno.
   - Añada un widget Shortcode por fila.
6. Opcional:
   - Menús en *Apariencia > Menús* (ubicaciones «Cabecera» y «Pie»). Mientras no los haya, se usa un menú automático.
   - Logo en *Personalizar > Identidad del sitio*.

**Vender o alquilar un título**:
1. Cree un producto simple **Virtual** (con precio).
2. En el título, elija el producto en «Producto de la tienda» y marque «Comprar» o «Alquilar».

## Archivos

| Ruta | Contenido |
|---|---|
| `tema/streaming-hijo/` | El tema hijo (fuente) |
| `streaming-hijo.zip` | El tema listo para subir. No se guarda en git: se arma con `./crear-zip.sh` |
| `prototipo/` | Prototipo navegable. Ábralo con un servidor local (`python3 -m http.server` desde `streaming/`) para que funcione Mi lista |
| `fuentes/prototipo.php` | Genera el prototipo **ejecutando el PHP real del tema** sobre un WordPress simulado con `datos/demo.json` |
| `capturas/` | Inicio y ficha en escritorio y móvil |
| `crear-zip.sh` | Revisa la sintaxis del PHP, regenera el prototipo y arma el zip |

## Lo que se probó y lo que no

- **Probado**:
  - Sintaxis de todo el PHP.
  - Ejecución real de las funciones del tema, los shortcodes y las plantillas (cabecera, pie, portada, ficha, archivos y Mi lista) con el WordPress simulado.
  - En Chromium, escritorio e iPhone: carrusel, filas, tarjetas al pasar el ratón, Mi lista con «Deshacer», tráiler (abre, cierra con Esc y detiene el video), búsqueda con «/» y página sin desplazamiento horizontal. Sin errores de JavaScript.
- **No probado**:
  - Dentro de un WordPress real con Elementor y WooCommerce: guardar los campos del título, el selector de imagen, la herramienta de datos de prueba, el carrito por AJAX, los fragmentos del carrito y los estilos del pago por bloques.
  - Desde esta sesión no se pudo descargar ni instalar WordPress.

## Siguientes pasos propuestos

1. Probar en el sitio de prueba y corregir lo que aparezca.
2. Decidir el nombre y el logo.
3. Fotos o pósteres reales (2:3) y fondos (16:9) con derechos de uso.
4. Plantillas de Elementor (JSON) de Inicio, Películas, Series, Documentales y Tienda.
5. Portada de la tienda: productos físicos, ofertas, cupones y franja de aviso, como en PETCIMAGENES.
6. Decidir el modelo de negocio:
   - Solo compra o alquiler por título, o también suscripción mensual (requiere un plugin de suscripciones).
   - Cómo se entrega el video: enlace privado, plataforma de video con dominio restringido, o acceso según el pedido.
7. SEO (títulos, descripciones, datos estructurados `Movie` y `TVSeries`) y página de privacidad.
