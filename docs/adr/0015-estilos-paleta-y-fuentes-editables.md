# ADR 0015: El administrador puede cambiar la paleta y las fuentes en Estilos

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

ADR 0010 dejó la paleta y las familias como valores de fábrica y desactivó el color libre, el tamaño libre y la familia libre. Full Site Editing, en este sitio, tiene que permitir que un administrador cambie los colores de la paleta y las fuentes desde Apariencia → Editor → Estilos, sin un despliegue y sin editar CSS.

## Decisión

Los valores de fábrica siguen siendo los de `02-identidad-corporativa`: Tinta, Pergamino, Terracota, Siena, Castaño y Blanco; Fraunces para la obra y Source Sans 3 para la interfaz. Esos son el punto de partida de `theme.json`, no un candado.

En Estilos, un administrador puede:

1. Cambiar el valor de cada color de la paleta. El sitio público usa `var(--wp--preset--color--*)`. Un cambio de Tinta se ve en la cabecera sin tocar Git.
2. Cambiar la familia del texto, de los títulos y de los enlaces.
3. Añadir o sustituir una familia desde la biblioteca de fuentes de WordPress. Esa biblioteca permanece activa. No se registra un filtro que ponga `fontLibraryEnabled` en false.

Siguen desactivados:

- El color libre por bloque (`settings.color.custom`: false). Un párrafo no puede llevar un color fuera de la paleta.
- El tamaño de fuente libre. La escala tipográfica no se rompe desde el editor.
- El espaciado libre y los bloques de animación en la lectura.

El CSS del theme no escribe el hex de marca ni un `font-family` literal en los roles que Estilos gobierna. Si lo hiciera, el cambio del administrador no llegaría al público. La medida, el ritmo y el BEM siguen en el CSS (ADR 0010).

Solo quien tiene `edit_theme_options` puede guardar esos estilos. El autor, si no es administrador, no cambia la paleta ni las fuentes del sitio.

Queda sustituida la frase de ADR 0010 que desactiva la familia libre y trata la paleta como inmutable. No queda sustituido el resto: layout en CSS, Global Styles encendido, hoja de bloques del núcleo fuera del frente.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Dejar paleta y fuentes solo en Git | El administrador no puede cambiarlas desde el Site Editor. |
| Abrir el color libre en cada bloque | Cualquier párrafo puede salirse de la paleta y romper el contraste. |
| Abrir el tamaño libre | Rompe la escala de lectura. |
| Cambiar colores editando `settings.css` en el servidor | Contradice el despliegue: el estilo vivo vive en Estilos, no en un archivo pisado a mano. |

## Consecuencias

La prueba de esta decisión es visual y de datos: en el sitio local, el administrador cambia el valor de Tinta y la familia del texto en Estilos, recarga el frente y ve ambos cambios. Una prueba automática comprueba que el CSS del theme no contiene los hex de la paleta ni `font-family: Fraunces` como valor fijo de un rol. Los hex de fábrica viven en `theme.json`.

## Referencias

- ADR 0010
- ADR 0014
- `02-identidad-corporativa`
- `16-theme-file-structure`
