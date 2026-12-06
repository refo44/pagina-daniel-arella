# ADR 0013: `/es/` y `/en/` sobre las mismas plantillas

## Estado

Aceptada. El destino bilingüe sigue vigente para una versión posterior. La primera versión no usa prefijo: [ADR 0017](0017-primera-version-espanol-sin-prefijo.md).

## Fecha

2026-12-06

## Contexto

El sitio es bilingüe. La maqueta inicial está en español y sin prefijo. Hace falta decidir cuándo aparece el prefijo y si las plantillas se duplican.

## Decisión

Hay un solo juego de plantillas. Un plugin de traducción, elegido en un ADR posterior, pone el prefijo y traduce los slugs de página y los slugs ya previstos: `talleres` / `workshops`, `eventos` / `events`, `tema` / `topic`, `periodo` / `period`, `forma` / `form`, y los slugs de páginas fijas de `15-arbol-urls-final`.

`poem`, `book`, `essay`, `story` y `blog` no se traducen.

No hay taxonomía de idioma. El español se importa primero y ya vive bajo `/es/`. El inglés llega cuando exista traducción, sobre las mismas plantillas. La maqueta puede seguir sin prefijo hasta el traslado a `static/`.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Un theme o unas plantillas por idioma | Duplica la presentación. |
| Publicar WordPress sin prefijo y mover el árbol después | Crea canónicos que luego hay que redirigir. |
| Dejar el segundo idioma como un botón inactivo | No cumple el árbol de URLs. |

## Consecuencias

La fase de paridad con la maqueta prueba `/es/`. `/en/` se prueba cuando haya piezas traducidas. El plugin concreto no queda elegido aquí.

## Referencias

- `15-arbol-urls-final`
- ADR 0011
- ADR 0012
