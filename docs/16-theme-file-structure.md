# Daniel Arella — Theme File Structure

**Estructura de archivos del theme WordPress**  
**Versión 2.6**

Este documento define la arquitectura de archivos del theme: qué plantillas existen, qué URLs sirven y qué piezas se reutilizan. Es el punto donde la arquitectura editorial se vuelve código sin que WordPress imponga un modelo de blog.

No es un theme genérico. Es una biblioteca de obra. Esta estructura es la barrera que evita que poemas, libros y ensayos se conviertan en posts y que el archivo se vuelva un feed.

El theme nace como **block theme completo** (Full Site Editing, ADR 0014). WordPress lo reconoce como tal desde el primer archivo. No hay un theme clásico PHP en ninguna fase: no existen `front-page.php`, `single-*.php`, `archive-*.php`, `page-*.php`, `home.php`, `index.php`, `header.php` ni `footer.php`. Las vistas son `templates/*.html` y el Site Editor es quien las abre. Una plantilla no crea la página ni la obra en la base de datos.

**Se apoya en:** `01-plataforma-autor-plan`, `02-identidad-corporativa`, `03-arquitectura-editorial`, `04-wordpress-content-model`, `05-mapa-pantallas`, `14-arquitectura-informacion-navegacion`, `15-arbol-urls-final`, `13-wireframes`, `18-css-architecture`, `22-tendencias-ux-ui-sistema-editorial`  
**Alimenta a:** `17-static-file-structure`  
**Decisiones:** `docs/adr/` 0004, 0005, 0010, 0014, 0015, 0023, 0024, 0025, 0026, 0027, 0028

**Ubicación:** `wordpress/wp-content/themes/daniel-arella/`

---

## 1. Qué problema resuelve

Ya están definidos:

- Tipos de contenido
- Pantallas
- Navegación
- Rutas reales

WordPress decide plantillas por convención. Si no se fija una estructura, el sistema fuerza un modelo de blog.

Este documento convierte en plantillas de bloque:

- La arquitectura editorial
- El mapa de pantallas
- El user journey
- El árbol de URLs

El theme ensambla. No registra tipos, taxonomías ni meta. Eso vive en el plugin `daniel-arella-core` (`04-wordpress-content-model`). `/llms.txt` también lo responde el plugin. No es una plantilla del theme (ADR 0024).

Cada plantilla de `templates/` es la página que ve el Site Editor: parte de cabecera, `<main>` con los bloques de esa vista, parte de pie. Una página fija coloca el contenido de la entrada. Una ficha coloca título, contenido y los bloques propios de esa obra. Un archivo coloca su bloque de listado. `templates/index.html` existe porque sin él WordPress no reconoce el theme de bloques. Es el último fallback y no sirve ninguna ruta editorial.

---

## 2. Plantillas por tipo de obra

Cada tipo de obra tiene su propia plantilla de lectura y su propio archivo. Nunca se mezclan.

| CPT | Single | Archivo |
|-----|--------|---------|
| poem | `templates/single-poem.html` | `templates/archive-poem.html` |
| book | `templates/single-book.html` | `templates/archive-book.html` |
| essay | `templates/single-essay.html` | `templates/archive-essay.html` |
| story | `templates/single-story.html` | `templates/archive-story.html` |
| workshop | `templates/single-workshop.html` | `templates/archive-workshop.html` |
| event | `templates/single-event.html` | `templates/archive-event.html` |
| post (blog) | `templates/single.html` | `templates/home.html` |

El listado de artículos usa `templates/home.html` porque WordPress resuelve las entradas nativas por la plantilla del blog. No se publica una Page con slug `blog` cuyo cuerpo sea el listado, ni una Page `eventos`: `/es/eventos/` es el archivo del CPT `event`.

`single-book` y `single` muestran comentarios después del contenido editorial. Ninguna otra ficha los muestra. El formulario vive en `comments.php`, que no es una vista: lo llama el parcial de esas dos fichas.

La ficha de libro imprime las ediciones con `template-parts/book-edition-card.php`. Las ediciones no tienen plantilla ni URL.

---

## 3. Plantillas editoriales

