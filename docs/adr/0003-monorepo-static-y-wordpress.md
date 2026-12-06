# ADR 0003: Monorepo con `static/` y `wordpress/`

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

Hoy la maqueta ocupa la raíz del repositorio. Al añadir WordPress, mezclar el HTML público con el theme vuelve ambiguo qué se despliega.

## Decisión

El repositorio sigue siendo uno. Cuando empiece la integración WordPress, el árbol de `17-static-file-structure` se mueve a `static/` y deja de ser la raíz del sitio. El theme y el plugin viven solo en:

```text
wordpress/wp-content/themes/daniel-arella/
wordpress/wp-content/plugins/daniel-arella-core/
```

WordPress core no se versiona. `docs/`, `tests/`, `tools/` y `migration/` permanecen en la raíz y no se despliegan. `content-source/` sigue siendo local.

Hasta ese traslado, la maqueta permanece donde está.

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Dejar el HTML en la raíz junto a `wordpress/` | Confunde la raíz del sitio con la raíz del repo. |
| Extraer el theme a otro repositorio | Parte la documentación y la maqueta de referencia. |

## Consecuencias

GitHub Pages, si se usa, publica `static/`. El document root de WordPress no recibe un zip de la maqueta.

## Referencias

- ADR 0001
- `17-static-file-structure`
- `21-orden-implementacion`
