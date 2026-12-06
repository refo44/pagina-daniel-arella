# ADR 0022: La búsqueda del archivo consulta la base de datos

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

La maqueta filtra en el navegador las filas y los filtros que ya están en `archivo/index.html`. Eso no consulta obras guardadas. En Full Site Editing la página Archivo es una Page: la consulta principal es esa página, no el corpus. Hace falta una consulta propia.

## Decisión

En WordPress la búsqueda editorial vive en `/archivo/?q={texto}`, con barra final en la ruta (ADR 0012, ADR 0017). No abre `/?s=` ni una ruta nueva.

El formulario hace GET. El bloque de listado de Archivo llama a una función del plugin. Esa función ejecuta `WP_Query` sobre lo publicado. No filtra el HTML ya impreso y no usa el parámetro `s` como implementación.

Entran `poem`, `essay`, `story` y `post`. No entran `book`, `workshop`, `event` ni páginas. Un libro se encuentra en `/book/`.

Una pieza coincide si cada palabra de `q` aparece, sin distinguir mayúsculas ni acentos, en el título o en el nombre de un término `topic` o `period` asignado. El contenido del cuerpo no basta para dar por encontrada una pieza que solo coincide por tema o periodo.

Sin `q`, el listado muestra ese corpus, no una búsqueda. Con `q` y cero coincidencias, el bloque imprime «No hay textos que coincidan con la búsqueda.», «Explorar archivo» (la misma ruta sin `q`) y «Volver».

`templates/search.html` sigue siendo el respaldo si alguien abre la búsqueda nativa. El formulario de Archivo no la usa.

El filtro de `assets/js/main.js` vale solo para la maqueta, que no tiene base de datos.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Reutilizar el filtro de la maqueta dentro del bloque | No ve obras que no estén ya en el HTML. |
| `/?s=` como búsqueda editorial | Sale de Archivo y no busca por nombre de tema o periodo. |
| Incluir libros en esa consulta | Archivo no absorbe Libros. |

## Consecuencias

Una prueba de WordPress publica un poema con tema y periodo, un libro, y un poema no publicado. `q` con el tema devuelve solo el poema publicado. `q` con el título también. Una cadena que no existe devuelve el estado vacío. La maqueta no se reescribe para simular esa consulta.

## Referencias

- ADR 0005
- ADR 0014
- ADR 0017
- `docs/03-arquitectura-editorial`
- `docs/04-wordpress-content-model`
- `docs/16-theme-file-structure`
