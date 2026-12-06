# ADR 0018: Ningún plugin de pago

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

El modelo de contenido pedía Akismet para filtrar el spam de los comentarios. Akismet es un plugin de pago. El sitio no va a depender de plugins de pago.

## Decisión

No se instala ningún plugin de pago. Akismet queda rechazado.

Los comentarios de libros y artículos siguen siendo los de WordPress. Todos quedan en espera de aprobación hasta que un administrador los publique. No hay un servicio externo de antispam.

Un plugin gratuito de terceros sigue exigiendo su propio ADR (ADR 0011). Esta decisión no abre esa puerta: solo cierra la de pago.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Akismet u otro antispam de pago | Es un plugin de pago. |
| Dejar los comentarios publicados al momento | Publica spam sin revisión. |

## Consecuencias

`docs/03` y `docs/04` ya no nombran Akismet. La moderación es la cola nativa de comentarios. Si más adelante hiciera falta un filtro, tiene que ser gratuito y tener un ADR propio.

## Referencias

- ADR 0011
- `docs/03-arquitectura-editorial`
- `docs/04-wordpress-content-model`
