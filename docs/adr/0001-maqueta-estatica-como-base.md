# ADR 0001: La maqueta estática es el contrato visual

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

La maqueta HTML ya recorre la obra: pantallas, copy, navegación y CSS. Hace falta un criterio para saber qué manda cuando el sitio pase a WordPress.

## Decisión

La maqueta estática es el primer sitio real y el contrato visual. WordPress la adapta. El contenido de ejemplo no sustituye la prosa publicada en esa maqueta.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Tratar el HTML como un prototipo desechable | Obligaría a rediseñar lo que ya está validado. |
| Diseñar de nuevo dentro del Site Editor | El editor ensambla. No inventa la obra. |

## Consecuencias

Cada pantalla de WordPress se compara con su HTML. Una diferencia visual se corrige hacia la maqueta, salvo un ajuste de accesibilidad ya previsto en `23-estandares-accesibilidad`.

## Referencias

- `17-static-file-structure`
- `21-orden-implementacion`
