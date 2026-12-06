# ADR 0028: El aviso dice «Derechos reservados»

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

El pie de la maqueta nombra al autor y permite citar con atribución. Faltaba la fórmula que el autor quiere visible: «Derechos reservados». Si el theme la omite, o si cada página inventa otra, el aviso deja de ser uno solo.

## Decisión

En cada página pública el pie lleva esta línea, sin variar el texto:

© 2026 Daniel Arella. Derechos reservados. El contenido de este sitio (textos e imágenes) es propiedad del autor. Se permite citar fragmentos con atribución al autor.

El `head` de cada página incluye:

```html
<meta name="copyright" content="© 2026 Daniel Arella. Derechos reservados.">
```

La misma meta la imprime el theme. No se traduce en esta versión y no se sustituye por «all rights reserved».

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Dejar solo «propiedad del autor» | El autor pidió que el aviso diga «Derechos reservados». |
| Un aviso distinto por página | El pie es una sola pieza. |
| «All rights reserved» | Esta versión es en español (ADR 0017). |

## Consecuencias

`10-ui-copy-sheet` guarda la línea. El theme la imprime en el pie y en la meta. Una prueba del theme encuentra «Derechos reservados» en el pie y en `meta name="copyright"`.

## Referencias

- ADR 0017
- `10-ui-copy-sheet`
- `14-arquitectura-informacion-navegacion`
