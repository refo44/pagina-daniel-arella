# ADR 0024: `/llms.txt` es el mapa curado para agentes

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

Otros sitios de este autor publican `/llms.txt` para que un agente lea un mapa corto del sitio, no el sitemap entero. Daniel Arella todavía no tiene dominio ni WordPress. Cuando el plugin exista, el mapa tiene que salir de la obra publicada y hablar en español, sin copiar el catálogo de otro proyecto.

La convención es la de [llmstxt.org](https://llmstxt.org/): un texto en Markdown, en la raíz, con un título, un resumen y listas de enlaces.

## Decisión

`daniel-arella-core` responde `GET /llms.txt`. No es un archivo del theme, ni de `static/`, ni de la raíz del repositorio. No existe `llms-full.txt`.

La respuesta es `text/plain; charset=utf-8`. Publicar está activo si la opción no existe. Un administrador puede apagarlo; apagado, la ruta responde 404. El rewrite se registra en la activación y no en cada petición.

El cuerpo se arma en cada petición, solo con objetos publicados:

1. Un H1: Daniel Arella.
2. Una cita de una frase: la descripción del sitio, «Biblioteca viva de la obra de Daniel Arella: poemas, ensayos, libros, relatos y talleres.»
3. Secciones H2 con ítems `- [Título](URL absoluta): descripción`. La URL sale de la dirección del sitio, con barra final (ADR 0012). En local es `http://127.0.0.1:8090/...`. No se escriben `/es/` ni `/en/` (ADR 0017).
4. Entran las páginas fijas publicadas, los libros publicados y, agrupadas, las fichas publicadas de poema, ensayo, relato, artículo, taller y evento.
5. Una sección `## Optional` puede listar los índices (`/poem/`, `/book/`, `/essay/`, `/story/`, `/blog/`, `/talleres/`, `/eventos/`, `/archivo/`). Un agente puede omitirla.

No entran borradores, la búsqueda, el 404, los feeds, los archivos por fecha o por autor, ni los archivos de categoría, etiqueta, tema, periodo o forma. El mapa no es el sitemap.

Una prueba de WordPress publica un libro y deja otro en borrador: `/llms.txt` nombra el publicado, no nombra el borrador, y responde 404 cuando la opción está apagada.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Copiar el `llms.txt` de otro repositorio | El catálogo, el dominio y los tipos no son los de esta obra. |
| Un archivo estático en la raíz | Se desalinea en cuanto se publica una ficha. |
| Volcar el sitemap | Mete archivos, borradores y rutas que no explican la obra. |
| `llms-full.txt` con el texto completo | El mapa señala las fichas. No las sustituye. |
| Un texto editado a mano que reemplaza la generación | Hace falta una segunda fuente, y la obra nueva deja de aparecer. |

## Consecuencias

La ruta es técnica. No es una página de la obra y no entra en la cabecera. `15-arbol-urls-final` la nombra para que no se tome por una URL inventada.

## Referencias

- ADR 0012
- ADR 0016
- ADR 0017
- `04-wordpress-content-model`
- `15-arbol-urls-final`
- [llmstxt.org](https://llmstxt.org/)
