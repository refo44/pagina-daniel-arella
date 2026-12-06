# Daniel Arella — Árbol de URLs final

**Geografía oficial de la obra**  
**Versión 2.9**

Este documento define todas las rutas reales del sitio por idioma, tipo de obra y archivo. No es un menú ni un sitemap técnico. Es el mapa del territorio que WordPress y el theme deben respetar.

**Se apoya en:** `01-plataforma-autor-plan`, `03-arquitectura-editorial`, `04-wordpress-content-model`, `05-mapa-pantallas`, `14-arquitectura-informacion-navegacion`  
**Alimenta a:** `16-theme-file-structure`, `17-static-file-structure`

**Si una URL no está aquí, no existe.** La excepción es `/llms.txt`, el mapa de texto para agentes (ADR 0024).

La primera versión no usa este prefijo. Es solo español, en las rutas de la maqueta (`/poem/`, `/contacto/`, `/`), con barra final. Lo fija ADR 0017. El árbol `/{idioma}/` de este documento es el destino de cuando exista traducción. Hasta entonces WordPress no publica `/es/` ni `/en/`.

---

## 1. Regla base

Toda URL del sitio cumple:

```text
/{idioma}/{tipo o página}/
/{idioma}/{tipo}/{slug}
```

Nunca hay rutas públicas por:

- fecha
- autor
- feeds

Los feeds del núcleo, incluidos `/feed/` y `/?feed=rss2`, responden 404 y no se anuncian en el `head` (ADR 0025). La lista para buscadores es `/wp-sitemap.xml`, no un `sitemap.xml` escrito a mano.

El corpus no se organiza por categorías genéricas. Las categorías y etiquetas nativas clasifican artículos y tienen archivo propio: `/category/{slug}/` y `/tag/{slug}/` en la primera versión (ADR 0017, ADR 0023). No son la geografía de la obra y no entran en la cabecera.

El sitio es una biblioteca de obra, no un CMS público. El escritorio sí puede crear entradas, páginas, categorías, etiquetas y términos (ADR 0023).

---

## 2. Idiomas

El idioma es siempre el primer nivel del árbol.

| Prefijo | Idioma |
|---------|--------|
| `/es/` | Español (neutro venezolano) |
| `/en/` | English |

La raíz `/` solo redirige a `/es/` o muestra selector de idioma. No se sirve contenido sin prefijo de idioma.

---

## 3. Páginas fijas

Una página por función editorial. Un slug por idioma.

| Función | ES | EN |
|---------|-----|-----|
| Inicio | `/es/` | `/en/` |
| Archivo | `/es/archivo/` | `/en/archive/` |
| Sobre el autor | `/es/sobre-el-autor/` | `/en/about/` |
| Correspondencia | `/es/correspondencia/` | `/en/correspondence/` |
| Contacto | `/es/contacto/` | `/en/contact/` |
| Servicios editoriales | `/es/servicios-editoriales/` | `/en/editorial-services/` |
| Prensa | `/es/prensa/` | `/en/press/` |
| Derechos | `/es/derechos/` | `/en/rights/` |
| Multimedia | `/es/multimedia/` | `/en/media/` |
| Galería | `/es/galeria/` | `/en/gallery/` |
| Mapa del sitio | `/es/sitemap/` | `/en/sitemap/` |

`/es/archivo/` es el punto de entrada editorial al corpus completo.

No existen variantes ni duplicados. Las rutas de fichas (single) se añadirán cuando se defina el modelo de contenido.

**Nota v2.4:** `Biblioteca de audio` (`/es/biblioteca-audio/`) y `Videoteca` (`/es/videoteca/`) del plan maestro original se retiraron de este árbol. La implementación real las unificó en una sola sección `Multimedia` con bloques internos (Videos, Audios, Reels) — ver `14-arquitectura-informacion-navegacion` §10.1. `Galería` y `Eventos` se incorporan como secciones reales, adoptadas después del plan original (ver `05-mapa-pantallas`).

---

## 4. Tipos de obra

Cada tipo tiene un eje propio.

### Singles

| Tipo | ES | EN |
|------|-----|-----|
| Poema | `/es/poem/{slug}` | `/en/poem/{slug}` |
| Libro | `/es/book/{slug}` | `/en/book/{slug}` |
| Ensayo | `/es/essay/{slug}` | `/en/essay/{slug}` |
| Relato | `/es/story/{slug}` | `/en/story/{slug}` |
| Taller | `/es/talleres/{slug}` | `/en/workshops/{slug}` |
| Artículo | `/es/blog/{slug}` | `/en/blog/{slug}` |
| Evento | `/es/eventos/{slug}` | `/en/events/{slug}` |

Los slugs de tipo permanecen en inglés para consistencia técnica, salvo `eventos`/`talleres` que ya circulan públicamente en español y se mantienen así en ES.

### Listados por tipo

