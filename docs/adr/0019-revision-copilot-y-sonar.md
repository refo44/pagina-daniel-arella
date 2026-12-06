# ADR 0019: Revisión de Copilot y SonarQube Cloud

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

Los otros sitios reciben un comentario de Copilot en cada pull request y un análisis de SonarQube Cloud. Este repositorio ya tenía el proyecto `refo44_pagina-daniel-arella` con Automatic Analysis, sin alcance declarado y sin pedir la revisión de Copilot.

## Decisión

El ruleset de `main` pide la revisión de Copilot en cada pull request, también cuando hay un push nuevo. No revisa borradores. El comentario no aprueba ni bloquea el merge. Las instrucciones están en `.github/copilot-instructions.md`.

SonarQube Cloud sigue en Automatic Analysis. El alcance vive en `.sonarcloud.properties`, leído desde `main`. Hoy son `assets/css` y `assets/js`. Cuando exista `wordpress/`, el alcance pasa a ser solo el plugin y el theme. No se añade un scanner en la integración continua mientras Automatic Analysis esté encendido. La cobertura en 0.0 % no es una suite ausente y no bloquea el merge.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Scanner de Sonar en GitHub Actions | Duplica el análisis y pone el check en rojo. |
| Exigir el check de Sonar para mergear | Los otros sitios no lo usan como candado. |
| Dejar que Sonar analice todo el HTML | Mezcla la obra literaria con el código. |

## Consecuencias

Copilot comenta en español y no sustituye los ADR. El archivo `.sonarcloud.properties` se actualiza el día que nazca el theme, no antes.

## Referencias

- ADR 0009
- ADR 0016
- ADR 0018
- `.sonarcloud.properties`
- `.github/copilot-instructions.md`
