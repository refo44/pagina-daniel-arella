# ADR 0027: La galería usa el lightbox de WordPress

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

La maqueta pagina la galería con `assets/js/gallery.js` y no abre la imagen. WordPress, desde la versión 6.4, amplía una imagen del bloque Galería o del bloque Imagen al hacer clic. Camino del Dharma adoptó ese visor y no escribió otro. Un visor propio repetiría un script que el theme de este sitio no tiene previsto: el JavaScript del theme es navegación, formularios y accesibilidad.

## Decisión

En WordPress la galería es el bloque Galería del núcleo, con el lightbox nativo. El theme no porta `gallery.js` ni añade un visor. La imagen ampliada es la de la biblioteca. La miniatura del listado no tiene que ser el archivo original.

La galería sigue siendo una página fija, sin ficha por imagen. No se crea una taxonomía de álbumes ni una ruta `/galeria/{slug}/`.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Portar `gallery.js` | Paginación de la maqueta, no el visor, y el theme no prevé ese script. |
| Un lightbox escrito en el theme | WordPress ya lo trae. |
| Álbumes con su propia URL | No están en el árbol de este sitio. |

## Consecuencias

La página Galería se edita en el escritorio. Una prueba del theme no encuentra `gallery.js` en la cola de scripts.

## Referencias

- ADR 0014
- `19-assets-strategy`
- `03-arquitectura-editorial`
