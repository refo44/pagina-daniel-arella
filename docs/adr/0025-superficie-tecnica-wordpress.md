# ADR 0025: Superficie técnica de WordPress

## Estado

Aceptada

## Fecha

2026-12-06

## Contexto

Camino del Dharma y la revista fijaron, cada uno por su cuenta, cómo se comporta WordPress alrededor del contenido: feeds, sitemap, contenido de instalación, analítica y la señal de aplicación instalable. Daniel Arella no tiene dominio (ADR 0016). Esas piezas igual tienen que quedar decididas antes de escribir el plugin, para no heredar el escritorio de demostración ni abrir rutas que `15-arbol-urls-final` no publica.

## Decisión

1. **Feeds.** `/feed`, sus alias (`/feed/rss2`, `/feed/atom`, `/?feed=rss2`) y los feeds de comentarios y de autor responden 404. El `head` no anuncia RSS ni Atom. No hay redirección al blog.
2. **Sitemap.** La única lista para buscadores es la nativa, `/wp-sitemap.xml`. No se mantiene un `sitemap.xml` a mano ni se instala un plugin de sitemaps. `robots.txt` la declara con la dirección del sitio. Quedan fuera la búsqueda, el 404, los feeds, los archivos por fecha y por autor, y `/llms.txt`. Categorías, etiquetas, tema, periodo y forma sí entran: son archivos públicos (ADR 0023).
3. **Instalación.** Al activar el plugin se retiran, si siguen siendo las de fábrica, la entrada «Hello world», la página «Sample Page» y el comentario de ejemplo. El importador no los vuelve a crear. No se siembran obras de demostración.
4. **Analítica.** No hay Google Analytics, Tag Manager, Matomo ni otra analítica con cookies. No hay banner de consentimiento. No se añade uno «por si acaso».
5. **Aplicación instalable.** El theme no enlaza `site.webmanifest`, no registra un service worker y no ofrece instalar el sitio. Los favicon se conservan. El manifiesto de la maqueta estática no pasa al theme: `display: standalone` pide al navegador tratar el sitio como aplicación.
6. **Cabeceras en local.** El Apache de Docker envía `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin` y una `Permissions-Policy` que cierra cámara, micrófono y geolocalización. HSTS y una CSP estricta esperan a un sitio con HTTPS. No hay hosting donde fijarlas ahora (ADR 0016).

## Alternativas consideradas

| Alternativa | Motivo de descarte |
| ----------- | ------------------ |
| Dejar los feeds en 200 con `noindex` | La ruta sigue existiendo y el núcleo la anuncia. |
| Un sitemap escrito a mano | Se desactualiza al publicar desde el escritorio. |
| Conservar el contenido de ejemplo de WordPress | Se confunde con la obra. |
| Copiar el aviso de privacidad o el formulario de otro repositorio | Este sitio no tiene esa página ni ese formulario. El contacto sigue en `mailto`. |
| HSTS en Docker | No hay HTTPS ni dominio. |

## Consecuencias

Una prueba pide 404 a `/feed/` y a `/?feed=rss2`, comprueba que el `head` no tiene `rel=alternate` de feed, y comprueba que `/wp-sitemap.xml` no lista un borrador. Otra prueba comprueba que la entrada y la página de fábrica no siguen publicadas después de activar.

## Referencias

- ADR 0016
- ADR 0023
- ADR 0024
- `15-arbol-urls-final`
