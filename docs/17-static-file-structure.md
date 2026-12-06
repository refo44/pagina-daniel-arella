# Daniel Arella — Estructura estática (HTML/CSS)

**Estructura de archivos del sitio previo a WordPress**  
**Versión 1.9**

Este documento define la arquitectura definitiva de la maqueta estática. Todo lo que aquí existe tiene correspondencia directa con una plantilla del theme WordPress. No se rediseña después, solo se traduce.

Misma arquitectura editorial, mismas pantallas, mismas rutas. Solo cambia el motor: archivos HTML hoy, plantillas de bloque en WordPress después. El inventario de esas plantillas está en `16-theme-file-structure`. La maqueta no se rediseña al migrar (`docs/adr/0001`, `docs/adr/0002`).

**Se apoya en:** `01-plataforma-autor-plan`, `13-wireframes`, `14-arquitectura-informacion-navegacion`, `15-arbol-urls-final`, `16-theme-file-structure`, `18-css-architecture`, `22-tendencias-ux-ui-sistema-editorial`

---

## 1. Para qué sirve esta estructura

Esta estructura garantiza que:

- El sitio se pueda validar como experiencia real antes de tocar WordPress.
- Las rutas que pruebes en GitHub Pages serán exactamente las del servidor final.
- Cada HTML se convertirá luego en una plantilla de bloque, sin reinterpretar el markup.
- El CSS y los bloques se reciclan sin rehacerlos.

Migrar no es rediseñar. Migrar es cambiar de motor.

---

## 2. Regla de rutas

Se trabaja en un solo idioma en la maqueta inicial. La raíz del proyecto es la raíz del sitio.

- `/archivo/` → `archivo/index.html`
- `/poem/` → `poem/index.html`
- `/poem/mi-poema` → `poem/mi-poema.html`

Las URLs públicas no muestran extensiones cuando el recurso es una carpeta con index.html. Las fichas individuales pueden usar `{slug}.html` en la maqueta.

En WordPress las fichas pasarán a `/poem/{slug}/`. En la maqueta estática se usan archivos `{slug}.html`.

La maqueta inicial funciona sin prefijo de idioma y vive en la raíz del repositorio. Al empezar la integración WordPress, este árbol se mueve a `static/` (`docs/adr/0003`) y deja de servirse como sitio. En WordPress la obra vive bajo `/es/` y `/en/` desde la primera importación (`docs/adr/0013`). La raíz del sitio solo redirige.

---

Todas las rutas usan trailing slash cuando corresponden a carpetas.

---

## 3. Árbol de archivos estáticos

```text
daniel-arella-static/
├── index.html
├── 404.html
├── sitemap.html          (real, enlazada desde el pie — no opcional)
│
├── archivo/
│   └── index.html
├── sobre-el-autor/
│   └── index.html
├── correspondencia/
│   └── index.html
├── contacto/
│   └── index.html
├── servicios-editoriales/
│   └── index.html
├── prensa/
│   └── index.html
├── derechos/
│   └── index.html
│
├── multimedia/
│   └── index.html          (Videos, Audios, Reels — reemplaza biblioteca-audio/ y videoteca/ del plan original)
├── galeria/
│   └── index.html
├── eventos/
│   ├── index.html
│   └── {slug}.html
│
├── poem/
│   ├── index.html
│   └── {slug}.html
├── book/
│   ├── index.html
│   └── {slug}.html
├── essay/
│   ├── index.html
│   └── {slug}.html
├── story/
│   ├── index.html
│   └── {slug}.html
├── talleres/
│   ├── index.html
│   └── {slug}.html
├── blog/
│   ├── index.html
│   └── {slug}/index.html   (nota: blog usa carpeta+index en vez de {slug}.html — ver §5)
│
├── tema/
│   └── {slug}/
│       └── index.html
├── periodo/
│   └── {slug}/
│       └── index.html
├── forma/
│   └── {slug}/
│       └── index.html
│
├── assets/
│   ├── css/
│   │   ├── main.css          (único entry point; importa el resto en orden ITCSS)
│   │   ├── settings.css
│   │   ├── generic.css
│   │   ├── elements.css
│   │   ├── objects.css
│   │   ├── components.css
│   │   └── utilities.css
│   ├── js/
│   │   └── main.js         (defer; solo navegación, formularios, accesibilidad)
│   ├── images/
│   ├── icons/              (Lucide Icons y símbolos locales de marcas externas)
│   ├── illustrations/      (Open Doodles)
│   ├── logo/               (isotipo oficial en SVG y PNG)
│   ├── fonts/
│   ├── pdf/                (libros y programas curriculares con descarga pública)
│   └── favicon/
│
└── parts/
    ├── header.html
    ├── footer.html
    ├── navigation.html
    ├── breadcrumb.html
    ├── poem-card.html
    ├── book-card.html
    ├── essay-card.html
    ├── story-card.html
    ├── workshop-card.html
    ├── article-card.html
    ├── quote-block.html
    ├── goodreads-link.html
    ├── share-actions.html
    ├── chess-notation.html
    ├── chess-diagram.html
    └── chess-exercise.html
```

