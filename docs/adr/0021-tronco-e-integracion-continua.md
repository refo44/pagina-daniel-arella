# ADR 0021: Tronco único e integración continua

## Estado

Aceptada. Ampliada el 2026-12-06: la puerta obligatoria es `Stylelint` y `Markdownlint` (`npm run lint:md`). El resto de esta decisión no cambia.

## Fecha

2026-12-06

## Contexto

`main` ya exige pull request. Faltaba la integración continua y dejar escrito que el desarrollo es de tronco único. ADR 0009 pide Stylelint y `composer test` en cada pull request. El theme y el plugin todavía no existen, así que no hay `composer.json` ni suite unitaria.

## Decisión

`main` es el único tronco. No hay `develop` ni ramas de release de larga vida. Cada cambio entra por una rama corta y una pull request contra `main`. Al mergear, GitHub borra la rama de la pull request.

La integración continua es `.github/workflows/ci.yml`. Corre en cada pull request hacia `main` y en cada push a `main`. No despliega y no usa secretos.

Hoy la puerta obligatoria es el check `Stylelint` (Node 22, desde `.nvmrc`, `npm ci` y `npm run lint:css`). Sin ese check en verde la pull request no se mergea. La rama no tiene que estar al día con `main` para poder mergearse.

`composer test` entra en el mismo workflow el día que exista `composer.json`, y ese check pasa a ser obligatorio. `composer test:wp` sigue siendo local (ADR 0009). No se añade un scanner de Sonar.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Exigir `composer test` ya | No hay `composer.json`. El check no correría y `main` quedaría cerrado. |
| Un job verde que no prueba nada | Oculta que la suite unitaria todavía no existe. |
| Publicar al mergear | ADR 0016. No hay hosting. |

## Consecuencias

Una pull request contra `main` espera a Stylelint. Dependabot también, incluidas las de GitHub Actions. Quien mergea es una persona.

## Referencias

- ADR 0009
- ADR 0016
- ADR 0020
- `.github/workflows/ci.yml`
