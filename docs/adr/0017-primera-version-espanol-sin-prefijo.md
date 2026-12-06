# ADR 0017: La primera versión es solo español y no lleva prefijo

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

`docs/15`, ADR 0012 y ADR 0013 fijan el árbol bilingüe: la raíz redirige y la obra vive bajo `/es/` y `/en/`. La maqueta no tiene prefijo. No hay plugin de traducción aprobado. La primera versión no necesita el prefijo.

## Decisión

La primera versión es solo español. Las URLs públicas son las de la maqueta, con barra final:

- `/`
- `/poem/`, `/poem/{slug}/`
- `/book/`, `/essay/`, `/story/`, `/talleres/`, `/eventos/`, `/blog/`
- `/archivo/`, `/sobre-el-autor/`, `/contacto/` y el resto de páginas fijas
- `/tema/{slug}/`, `/periodo/{slug}/`, `/forma/{slug}/`

La raíz sirve el inicio en español. No redirige. No existe `/es/` ni `/en/` en esta versión. No se instala un plugin de traducción.

La barra final de ADR 0012 se mantiene. El árbol `/es/` y `/en/` de `docs/15` y de ADR 0013 queda como destino de una versión posterior, cuando un ADR elija el plugin de traducción. Hasta entonces, WordPress no publica esas rutas.

Queda sustituido, para esta versión, el párrafo de ADR 0012 que obliga a la raíz a redirigir, y el párrafo de ADR 0013 que importa el español bajo `/es/`.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Publicar ya bajo `/es/` | Exige un plugin de traducción que no está elegido. |
| Servir el mismo contenido en la raíz y bajo `/es/` | Duplica canónicos. |

## Consecuencias

Las pruebas HTTP usan las rutas de la maqueta (`/poem/`, `/contacto/`), no `/es/poem/`. Las plantillas no se duplican por idioma. Cuando llegue el inglés, se reabre ADR 0013. No se reabre en esta implementación.

## Referencias

- ADR 0012
- ADR 0013
- `docs/15-arbol-urls-final`
- `docs/17-static-file-structure`
