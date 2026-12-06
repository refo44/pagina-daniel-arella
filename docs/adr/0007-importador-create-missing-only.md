# ADR 0007: Importador distinto de fixtures; solo crea lo que falta

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

La maqueta contiene la obra publicada. También hará falta contenido de prueba para desarrollar. Si ambos pasan por el mismo comando, un ensayo real puede ser tratado como relleno, o un relleno puede publicarse.

## Decisión

Hay dos herramientas.

- El importador lee `migration/payload.json`, generado desde el `<main>` de la maqueta. Por defecto no escribe. Escribir exige `--apply`. Identifica cada objeto con una clave y un hash de origen. Si la clave ya existe, no la toca y no borra nada. No corre en la activación del plugin ni en cada request.
- Los fixtures son datos de desarrollo, marcados como tales, y no se cargan en un sitio público.

Después de que el autor edita una pieza, el hash deja de coincidir y una importación posterior no pisa ese cambio.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Reimportar y sobrescribir | Borra correcciones hechas en el editor. |
| Sembrar la obra con el comando de fixtures | Mezcla lo publicado con lo provisional. |

## Consecuencias

La primera carga crea. Las siguientes son idempotentes. Hace falta un procedimiento aparte, explícito, para corregir un objeto ya importado.

## Referencias

- ADR 0006
- `20-content-source-inventario`