Pantallas que existen por función, no por tipo de contenido. Son páginas de WordPress. El archivo HTML solo elige el envoltorio.

| Función | Plantilla |
|---------|-----------|
| Home | `templates/front-page.html` |
| Archivo | `templates/page-archivo.html` |
| Sobre el autor | `templates/page-sobre-el-autor.html` |
| Correspondencia | `templates/page-correspondencia.html` |
| Contacto | `templates/page-contacto.html` |
| Servicios editoriales | `templates/page-servicios-editoriales.html` |
| Prensa | `templates/page-prensa.html` |
| Derechos | `templates/page-derechos.html` |
| Multimedia | `templates/page-multimedia.html` |
| Galería | `templates/page-galeria.html` |
| Mapa del sitio | `templates/page-sitemap.html` |
| Fallback de páginas | `templates/page.html` |

Cada idioma tiene su propia página con su slug y usa la misma plantilla. Multimedia reemplaza a Biblioteca de audio y Videoteca. Galería es una página fija, sin fichas de imagen.

`templates/page-contacto.html` coloca el bloque de contacto después del contenido. El shortcode del formulario no se guarda en la página.

---

## 4. Plantillas de taxonomías

Los filtros editoriales también son vistas con jerarquía propia.

| Taxonomía | Plantilla |
|-----------|-----------|
| topic | `templates/taxonomy-topic.html` |
| period | `templates/taxonomy-period.html` |
| form | `templates/taxonomy-form.html` |
| category | `templates/category.html` |
| post_tag | `templates/tag.html` |

Estas vistas funcionan como archivos filtrados, no como páginas sueltas. Las claves internas están en inglés. Los slugs públicos del corpus están en `15-arbol-urls-final`. Categoría y etiqueta listan artículos en `/category/{slug}/` y `/tag/{slug}/` (ADR 0023). No clasifican la obra.

---

## 5. Estados del sistema

No tienen URL propia. Son respuestas a una ruta.

| Estado | Archivo |
|--------|---------|
| No existe | `templates/404.html` |
| Sin resultados | Dentro del parcial del archivo o de la taxonomía |
| Archivo vacío | Dentro del parcial del archivo |
| Búsqueda del sistema | `templates/search.html` |

La búsqueda editorial vive en Archivo. El bloque de listado de esa página imprime lo que devuelve el plugin al consultar la base de datos con `q` (ADR 0022). No filtra en el navegador el HTML de la maqueta. `templates/search.html` es solo el respaldo de la búsqueda nativa. El texto y los enlaces de salida se toman de `10-ui-copy-sheet` y `14-arquitectura-informacion-navegacion`.

---

## 6. Partes reutilizables

No hay `get_header()` ni `get_footer()`. Cada plantilla inserta las partes con el bloque Template Part. `theme.json` las declara en `templateParts`.

| Archivo | Función |
|---------|---------|
| `parts/header.html` | Una llamada a `danielarella/site-header` |
| `parts/footer.html` | Una llamada a `danielarella/site-footer` |

Esas llamadas imprimen el markup de la maqueta (`site-header__*`, las dos listas, el botón de menú) desde el render del bloque. El bloque Navigation del núcleo no sustituye esa cabecera.

El HTML de la plantilla nombra los bloques. No delega la página entera en un parcial opaco.

| Vista | Bloques dentro de `<main>` |
|-------|----------------------------|
| Página fija | Contenido de la entrada. Contacto añade el bloque de formulario. |
| Home | Contenido de la entrada y los bloques de la obra viva (libro, poema, ensayo, taller). |
| Ficha de obra | Título, contenido, y los bloques de esa ficha: ediciones del libro, compartir, metadatos de taller o evento. Libro y artículo añaden comentarios. |
| Archivo y taxonomía | Bloque de listado de ese tipo, que imprime las tarjetas. |
| 404 y búsqueda | Bloque de ese estado. |

Los archivos de `template-parts/` son el markup que un bloque imprime cuando el núcleo no puede emitir las clases de la maqueta. No son plantillas de URL.