| Tipo | ES | EN |
|------|-----|-----|
| Listado de poemas | `/es/poem/` | `/en/poem/` |
| Listado de libros | `/es/book/` | `/en/book/` |
| Listado de ensayos | `/es/essay/` | `/en/essay/` |
| Listado de relatos | `/es/story/` | `/en/story/` |
| Listado de talleres | `/es/talleres/` | `/en/workshops/` |
| Listado de artículos | `/es/blog/` | `/en/blog/` |
| Listado de eventos | `/es/eventos/` | `/en/events/` |

Galería y Multimedia no tienen eje de tipo propio: son páginas fijas de listado único (sección 3), sin fichas individuales.

---

## 5. Archivo por taxonomías

El archivo se navega por criterios editoriales, no por fechas.

### tema

| ES | EN |
|-----|-----|
| `/es/tema/{slug}` | `/en/topic/{slug}` |

Ejemplo: `/es/tema/memoria`, `/en/topic/memory`

### periodo

| ES | EN |
|-----|-----|
| `/es/periodo/{slug}` | `/en/period/{slug}` |

Ejemplo: `/es/periodo/2019-2022/`

### forma (opcional)

Si se implementa la taxonomía `form` (`03-arquitectura-editorial`):

| ES | EN |
|-----|-----|
| `/es/forma/{slug}` | `/en/form/{slug}` |

---

## 6. Árbol completo (esqueleto)

```text
/
/es/
/es/archivo/
/es/sobre-el-autor/
/es/correspondencia/
/es/contacto/
/es/servicios-editoriales/
/es/prensa/
/es/derechos/
/es/multimedia/
/es/galeria/
/es/sitemap/

/es/poem/
/es/poem/{slug}
/es/book/
/es/book/{slug}
/es/essay/
/es/essay/{slug}
/es/story/
/es/story/{slug}
/es/talleres/
/es/talleres/{slug}
/es/blog/
/es/blog/{slug}
/es/eventos/
/es/eventos/{slug}

/es/tema/{slug}
/es/periodo/{slug}
/es/forma/{slug}

/en/… (espejo exacto)
/en/topic/{slug}
/en/period/{slug}
/en/form/{slug}
```

Nada más existe.

---

## 7. Estados sin URL propia

Estos no generan rutas nuevas.

| Estado | Dónde ocurre |
|--------|--------------|
| Sin resultados | En listados o archivos |
| Archivo vacío | En listados |
| 404 | Cualquier URL fuera del árbol |

El mensaje y las salidas están definidos en `10-ui-copy-sheet` y `14-arquitectura-informacion-navegacion`.

---

## 8. Qué hace el theme con este árbol

El theme usa este árbol para:

- Decidir qué plantilla cargar
- Construir breadcrumbs
- Generar navegación
- Evitar enlaces inválidos
- Mantener simetría ES / EN

Ejemplo:

| URL | Plantilla |
|-----|-----------|
| `/es/poem/slug` | `templates/single-poem.html` |
| `/es/poem/` | `templates/archive-poem.html` |
| `/es/book/slug` | `templates/single-book.html` |
| `/es/book/` | `templates/archive-book.html` |
| `/es/essay/slug` | `templates/single-essay.html` |
| `/es/essay/` | `templates/archive-essay.html` |
| `/es/story/slug` | `templates/single-story.html` |
| `/es/story/` | `templates/archive-story.html` |
| `/es/talleres/slug` | `templates/single-workshop.html` |
| `/es/talleres/` | `templates/archive-workshop.html` |
| `/es/blog/slug` | `templates/single.html` |
| `/es/blog/` | `templates/home.html` |
| `/es/tema/memoria` | `templates/taxonomy-topic.html` |
| `/es/periodo/2019-2022/` | `templates/taxonomy-period.html` |
| `/es/archivo/` | `templates/page-archivo.html` |
| `/es/sobre-el-autor/` | `templates/page-sobre-el-autor.html` |
| `/es/contacto/` | `templates/page-contacto.html` |
| `/es/servicios-editoriales/` | `templates/page-servicios-editoriales.html` |
| `/es/prensa/` | `templates/page-prensa.html` |
| `/es/derechos/` | `templates/page-derechos.html` |
| `/es/correspondencia/` | `templates/page-correspondencia.html` |
| `/es/multimedia/` | `templates/page-multimedia.html` |
| `/es/galeria/` | `templates/page-galeria.html` |
| `/es/eventos/slug` | `templates/single-event.html` |
| `/es/eventos/` | `templates/archive-event.html` |
| `/es/forma/poema-en-prosa` | `templates/taxonomy-form.html` |
| `/es/sitemap/` | `templates/page-sitemap.html` |

Son plantillas de bloque. No hay un theme clásico intermedio. `/es/blog/` es el listado de entradas, no un archivo de tipo `post`. `/es/eventos/` es el archivo del tipo `event`, no una página fija.

---

Todas las rutas usan trailing slash final.

---

## Regla final

Este árbol es el territorio oficial de la obra. WordPress no puede inventar rutas de lectura fuera de él. La excepción técnica es `/llms.txt`: texto plano, mapa curado para agentes, servido por el plugin (ADR 0024). No es una página, no lleva barra final y no entra en la cabecera. El lector nunca cae en un callejón sin salida. La obra siempre se recorre como una biblioteca viva.
