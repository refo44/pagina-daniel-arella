# Daniel Arella — WordPress Content Model

**Versión 3.5**

Modelo mínimo de contenido para la plataforma de autor. Claves técnicas en inglés, etiquetas visibles traducidas vía i18n. Suficiente para desarrollo, legible para el autor.

**Depende de:** `01-plataforma-autor-plan`, `02-identidad-corporativa`, `03-arquitectura-editorial`

---

## 1. Esquema general

### Custom Post Types

| CPT (key) | Label ES | Slug | Uso principal |
|-----------|----------|------|---------------|
| poem | Poemas | /poem/ | Poemas individuales |
| book | Libros | /book/ | Libros o manuscritos |
| essay | Ensayos | /essay/ | Textos de pensamiento |
| story | Relatos | /story/ | Narrativa breve |
| workshop | Talleres | /talleres/ | Talleres y cursos |
| event | Eventos | /eventos/ | Lecturas, presentaciones y festivales |
| post | Artículos | /blog/ | Notas y artículos |
| page | Páginas | por página | Inicio, Archivo, Sobre el autor, Correspondencia, Contacto, Servicios editoriales, Prensa, Derechos, Multimedia, Galería, Mapa del sitio |

post existe solo para notas y artículos. La obra vive en poem, book, essay, story y workshop. event guarda la memoria de una actividad pública y no es una pieza del corpus ni una entrada de blog.

Los tipos, las taxonomías y la meta se registran en el plugin `daniel-arella-core`. El theme no los registra.

### Multimedia y galería

Biblioteca de audio y Videoteca no son tipos ni rutas. Las sustituye la página Multimedia: un solo listado, con videos, audios y reels, sin ficha por pieza. Galería es otra página fija, también sin ficha por imagen.

El audio y el vídeo no se alojan en el servidor. La página guarda la URL externa o el código de inserción del servicio (YouTube, Vimeo, Instagram, Spotify, SoundCloud u otro equivalente).

---

## 2. Taxonomías

Clasificación mínima para navegar el corpus.

| Key | Label ES | Tipo | Aplica a |
|-----|----------|------|----------|
| topic | Tema | Jerárquica | poem, book, essay, story, post, workshop |
| period | Periodo | Jerárquica | poem, book, essay, story, post, workshop |
| form | Forma | Jerárquica | poem, book, essay, story, post, workshop |
| category | Categoría | Jerárquica | post |
| post_tag | Etiqueta | No jerárquica | post |

`form` está activa: el corpus ya publica forma (poema en prosa). No se aplica a `event`.

`category` y `post_tag` son las taxonomías nativas. Clasifican artículos. No se registran sobre poem, book, essay, story, workshop ni event, y no sustituyen tema, periodo ni forma. El escritorio puede crear sus términos (ADR 0023).

No existen taxonomías de idioma, formato de edición, editorial, edición ni estado. Esos datos viven en campos simples o en el sistema de traducción. Los slugs públicos del corpus son `tema`, `periodo` y `forma`. Los de artículo son `category` y `tag`. Una taxonomía distinta se registra en el plugin y se añade a esta tabla antes de existir.

---

## 3. Custom Post Types

**Featured image:** thumbnail opcional en poem, essay, story y event; obligatorio en book y workshop.

### poem

- Slug: /poem/
- Tiene archive
- Soporta: title, editor, excerpt, thumbnail, revisions, custom-fields
- Taxonomías: topic, period
- Relación: poem_book → book (0 o 1)
- Orden dentro del libro (opcional): book_order → integer
- Video asociado (opcional): poem_video_url → URL externa de YouTube o Vimeo; se inserta en la ficha y también puede aparecer en Multimedia

### book

- Slug: /book/
- Tiene archive
- Soporta: title, editor, thumbnail, revisions, custom-fields, comments
- Taxonomías: topic, period
- Campos base: book_subtitle, book_abstract, book_rights_note
- Ediciones: `book_editions` (repeatable group)
  - `edition_label`
  - `edition_year`
  - `edition_publisher`
  - `edition_isbn`
  - `edition_cover`
  - `edition_format`
  - `edition_buy_links` (repeatable)
    - `link_label`
    - `link_url`
    - `link_source`
  - `edition_pdf`
  - `edition_epub`
  - `edition_rights_note`
- Campo opcional: `book_featured_edition` → referencia interna a una edición del grupo para destacarla en listados o en Home
- Los contenidos del libro se ordenan manualmente.

