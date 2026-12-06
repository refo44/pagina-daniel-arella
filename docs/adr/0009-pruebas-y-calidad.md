# ADR 0009: Pruebas TDD; un merge no despliega

## Estado

Aceptada. La puerta de la pull request, mientras no exista `composer.json`, es Stylelint y Markdownlint → [0021](0021-tronco-e-integracion-continua.md)

## Fecha

2026-12-06

## Contexto

El theme y el plugin todavía no existen. Hace falta fijar cómo se prueban y qué hace la integración continua antes de elegir un hosting.

## Decisión

El código nuevo de theme y plugin empieza por una prueba que falla.

Hay dos suites:

- Unitaria, sin arrancar WordPress. Entra en la integración continua, junto con `php -l`, la auditoría de dependencias de Composer y Stylelint.
- WordPress en proceso (`wp-phpunit`), en el Compose efímero. Se corre en local. No entra en la integración continua.

La integración continua no despliega. Un merge a la rama principal tampoco. El workflow de publicación espera un ADR de hosting. Hasta entonces no se copia un pipeline de otro sitio.

El código y los mensajes de commit van en inglés. El copy del sitio va en el idioma de la pantalla.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Probar solo a mano en el navegador | No fija el contrato de plantillas ni del importador. |
| Publicar en cada merge | Publica trabajo a medias y exige un hosting que aún no está decidido. |

## Consecuencias

`composer test` y `npm run lint:css` son la puerta local y la de la pull request. `composer test:wp` es local.

## Referencias

- ADR 0008
- `18-css-architecture`