| Archivo | Función |
|---------|---------|
| `template-parts/header.php` | Markup de la cabecera, llamado por `danielarella/site-header` |
| `template-parts/footer.php` | Markup del pie, llamado por `danielarella/site-footer` |
| `template-parts/breadcrumb.php` | Migas |
| `template-parts/poem-card.php` | Tarjeta poema |
| `template-parts/book-card.php` | Tarjeta libro |
| `template-parts/book-edition-card.php` | Edición dentro de la ficha de libro |
| `template-parts/essay-card.php` | Tarjeta ensayo |
| `template-parts/story-card.php` | Tarjeta relato |
| `template-parts/workshop-card.php` | Tarjeta taller |
| `template-parts/event-card.php` | Tarjeta evento |
| `template-parts/article-card.php` | Tarjeta artículo |
| `template-parts/quote-block.php` | Cita |
| `template-parts/goodreads-link.php` | Enlace externo de libro |
| `template-parts/share-actions.php` | Compartir |
| `template-parts/contact-form.php` | Formulario de contacto, o el enlace de respaldo si el plugin de formulario no está |

`share-actions` va en libros y artículos, y en talleres y eventos solo mientras la fecha de inicio los mantiene entre las próximas. Los bloques de ajedrez (`04-wordpress-content-model` §7) componen el cuerpo de un ensayo o un artículo. No son vistas ni tipos nuevos.

Las plantillas de bloque pasan el texto por `wptexturize`. Los parciales de obra protegen rayas, puntos suspensivos y notación para que el poema no cambie al migrar.

---

## 7. Árbol real del theme

```text
wordpress/wp-content/themes/daniel-arella/
├── style.css
├── theme.json
├── functions.php
├── comments.php
├── parts/
│   ├── header.html
│   └── footer.html
├── templates/
│   ├── index.html
│   ├── front-page.html
│   ├── page.html
│   ├── page-archivo.html
│   ├── page-sobre-el-autor.html
│   ├── page-correspondencia.html
│   ├── page-contacto.html
│   ├── page-servicios-editoriales.html
│   ├── page-prensa.html
│   ├── page-derechos.html
│   ├── page-multimedia.html
│   ├── page-galeria.html
│   ├── page-sitemap.html
│   ├── single-poem.html
│   ├── single-book.html
│   ├── single-essay.html
│   ├── single-story.html
│   ├── single-workshop.html
│   ├── single-event.html
│   ├── single.html
│   ├── archive-poem.html
│   ├── archive-book.html
│   ├── archive-essay.html
│   ├── archive-story.html
│   ├── archive-workshop.html
│   ├── archive-event.html
│   ├── home.html
│   ├── taxonomy-topic.html
│   ├── taxonomy-period.html
│   ├── taxonomy-form.html
│   ├── category.html
│   ├── tag.html
│   ├── search.html
│   └── 404.html
├── template-parts/
│   ├── header.php
│   ├── footer.php
│   ├── breadcrumb.php
│   ├── poem-card.php
│   ├── book-card.php
│   ├── book-edition-card.php
│   ├── essay-card.php
│   ├── story-card.php
│   ├── workshop-card.php
│   ├── event-card.php
│   ├── article-card.php
│   ├── quote-block.php
│   ├── goodreads-link.php
│   ├── share-actions.php
│   └── contact-form.php
├── blocks/
│   ├── site-header/
│   ├── site-footer/
│   ├── contact-form/
│   ├── chess-notation/
│   ├── chess-diagram/
│   └── chess-exercise/
├── inc/
└── assets/
    ├── css/
    ├── js/
    ├── fonts/
    └── images/
```

`functions.php` declara soporte del theme, encola `assets/css/main.css` y registra los bloques de presentación. No registra tipos ni taxonomías. `style.css` lleva la cabecera del theme y no es la hoja de componentes.

`inc/` resuelve etiquetas de presentación y escribe en `wp_head` el documento SEO que arma el plugin. La política SEO no vive en el theme.

---

Todas las URLs usan barra final.

---

## 8. URL → plantilla