Regla: un `book` representa la obra. Sus ediciones viven dentro del mismo registro y no tienen CPT, taxonomía ni URL propia. Si una edición cambia solo la cubierta, el sello, el ISBN o los puntos de venta, sigue siendo la misma obra con otra edición.

### essay

- Slug: /essay/
- Tiene archive
- Soporta: title, editor, excerpt, thumbnail, revisions, custom-fields
- Taxonomías: topic, period
- Campos: essay_abstract
- Relación: essay_book → book (0 o 1)
- Orden dentro del libro (opcional): book_order → integer

### story

- Slug: /story/
- Tiene archive
- Soporta: title, editor, excerpt, thumbnail, revisions, custom-fields
- Taxonomías: topic, period
- Relación: story_book → book (0 o 1)
- Orden dentro del libro (opcional): book_order → integer

### workshop

- Slug: /talleres/ (traducible según idioma)
- Tiene archive
- Soporta: title, editor, excerpt, thumbnail, revisions, custom-fields
- Taxonomías: topic, period
- Campos: workshop_start_date, workshop_end_date, workshop_place, workshop_status, workshop_signup_url, workshop_program_pdf (opcional)
- Relación: workshop_book → book (0 o 1)

### event

- Slug: /eventos/ (en inglés, /events/)
- Tiene archive. No existe una Page con slug `eventos`: el listado es el archivo del tipo.
- Soporta: title, editor, excerpt, thumbnail, revisions, custom-fields
- Sin taxonomías de corpus
- Campos: event_start_date, event_end_date, event_place, event_role (opcional), event_program (opcional)
- Relación: event_book → book (0 o 1), el libro presentado cuando lo hay
- La fecha de inicio clasifica la actividad como próxima o realizada y ordena el listado. Si dura varios días, manda el día de inicio.

### post

- Slug: /blog/
- Tiene archive
- Soporta: title, editor, excerpt, thumbnail, revisions, comments
- Uso: artículos, notas, textos circunstanciales
- Taxonomías: topic, period, form, category, post_tag
- El escritorio nativo de entradas sigue activo: crear, editar, programar y papelera (ADR 0023)

### page

- Uso: Inicio, Sobre el autor, Archivo, Correspondencia, Contacto, Servicios editoriales, Prensa, Derechos, Multimedia, Galería, Mapa del sitio
- Soporta: title, editor, excerpt, thumbnail
- Sin taxonomías

---

## 4. Relaciones

Relaciones mínimas que crean lectura en profundidad. Las relaciones con book son opcionales.

- poem → book
- essay → book
- story → book
- workshop → book
- event → book

Implementadas como campos de relación (post ID) hacia book. No existen ciclos, series ni capas adicionales.

Las ediciones no participan en las relaciones del sistema: el vínculo siempre es hacia la obra (`book`), no hacia una edición concreta.

---

## 5. Idiomas y URLs

Idiomas gestionados por plugin de traducción. Prefijo por idioma: /es/, /en/

Las rutas base se mantienen iguales entre idiomas, salvo los slugs traducibles: /talleres/ y /workshops/, /eventos/ y /events/, /tema/ y /topic/, /periodo/ y /period/, /forma/ y /form/, más los slugs de las páginas fijas.

Ejemplos: /es/poem/slug, /en/book/slug, /es/talleres/slug, /en/events/slug

El plugin de traducción que aplica el prefijo se elige en un ADR propio. Las plantillas no se duplican por idioma.

No existe taxonomía de idioma.

---

## 6. Vistas mínimas

Cada tipo tiene ficha y archivo propios. El blog usa la plantilla de entradas y la de su listado. Las pantallas fijas son páginas. topic, period y form tienen archivo de taxonomía. La obra no se sirve con la plantilla genérica de entradas.

La ficha de libro imprime varias ediciones en la misma página: cubierta, ficha editorial, enlaces externos y descargas por edición cuando existan.

La ficha de libro y la de artículo incluyen siempre la acción de compartir. La ficha de taller y la de evento la incluyen solo cuando la fecha de inicio mantiene la actividad en el grupo de próximas.

Los archivos de topic, period y form son vistas propias de taxonomía, no páginas sueltas. Categoría y etiqueta tienen `templates/category.html` y `templates/tag.html`, y listan artículos. El inventario de archivos del theme está en el documento de estructura del theme. Esas vistas son plantillas de bloque. No hay archivos `single-*.php` ni `front-page.php`.

La búsqueda de Archivo no es la búsqueda nativa. El formulario hace GET a `/archivo/?q=`. El plugin resuelve `q` con `WP_Query` sobre `poem`, `essay`, `story` y `post` publicados, comparando título y nombres de `topic` y `period` (ADR 0022). El theme solo imprime ese resultado. `templates/search.html` no sustituye esa consulta.

