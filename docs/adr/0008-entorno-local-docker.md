# ADR 0008: WordPress local solo con Docker Compose

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

El theme y el plugin necesitan un WordPress real para probar plantillas y rutas. Ese entorno no debe depender de la máquina de una persona ni desplegarse junto al sitio.

## Decisión

El WordPress local es Docker Compose, en `docker-compose.yml` de la raíz. La imagen de WordPress sigue la línea 7.1 con PHP 8.3. El theme y el plugin se montan desde `wordpress/wp-content/`. Compose no se despliega. No se usa wp-env.

Las pruebas que arrancan WordPress corren en un proyecto Compose efímero y lo destruyen al terminar.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| MAMP, Local u otro instalador de escritorio | Ata las pruebas a una máquina. |
| wp-env | Otro contrato de entorno, distinto del que ya usan los sitios de referencia. |
| Versionar el núcleo de WordPress | El repo dejaría de ser solo código propio. |

## Consecuencias

Quien clone el repo levanta el sitio con Compose después de copiar el ejemplo de entorno. El núcleo llega por la imagen, no por git.

## Referencias

- ADR 0003
- ADR 0009
