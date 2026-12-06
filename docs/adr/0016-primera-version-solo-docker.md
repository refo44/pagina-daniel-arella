# ADR 0016: La primera versión vive solo en Docker local

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

`docs/21` pedía publicar la maqueta estática antes de abrir WordPress. No hay dominio ni hosting. La maqueta no se va a desplegar como sitio público en esta etapa.

## Decisión

La primera versión de WordPress se construye y se prueba solo en Docker local, en `127.0.0.1:8090`.

No se publica la maqueta. No se crea un workflow de deploy. No se elige hosting. Un merge no despliega. El corte a un dominio espera un ADR de hosting cuando el dominio exista.

La fase 2 de `docs/21` no bloquea este trabajo local. La maqueta sigue siendo el contrato visual dentro del repositorio, en `static/` una vez movida.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Esperar a desplegar la maqueta en GitHub Pages | No hay publicación pública prevista en esta etapa. |
| Elegir el hosting ahora | No hay dominio. |

## Consecuencias

Se puede implementar el theme, el plugin y la importación en local. Nada de este trabajo sale del equipo. La validación es contra `static/` y contra el sitio de Docker.

## Referencias

- ADR 0008
- ADR 0009
- `docs/21-orden-implementacion`
