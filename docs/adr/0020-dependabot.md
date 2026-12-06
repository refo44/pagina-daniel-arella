# ADR 0020: Dependabot

## Estado

Aceptada. El ecosistema `github-actions` se añadió con el workflow de CI → [0021](0021-tronco-e-integracion-continua.md)

## Fecha

2026-12-06

## Contexto

El repositorio tiene un `package-lock.json` (Stylelint y las fuentes de la maqueta). Las alertas de vulnerabilidades ya estaban activas. Las correcciones automáticas de seguridad no. No hay Composer ni workflows propios todavía.

## Decisión

Dependabot abre pull requests. No las mergea.

- Versiones: `.github/dependabot.yml`, ecosistema `npm` en la raíz, cada semana, como máximo cinco pull requests abiertas.
- Seguridad: alertas de vulnerabilidades y correcciones automáticas activas. Esas pull requests salen cuando GitHub publica un aviso, sin esperar a la semana.
- Composer y GitHub Actions se añaden al archivo el día que existan `composer.json` o un workflow propio. Hasta entonces no se declaran.

Las ramas `dependabot/*` se aceptan. El merge sigue siendo una pull request hacia `main`, con cero aprobaciones obligatorias.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Merge automático | Un merge no está revisado y no despliega, pero tampoco debe entrar solo. |
| Declarar GitHub Actions ya | No hay un workflow propio. Dependabot marcaría el ecosistema como vacío. |

## Consecuencias

Las actualizaciones de npm llegan como pull request. Quien mergea es una persona. No hay deploy.

## Referencias

- ADR 0009
- ADR 0016
- `.github/dependabot.yml`