La carpeta `forma/` forma parte de la maqueta: el corpus ya usa esa taxonomía. No se permite JavaScript para animaciones en contenido de lectura (doc 22). Nada más. Nada menos.

---

## 4. Páginas editoriales

| Función | HTML | Luego será |
|---------|------|------------|
| Home | `/index.html` | `templates/front-page.html` |
| Archivo | `/archivo/index.html` | `templates/page-archivo.html` |
| Sobre el autor | `/sobre-el-autor/index.html` | `templates/page-sobre-el-autor.html` |
| Correspondencia | `/correspondencia/index.html` | `templates/page-correspondencia.html` |
| Contacto | `/contacto/index.html` | `templates/page-contacto.html` |
| Servicios editoriales | `/servicios-editoriales/index.html` | `templates/page-servicios-editoriales.html` |
| Prensa | `/prensa/index.html` | `templates/page-prensa.html` |
| Derechos | `/derechos/index.html` | `templates/page-derechos.html` |
| Multimedia (Videos, Audios, Reels) | `/multimedia/index.html` | `templates/page-multimedia.html` |
| Galería | `/galeria/index.html` | `templates/page-galeria.html` |
| Mapa del sitio | `/sitemap.html` | `templates/page-sitemap.html` |

`Biblioteca de audio` y `Videoteca` del plan original no se implementaron como páginas separadas; `Multimedia` cumple ambas funciones en una sola página con bloques internos. `Galería` se adoptó como página fija después del plan original (ver `05-mapa-pantallas`).

---

## 5. Tipos de obra

Cada tipo es una carpeta con su archivo y sus piezas.

| Tipo | Listado | Ficha |
|------|---------|-------|
| poem | `/poem/index.html` | `/poem/{slug}.html` |
| book | `/book/index.html` | `/book/{slug}.html` |
| essay | `/essay/index.html` | `/essay/{slug}.html` |
| story | `/story/index.html` | `/story/{slug}.html` |
| workshop | `/talleres/index.html` | `/talleres/{slug}.html` |
| blog (artículos) | `/blog/index.html` | `/blog/{slug}/index.html` |
| evento | `/eventos/index.html` | `/eventos/{slug}.html` |

El CPT interno es workshop pero el slug público es `/talleres/`. No existen URLs fuera de esto.

**Excepción documentada — blog:** a diferencia de los demás tipos, las fichas de blog usan `/blog/{slug}/index.html` (carpeta) en vez de `/blog/{slug}.html` (archivo plano). Se adoptó así porque anticipa exactamente la URL final de WordPress (`/blog/{slug}/`) sin reescritura de rutas al migrar. El resto de los tipos usa el patrón `{slug}.html` de esta sección; no se homologa hacia atrás porque cambiaría URLs de fichas de blog ya publicadas.

---

## 6. Tema, Periodo y Forma

Son archivos filtrados.

