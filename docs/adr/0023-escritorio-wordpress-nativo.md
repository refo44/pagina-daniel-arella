# ADR 0023: El escritorio sigue pudiendo crear entradas, categorías y etiquetas

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

La obra no es un blog: poema, libro, ensayo, relato, taller y evento tienen tipo propio, y el artículo es el `post` nativo (ADR 0005). Esa frontera se podía leer como un escritorio recortado: quitar Entradas, Categorías y Etiquetas, o impedir crear términos. WordPress deja de ser WordPress si el administrador no puede crear lo que el núcleo ya sabe crear.

## Decisión

El plugin no desregistra `post`, `page`, `category` ni `post_tag`. No oculta sus menús. No sustituye el editor de bloques por una pantalla propia.

Un administrador o un editor puede, desde wp-admin, sin código y sin otro plugin:

- crear, editar, programar y enviar a la papelera entradas y páginas;
- crear categorías y etiquetas, y asignarlas a entradas;
- crear términos de tema, periodo y forma, y asignarlos a los tipos que `04-wordpress-content-model` ya lista;
- subir archivos a la biblioteca de medios;
- moderar comentarios;
- crear usuarios con los roles que WordPress ya trae.

La obra no se aplana. Un poema sigue sin ser un post. Un libro sigue sin ser una página. Categoría y etiqueta clasifican solo el artículo (`post`). No se registran sobre `poem`, `book`, `essay`, `story`, `workshop` ni `event`. No sustituyen tema, periodo ni forma. Archivo no busca por ellas (ADR 0022).

Una taxonomía que no sea categoría, etiqueta, tema, periodo o forma se registra en el plugin y se escribe en `04-wordpress-content-model` antes de existir. El núcleo no trae una pantalla para inventar taxonomías, y no se instala un constructor para eso. Crear términos de una taxonomía ya registrada sí es parte del escritorio.

Las rutas públicas de categoría y etiqueta existen, con barra final: `/category/{slug}/` y `/tag/{slug}/` en esta versión (ADR 0017). Las sirven `templates/category.html` y `templates/tag.html`, y listan artículos. No entran en la cabecera (`14-arquitectura-informacion-navegacion`). Siguen fuera del sitio público las rutas de fecha, de autor y los feeds (`15-arbol-urls-final`).

Una prueba de WordPress crea una categoría, una etiqueta, un término de tema y una entrada publicada que los usa, y los vuelve a leer.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Quitar categorías y etiquetas y dejar solo tema, periodo y forma | El escritorio ya no puede clasificar un artículo como lo hace WordPress. |
| Un plugin para crear taxonomías en caliente | ADR 0011. No está aprobado. |
| Guardar poemas y libros como entradas con categorías | ADR 0005. La biblioteca dejaría de ser una biblioteca. |

## Consecuencias

El theme incluye las plantillas de categoría y de etiqueta. La cabecera no gana enlaces nuevos. El importador no crea categorías ni etiquetas de demostración.

## Referencias

- ADR 0005
- ADR 0011
- ADR 0014
- ADR 0017
- ADR 0022
- `03-arquitectura-editorial`
- `04-wordpress-content-model`
