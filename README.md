# Daniel Arella — Sitio editorial

Sitio estático de la obra de Daniel Arella: poemas, ensayos, libros, relatos y talleres.

## Estructura

- **`static/`** — Maqueta estática de referencia (HTML, `assets/`, `parts/`). No se despliega (ADR 0016).
- **`wordpress/wp-content/themes/daniel-arella/`** — Theme de bloques (Full Site Editing). Solo presentación.
- **`wordpress/wp-content/plugins/daniel-arella-core/`** — Plugin de dominio: tipos, taxonomías, campos, importación, SEO y `llms.txt`.
- **`migration/`** — Carga extraída de la maqueta para el importador.
- **`tools/`**, **`tests/`** — Herramientas y pruebas.
- **`docs/`** — Documentación del proyecto (no se sirve como sitio).
- **`content-source/`** — Material de referencia local (no se versiona).

## Banco local de WordPress

Solo local: no hay dominio ni hosting (ADR 0016).

```bash
cp .env.example .env        # valores locales
docker compose up -d        # http://127.0.0.1:8090
docker compose run --rm wpcli wp <comando>
```

## Pruebas y lint

```bash
npm ci
npm run lint:css
npm run lint:md
tools/composer.sh install
tools/composer.sh test      # php -l, PHPCS, audit, unit
tools/composer.sh test:wp   # wp-phpunit en Docker efímero (no en CI)
```

`tools/composer.sh` ejecuta Composer en Docker cuando no hay PHP local.

## Maqueta estática

```bash
npm run serve    # Sirve static/ en http://localhost:5550
```

## Licencia

El **código fuente** de este proyecto está disponible bajo [MIT License](https://opensource.org/licenses/MIT).

El **contenido** del sitio (textos e imágenes) es propiedad de Daniel Arella. Derechos reservados. Se permite citar fragmentos con atribución al autor.

## Créditos

Sitio creado por [Rafael Figueredo Oropeza](https://www.linkedin.com/in/rafaelfigueredo/) · <refo44@gmail.com> · [@ref8chan](https://www.instagram.com/ref8chan/).