| Vista | Ruta |
|-------|------|
| tema | `/tema/{slug}/` |
| periodo | `/periodo/{slug}/` |
| forma | `/forma/{slug}/` |

Usan el mismo layout que un archivo por tipo. Forma ya está en el modelo (`03-arquitectura-editorial`).

---

## 7. Bloques reutilizables

Todo se arma con piezas. No se duplica estructura.

Durante la maqueta estos archivos se insertan manualmente o mediante un preprocesador (Vite, Eleventy, Astro).

| Parte | Uso |
|-------|-----|
| header.html | Cabecera |
| navigation.html | Menú |
| breadcrumb.html | Ruta |
| footer.html | Pie |
| poem-card.html | Tarjeta poema |
| book-card.html | Tarjeta libro |
| essay-card.html | Tarjeta ensayo |
| story-card.html | Tarjeta relato |
| workshop-card.html | Tarjeta taller |
| article-card.html | Tarjeta artículo |
| quote-block.html | Bloque de cita (texto + atribución). Reutilizable para citas de libros del autor o de otros. |
| goodreads-link.html | Enlace a Goodreads para fichas de libro. |
| share-actions.html | Acción de compartir para libros, artículos y actividades próximas. |
| chess-notation.html | Notación algebraica de ajedrez (texto). Ver `03-arquitectura-editorial` §3.1. |
| chess-diagram.html | Diagrama de tablero: imagen + alt descriptivo obligatorio + leyenda. |
| chess-exercise.html | Ejercicio de ajedrez: nivel + planteamiento + solución en `&lt;details&gt;`. |

`article-card.html` se usa solo para el CPT post (Artículos). `quote-block`, `goodreads-link` y los tres bloques de ajedrez se incluyen dentro del cuerpo de `essay`/`post` según corresponda. `share-actions.html` se inserta en todos los libros y artículos, y solo en talleres o eventos próximos. En WordPress las tarjetas, la cita, el enlace de Goodreads y compartir viven en `template-parts/`. Los bloques de ajedrez se convierten en bloques Gutenberg (`04-wordpress-content-model` §7).

Los comentarios no se simulan en la maqueta estática: un formulario sin persistencia ni moderación sería engañoso. Las páginas HTML de libros y artículos permanecen sin ese bloque. En el theme, `comments.php` se carga solo desde las fichas de libro y de artículo.

---

## 8. CSS

**Regla (22-tendencias-ux-ui-sistema-editorial):** 1 CSS principal (`main.css` importa todo). Sin fragmentos dispersos.

El HTML solo carga `main.css`. Los demás archivos se importan dentro de `main.css`.

Los nombres de clase deben ser semánticos y editoriales, no genéricos.

**Ejemplos correctos:**

- `.poem-card`
- `.archive-list`
- `.book-header`
- `.breadcrumbs`

**Ejemplos incorrectos:**

- `.post-item`
- `.sidebar`
- `.widget`

La maqueta ya debe hablar en el idioma del theme. Detalle de capas ITCSS, BEM, variables y roles semánticos en `18-css-architecture`. Stylelint (sección 9 de 18) valida el cumplimiento. Tokens y criterios en `22-tendencias-ux-ui-sistema-editorial`.

---

## 9. Migración directa

El `<main>` de cada HTML es el contenido. La cabecera y el pie no se importan: los pinta el theme. La correspondencia de plantillas es la de `16-theme-file-structure` §8. El nombre del archivo de bloque sigue la jerarquía de WordPress (`templates/single-poem.html`, `templates/archive-event.html`, `templates/home.html` para el blog, `templates/taxonomy-form.html` para la forma).

Migrar es conservar el markup del `<main>` y dejar que el parcial PHP lo envuelva. Nada se vuelve a pensar.

---

## 10. Regla final

Si algo no cabe en esta estructura, no pertenece al sitio.

- No se crean páginas experimentales.
- No se agregan secciones sin mapa.
- No se improvisan URLs.

La maqueta ya es la obra.

---

**Versión:** 1.9