| Ruta | Archivo |
|------|---------|
| `/es/` | `templates/front-page.html` |
| `/es/archivo/` | `templates/page-archivo.html` |
| `/es/sobre-el-autor/` | `templates/page-sobre-el-autor.html` |
| `/es/correspondencia/` | `templates/page-correspondencia.html` |
| `/es/contacto/` | `templates/page-contacto.html` |
| `/es/servicios-editoriales/` | `templates/page-servicios-editoriales.html` |
| `/es/poem/` | `templates/archive-poem.html` |
| `/es/poem/{slug}/` | `templates/single-poem.html` |
| `/es/book/` | `templates/archive-book.html` |
| `/es/book/{slug}/` | `templates/single-book.html` |
| `/es/essay/` | `templates/archive-essay.html` |
| `/es/essay/{slug}/` | `templates/single-essay.html` |
| `/es/story/` | `templates/archive-story.html` |
| `/es/story/{slug}/` | `templates/single-story.html` |
| `/es/talleres/` | `templates/archive-workshop.html` |
| `/es/talleres/{slug}/` | `templates/single-workshop.html` |
| `/es/eventos/` | `templates/archive-event.html` |
| `/es/eventos/{slug}/` | `templates/single-event.html` |
| `/es/blog/` | `templates/home.html` |
| `/es/blog/{slug}/` | `templates/single.html` |
| `/es/tema/{slug}/` | `templates/taxonomy-topic.html` |
| `/es/periodo/{slug}/` | `templates/taxonomy-period.html` |
| `/es/forma/{slug}/` | `templates/taxonomy-form.html` |
| `/category/{slug}/` | `templates/category.html` |
| `/tag/{slug}/` | `templates/tag.html` |
| `/es/prensa/` | `templates/page-prensa.html` |
| `/es/derechos/` | `templates/page-derechos.html` |
| `/es/multimedia/` | `templates/page-multimedia.html` |
| `/es/galeria/` | `templates/page-galeria.html` |
| `/es/sitemap/` | `templates/page-sitemap.html` |
| Cualquier otra | `templates/404.html` |

Las rutas de la primera versión no llevan prefijo (ADR 0017): `/`, `/poem/{slug}/`, `/contacto/`. La tabla siguiente es el destino bilingüe, para cuando exista traducción. Hasta entonces esas rutas `/es/` y `/en/` no se publican. Las plantillas son las mismas.

---

## 9. theme.json y CSS

`theme.json` versión 3 publica la paleta y las familias de fábrica. Un administrador las cambia en Apariencia → Editor → Estilos (ADR 0015). El editor no habilita color libre por bloque, tamaño libre ni animación en el texto.

- Paleta: los 6 colores de `02-identidad-corporativa`, como valores iniciales. Cada uno se puede sustituir en Estilos → Colores. Sin color libre por bloque.
- Tipografías: Fraunces y Source Sans 3, en `fontFace`, con los woff2 autohospedados de `assets/fonts/`. En Estilos → Tipografía se puede cambiar la familia del texto, de los títulos y de los enlaces. La biblioteca de fuentes permanece activa. Sin tamaño libre.
- El CSS no fija el hex de marca ni un `font-family` literal en los roles que Estilos gobierna. Usa `var(--wp--preset--*)` y las variables globales de estilo, para que un cambio en Estilos llegue al público sin un despliegue.
- Medida: `contentSize` en el rango 60–70ch de `24-principios-layout`.
- `templateParts`: `header` y `footer`.

El ritmo, el BEM y los componentes siguen en el CSS ITCSS (`18-css-architecture`), encolado desde `assets/css/main.css`. Ese CSS consume las variables que emite Global Styles (`--wp--preset--*`). No se reescribe el layout dentro de `theme.json`.

Stylelint vive en la raíz del repositorio y valida el CSS de la maqueta y el del theme. La configuración y las reglas están en `18-css-architecture`.

---

## 10. Regla de oro

- No usar la plantilla genérica para un tipo editorial.
- No inventar rutas fuera del árbol de URLs.
- No añadir bloques o enlaces que no estén en la arquitectura de navegación.
- No duplicar markup fuera de `template-parts/`.
- No registrar el dominio en el theme.
- No tratar una plantilla como si creara el contenido.

Si se respeta esta estructura, WordPress deja de ser un CMS genérico y se convierte en una máquina de lectura.

---

**Versión:** 2.2
