# ADR 0026: La meta de dominio se edita en Gutenberg

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

En la revista, un metabox clásico mostraba los campos en pantalla y Publicar no los enviaba: Gutenberg guarda por REST y un `add_meta_box` no entra en `meta` salvo un puente aparte. Camino del Dharma evitó ese puente y escribió los campos con el panel del editor de bloques. Daniel Arella tiene ediciones, fechas de evento y el documento SEO. Si el primer editor usa un metabox clásico, el mismo fallo aparece el primer día.

## Decisión

Los campos de dominio y los de SEO se registran con `show_in_rest`. Se editan en un panel del editor de bloques, que escribe con `editPost` del almacén `core/editor`. No hay `add_meta_box`. No hay un segundo formulario que haya que sincronizar a mano.

El título y el cuerpo siguen siendo los del editor de bloques. Un bloque de ajedrez vive en el contenido, no en un metabox.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Metabox clásico y un script que copie al REST | Dos sitios donde guardar, y uno se pierde al publicar. |
| Dejar la meta solo en WP-CLI | El autor no puede corregir una fecha ni una edición. |
| Un plugin de campos | ADR 0011. No está aprobado. |

## Consecuencias

La prueba de un campo guarda por REST y lo lee en la ficha. No basta con que el campo aparezca en el HTML del escritorio.

## Referencias

- ADR 0005
- ADR 0014
- `04-wordpress-content-model`
