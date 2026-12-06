# ADR 0011: Un plugin de terceros exige su propio ADR

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

El modelo editorial cabe en el núcleo de WordPress y en un plugin propio. Los constructores de páginas, los gestores de campos y las suites de SEO sustituyen decisiones que estos documentos ya tomaron.

## Decisión

El orden es: API del núcleo, código propio, plugin de terceros. Un plugin de terceros solo entra con un ADR que lo nombre, diga qué problema cierra y qué queda fuera.

Quedan fuera, salvo un ADR posterior que los justifique: Advanced Custom Fields, constructores de páginas y suites de SEO. El SEO de primera parte lo arma el plugin propio y lo imprime el theme.

Contact Form 7, el plugin de traducción y cualquier otro quedan sin aprobar hasta su ADR. El bloque de contacto debe poder mostrar un enlace de respaldo si el formulario no está.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Elegir la suite de SEO y el gestor de campos al empezar | Oculta el modelo y añade superficies que el autor no necesita. |
| Prohibir todo plugin de terceros | El formulario y los idiomas pueden necesitar uno, y eso se decide aparte. |

## Consecuencias

La lista de plugins aprobados empieza vacía. Cada alta es una decisión visible.

## Referencias

- ADR 0005
- `04-wordpress-content-model`
