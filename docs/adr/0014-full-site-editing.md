# ADR 0014: Full Site Editing es la presentación pública

## Estado

Aceptada. El punto 6 no impide editar los valores de la paleta ni las familias en Estilos. Eso lo fija [ADR 0015](0015-estilos-paleta-y-fuentes-editables.md).

## Fecha

2026-12-06

## Contexto

ADR 0004 ya impide un theme clásico intermedio. Aún podía leerse como una conversión a medias: plantillas HTML que solo llaman a un bloque opaco, o plantillas PHP gemelas que siguen sirviendo la URL hasta un cierre posterior. El sitio de Daniel Arella no tiene un theme clásico que proteger. La presentación pública es Full Site Editing desde el primer archivo del theme.

## Decisión

El theme `daniel-arella` es un block theme completo. WordPress lo reconoce como tal (`theme.json` y `templates/index.html`; `wp_is_block_theme()` es verdadero).

1. **El Site Editor es la superficie oficial.** Plantillas, partes y Estilos se editan en Apariencia → Editor. No se usa el Personalizador. No hay un segundo theme ni un frontend aparte.
2. **Cada URL pública la resuelve `templates/*.html`.** Cabecera y pie son `parts/*.html`. No existen, en ninguna fase, `front-page.php`, `single-*.php`, `archive-*.php`, `page-*.php`, `home.php`, `index.php`, `header.php` ni `footer.php`. Una prueba del theme falla si alguno de esos archivos aparece.
3. **La plantilla muestra sus bloques.** El Site Editor ve la estructura de la página. Una página fija coloca el contenido de la entrada (`post-content`), que es el `<main>` importado. Una ficha coloca título, contenido y los bloques de esa obra (ediciones, compartir, metadatos, comentarios). Un archivo coloca el bloque de listado. `templates/index.html` es el único listado genérico de núcleo y no sirve ninguna ruta editorial.
4. **PHP no es una plantilla de vista.** Puede existir dentro del `render_callback` de un bloque, para conservar las clases de la maqueta donde el núcleo no las emite: cabecera, pie, tarjetas, ediciones, formulario. `comments.php` solo lo invocan las fichas de libro y de artículo. Un bloque sin datos devuelve cadena vacía.
5. **El cuerpo editable es Gutenberg.** Poemas, ensayos, relatos, artículos y el texto de las páginas se editan en el editor de bloques. Los bloques de ajedrez viven ahí, dentro de la pieza. La cabecera no se sustituye por el bloque Navigation del núcleo mientras no emita `site-header__*`.
6. **Estilos del sitio, no un theme clásico con tokens.** `theme.json` versión 3 alimenta Estilos con la paleta y las dos familias (ADR 0010). El CSS ITCSS sigue siendo la autoridad de layout. Eso no rebaja el theme a plantillas PHP.
7. **Solo un administrador edita el sitio.** `edit_theme_options` no se concede a otros roles. El autor edita la obra en el editor de la entrada, no las plantillas, salvo que también sea administrador.

Queda sustituido el punto de ADR 0004 que encerraba cada vista en un único bloque `view`. El resto de ADR 0004 sigue vigente: no hay puente clásico, el skip link es el de la maqueta, y la obra se protege de `wptexturize`.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Theme clásico ahora y Full Site Editing después | Construye la jerarquía que este sitio no tiene y que luego habría que retirar. |
| Plantillas HTML que delegan toda la página en un parcial PHP | El Site Editor no ve la ficha. No es edición de sitio. |
| Conservar el PHP gemelo hasta que el HTML «gane» | Sirve la misma URL por dos caminos. Aquí el HTML es el único camino desde el primer día. |
| Rehacer la lectura solo con bloques y estilos de núcleo | Abandona el BEM y el ritmo de la maqueta. |
| Next.js u otro frontend con WordPress headless | El sitio público lo pinta WordPress. Reabrirlo exige otro ADR. |

## Consecuencias

La primera entrega del theme ya abre el Site Editor y ya resuelve las rutas con `templates/*.html`. No hay una fase clásica que cerrar. Cambiar el orden de una ficha es un cambio de plantilla de bloque. Cambiar un verso es un cambio del contenido. Activar el theme no crea las obras.

## Referencias

- ADR 0002
- ADR 0004
- ADR 0005
- ADR 0010
- `16-theme-file-structure`
- `15-arbol-urls-final`
