# ADR 0004: Block theme desde el inicio, sin theme clásico intermedio

## Estado

Aceptada. El punto que encierra cada vista en un solo bloque `view` queda sustituido por [ADR 0014](0014-full-site-editing.md). El resto sigue vigente.

## Fecha

2026-12-06

## Contexto

`16-theme-file-structure` describía un theme clásico (`single-poem.php`, `header.php`). No existe ese theme. La maqueta es HTML. Los dos sitios de referencia ya resolvieron la presentación como block theme: plantillas HTML que llaman a bloques, y el markup en PHP.

## Decisión

El theme `daniel-arella` se escribe directamente como block theme.

- Existen `theme.json`, `templates/index.html`, `templates/*.html` y `parts/*.html`.
- No se crean `front-page.php`, `single-*.php`, `archive-*.php`, `page-*.php`, `home.php`, `header.php` ni `footer.php`.
- `parts/header.html` y `parts/footer.html` llaman a un bloque propio que imprime el markup de la maqueta. El bloque Navigation del núcleo no sustituye la cabecera.
- El cuerpo de cada vista es un bloque dinámico que imprime un parcial en `template-parts/`.
- `comments.php` permanece solo como plantilla de comentarios de libros y artículos.
- El enlace «Saltar al contenido» es el de la maqueta. Se retira el skip link que añade el canvas de bloques.
- Los parciales de obra se protegen de `wptexturize` para que rayas, puntos suspensivos y notación no cambien.

`16-theme-file-structure` versión 2.0 es el inventario de esos archivos.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Theme clásico y, más adelante, conversión a bloques | Construye dos jerarquías para un sitio que todavía no tiene theme. |
| Markup entero en bloques de núcleo, sin parciales PHP | Pierde las clases BEM de la maqueta y rediseña la lectura. |
| Conservar plantillas PHP gemelas de forma permanente | Mantiene dos formas de servir la misma URL. |

## Consecuencias

El Site Editor abre sobre plantillas y partes. El cuerpo de un poema no se reconstruye como árbol de bloques de núcleo. Los bloques de ajedrez sí viven en el editor, dentro del ensayo o del artículo (`04-wordpress-content-model` §7).

## Referencias

- `16-theme-file-structure`
- ADR 0002
- ADR 0005