---

## 7. Contenido enriquecido dentro del editor

Ver `03-arquitectura-editorial` §3.1. Algunos temas (ajedrez es el primer caso real) necesitan estructura dentro del cuerpo de un `essay` o `post`, más allá de lo que resuelve el editor de texto enriquecido estándar. Esto se implementa como **bloques Gutenberg personalizados**, no como CPT ni taxonomía nueva — el contenido sigue viviendo dentro de `essay`/`post`, clasificado por `topic=ajedrez` como cualquier otra pieza.

### 7.1 Bloque: Notación de ajedrez

- Nombre: `danielarella/chess-notation`
- Categoría de bloque: Texto
- Atributos: `notation` (RichText, notación algebraica en texto plano)
- Render: `<p class="chess-notation">{notation}</p>`
- Sin JavaScript en el frontend; el bloque solo estructura texto.

### 7.2 Bloque: Diagrama de tablero

- Nombre: `danielarella/chess-diagram`
- Categoría de bloque: Medios
- Atributos: `image` (media, obligatorio), `alt` (string, **obligatorio, sin valor por defecto**), `caption` (string)
- Render: `<figure class="chess-diagram"><img src="{image}" alt="{alt}">{caption && <figcaption>{caption}</figcaption>}</figure>`
- Validación editorial: el bloque no debe poder publicarse con `alt` vacío — quien no puede ver el diagrama depende enteramente de ese texto para entender la posición.

### 7.3 Bloque: Ejercicio de ajedrez

- Nombre: `danielarella/chess-exercise`
- Categoría de bloque: Texto
- Atributos:
  - `level` (select: `Principiante` | `Intermedio` | `Avanzado`) — vive en el bloque, no en el post; una pieza puede tener varios ejercicios de dificultad distinta
  - `prompt` (RichText, planteamiento del reto)
  - `diagram` (InnerBlocks, opcional — permite anidar el bloque Diagrama de tablero)
  - `solutionNotation` (RichText, notación de la solución)
  - `solutionText` (RichText, explicación breve)
- Render: `<details class="chess-exercise__solution"><summary>Ver solución</summary>…</details>` — disclosure nativo, sin JavaScript, operable por teclado.

### 7.4 Regla general para bloques personalizados futuros

Si aparece otro tema con necesidades estructurales similares (partituras, fórmulas, diagramas técnicos), se resuelve con el mismo patrón: bloque Gutenberg nuevo dentro de `essay`/`post` existentes, nunca un CPT o taxonomía nueva. Un bloque no debe depender de JavaScript en el frontend salvo que la interacción sea imprescindible (no es el caso de ninguno de los tres bloques de ajedrez).

---

## 8. Comentarios y moderación

- Los comentarios están habilitados por defecto únicamente en `book` y `post`.
- El CPT `book` registra soporte para `comments`; `post` utiliza el soporte nativo de WordPress.
- La ficha de libro y la de artículo cargan los comentarios después del contenido editorial y antes del pie.
- `comments.php` muestra la lista mediante `wp_list_comments()`, su paginación y el formulario nativo mediante `comment_form()`.
- Todos los comentarios quedan en espera de aprobación. No se instala Akismet ni ningún otro plugin de pago (ADR 0018).
- El correo solicitado por el formulario nunca se publica.
- La maqueta HTML no muestra un formulario sin persistencia; el bloque se activa al migrar a WordPress.

---

## 9. Principio rector

Todo en este modelo existe para una sola cosa: que la obra pueda leerse, encontrarse y recorrerse sin ruido.

No hay capas para marketing, funnels ni growth. Solo obra, libros, pensamiento y lectores.

---

## 10. Mapa para agentes

`/llms.txt` lo sirve el plugin en cada petición, `text/plain`, en español (ADR 0024). Lista páginas fijas, libros y fichas publicadas. No lista borradores, ni es un archivo del theme, ni sustituye al sitemap. Un administrador puede apagarlo. Apagado, la ruta responde 404.

La meta de dominio y la de SEO se editan en el editor de bloques y se guardan por REST (ADR 0026). No hay metabox clásico. La galería de WordPress usa el lightbox del núcleo (ADR 0027). Al activar, el plugin retira la entrada, la página y el comentario de fábrica si siguen siendo los de la instalación (ADR 0025).

Cada página pública imprime en el `head` `<meta name="copyright" content="© 2026 Daniel Arella. Derechos reservados.">` y en el pie la línea completa de ADR 0028.
