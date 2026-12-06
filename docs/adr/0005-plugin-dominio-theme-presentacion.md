# ADR 0005: El plugin posee el dominio; el theme presenta

## Estado

Aceptada. Categorías y etiquetas nativas siguen disponibles para el artículo → [0023](0023-escritorio-wordpress-nativo.md)

## Fecha

2026-12-06

## Contexto

Si el theme registra poemas, libros y talleres, cambiar de presentación se lleva el modelo. El modelo ya está definido aparte del CSS.

## Decisión

`daniel-arella-core` registra los tipos, las taxonomías, la meta, las relaciones, las reescrituras y el documento SEO. El theme los muestra. Si el plugin está inactivo, los bloques de presentación devuelven cadena vacía y no interrumpen el sitio.

El blog es el tipo nativo `post`, con permalink bajo `/blog/`. El evento es un tipo propio porque tiene fecha, lugar y un archivo en `/eventos/` que no debe ser una Page.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Registrar los tipos en el theme | Ata el corpus a una capa de presentación. |
| Guardar poemas y ensayos como `post` con categorías | Convierte la biblioteca en un blog. |

## Consecuencias

Desactivar el theme no borra la obra. Desactivar el plugin deja las plantillas sin datos de dominio. Los campos y las claves están en `04-wordpress-content-model`.

## Referencias

- `03-arquitectura-editorial`
- `04-wordpress-content-model`
- ADR 0004
