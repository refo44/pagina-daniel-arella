# ADR 0010: `theme.json` bloquea paleta y tipografía; el layout sigue en CSS

## Estado

Aceptada. La frase que desactiva la familia libre y deja la paleta inmutable queda sustituida por [ADR 0015](0015-estilos-paleta-y-fuentes-editables.md). El layout sigue en CSS. El color libre por bloque y el tamaño libre siguen desactivados.

## Fecha

2026-12-06

## Contexto

La identidad ya fija seis colores y dos familias. El CSS ITCSS ya fija ritmo, medida y componentes. El Site Editor puede pisar ambas cosas si el theme lo permite.

## Decisión

`theme.json` versión 3 es la fuente de la paleta, de Fraunces, de Source Sans 3 y de la medida de lectura. El color libre, el tamaño libre y la familia libre quedan desactivados. Global Styles permanece encendido para que esa paleta llegue al público como `--wp--preset--*`.

El layout, el BEM y los componentes permanecen en `assets/css/`, con la arquitectura de `18-css-architecture`. El CSS consume esas variables y no declara hex de marca. La hoja de bloques del núcleo no se encola en el frente.

Los woff2 siguen autohospedados. `theme.json` los declara en `fontFace`.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Dejar la paleta solo en `settings.css` | El Site Editor no podría ajustarla sin editar Git. |
| Mudar el layout a `theme.json` | Rehace la maqueta. |
| Encolar la hoja de bloques del núcleo en el frente | Compite con el BEM ya escrito. |

## Consecuencias

Cambiar un rol de color en Estilos se ve en el sitio porque el CSS apunta a la variable de preset. Cambiar la medida de un poema sigue siendo un cambio de CSS, revisado con Stylelint.

## Referencias

- `02-identidad-corporativa`
- `18-css-architecture`
- `16-theme-file-structure`
- ADR 0004
