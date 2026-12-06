# ADR 0006: Migración en cinco entregables

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

Activar un theme, importar HTML y publicar el sitio suelen tratarse como un solo paso. Son trabajos distintos y cada uno puede quedar a medias sin que el otro lo delate.

## Decisión

El paso de la maqueta a WordPress se cierra en cinco entregables independientes:

| Entregable | Qué demuestra |
| ---------- | ------------- |
| Contenido | La obra y las páginas existen en WordPress, con su texto. |
| Presentación | Las plantillas y el CSS reproducen la maqueta. |
| Rutas | Cada URL de `15-arbol-urls-final` responde en HTTP, con barra final. |
| Comportamiento | Menú, formulario, comentarios y compartir funcionan. |
| Operaciones | El entorno local, las pruebas y el procedimiento de publicación están escritos. |

Una plantilla no crea una Page ni un poema. Copiar el theme al servidor no importa el contenido. El éxito de un despliegue de archivos no cierra la migración.

El extractor lee el `<main>` de cada HTML. Cabecera, pie y navegación no entran al contenido.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Dar por migrado el sitio cuando el theme activa | Las rutas pueden existir vacías. |
| Pegar la página completa, cabecera incluida, en el contenido | Duplica la navegación en cuanto el theme pinta la suya. |

## Consecuencias

La comprobación de una ruta es una petición HTTP a la URL canónica. `get_permalink()` no basta.

## Referencias

- ADR 0001
- ADR 0007
- `15-arbol-urls-final`
- `21-orden-implementacion`
