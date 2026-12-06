# ADR 0012: Las URLs públicas llevan barra final

## Estado

Aceptada. La barra final sigue vigente. El párrafo que obliga a la raíz a redirigir a `/es/` queda sustituido, en la primera versión, por [ADR 0017](0017-primera-version-espanol-sin-prefijo.md).

## Fecha

2026-12-06

## Contexto

El árbol de URLs ya exige barra final. WordPress puede configurarse sin ella. Una diferencia parte los enlaces de la maqueta y los canónicos.

## Decisión

Toda URL pública de contenido termina en barra. Los enlaces del theme se construyen con `home_url()` y `get_permalink()`. La comprobación de una ruta pide esa URL con barra.

La raíz `/` solo redirige a `/es/` o muestra el selector de idioma. No sirve obra sin prefijo.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Quitar la barra para parecerse a otro proyecto | Contradice `15-arbol-urls-final`. |
| Servir la obra en la raíz y también bajo `/es/` | Duplica canónicos. |

## Consecuencias

El permalink de WordPress se configura con barra final antes de importar. Un enlace sin barra no se considera la URL de la obra.

## Referencias

- `15-arbol-urls-final`
- ADR 0006
- ADR 0013
