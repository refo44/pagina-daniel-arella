# ADR 0002: WordPress adapta la maqueta y no la rediseña

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

Cambiar de motor invita a cambiar de interfaz. La identidad, el ritmo y la navegación ya están cerrados.

## Decisión

WordPress sustituye el motor de contenido y la administración. No rediseña el sitio. Las clases de la maqueta se conservan.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Rehacer el CSS con los estilos de `theme.json` | Pierde el ritmo editorial ya escrito en ITCSS. |
| Un frontend aparte (Next.js u otro) | Duplica el render y aparta al autor del editor de WordPress. |

## Consecuencias

Una mejora visual durante la migración actualiza primero la maqueta, o se documenta como corrección de accesibilidad. No se introduce una interfaz nueva en el theme.

## Referencias

- ADR 0001
- `02-identidad-corporativa`
- `18-css-architecture`
