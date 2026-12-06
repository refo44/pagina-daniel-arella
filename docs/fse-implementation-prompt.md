# Agent prompt — Full Site Editing

Paste this file as the task in Claude Code. If a line here disagrees with an accepted ADR, the ADR wins.

---

You are implementing Fase 3 of /Users/rafaelfigueredo/Documents/pagina-daniel-arella.

The public site is a full WordPress block theme (Full Site Editing) from the first file of the theme. There is no classic PHP theme, no classic phase, and no PHP template twin. WordPress renders the public site. The Site Editor is the official surface for templates, parts, and styles.

An administrator must be able to change the palette colors and the fonts from Appearance → Editor → Styles. The six Tierra viva colors, Fraunces, and Source Sans 3 are the factory values, not a lock. See ADR 0015.

Do not redesign. Do not copy slugs, CPTs, hosts, deploy workflows, or domain models from demo-caminodeldharma or revistalogos. Those repos are precedents for engineering shape only. This repo’s docs and accepted ADRs are the spec.

This run is local only (ADR 0016). There is no domain and no hosting. Do not deploy the static mock and do not add a deploy workflow. The site runs at 127.0.0.1:8090.

`main` is the only long-lived branch (ADR 0021). Open a short-lived branch and a pull request into `main`. `.github/workflows/ci.yml` must pass. The required checks are `Stylelint` and `Markdownlint`. When you add `composer.json`, add `composer test` to that same workflow and to the required checks. Do not add `composer test:wp` to CI. Do not create a `develop` branch.

This run is Spanish only, with no language prefix (ADR 0017). Public URLs match the mock: `/`, `/poem/`, `/book/`, `/contacto/`, and the rest, with a trailing slash. The root serves the Spanish home. Do not publish `/es/` or `/en/`. Do not install a translation plugin.

Do not commit, push, merge, tag, or deploy unless the owner asks in this chat. Copilot reviews pull requests and SonarQube Cloud uses Automatic Analysis (ADR 0019). Do not add `sonar-project.properties` or a Sonar scanner in CI. When `wordpress/` exists, set `sonar.sources` in `.sonarcloud.properties` to the plugin and the theme only. Do not install a paid plugin. Akismet is rejected (ADR 0018). Do not install a third-party plugin. Contact Form 7, Polylang, and any SEO or fields plugin are not approved. If a step needs a free plugin, stop and write a proposed ADR. Do not activate it. Comments on books and articles stay in the native moderation queue.

## Read before writing code

Read these, in order, and follow them. Do not invent screens, entities, routes, or copy.

1. docs/adr/README.md and every accepted ADR, especially 0001, 0002, 0003, 0004, 0005, 0010, 0012, 0014, 0015, 0016, 0017, 0018, 0019, 0020, 0021, 0022, 0023, 0024, 0025, 0026, 0027, 0028. Do not auto-merge Dependabot. Add Composer to `.github/dependabot.yml` only when `composer.json` exists.
2. docs/16-theme-file-structure.md. This is the file tree.
3. docs/15-arbol-urls-final.md. If a URL is not here, it does not exist.
4. docs/04-wordpress-content-model.md and docs/03-arquitectura-editorial.md.
5. docs/02-identidad-corporativa.md, docs/17-static-file-structure.md, docs/18-css-architecture.md, docs/14-arquitectura-informacion-navegacion.md, docs/21-orden-implementacion.md, docs/23-estandares-accesibilidad.md, docs/10-ui-copy-sheet.md.

The HTML at the repo root is the visual contract until it moves to static/. Compare rendered WordPress to that HTML. Do not restyle from memory.

## What “full FSE” means here

ADR 0014 and ADR 0015 bind every session.

- theme.json plus templates/index.html exist, and wp_is_block_theme() is true.
- Every public URL is served by templates/*.html. Header and footer are parts/*.html.
- These files must never exist: front-page.php, index.php, home.php, header.php, footer.php, page.php, page-*.php, single.php, single-*.php, archive.php, archive-*.php, search.php, 404.php, taxonomy-*.php. comments.php is allowed only as the comments template for books and articles.
- A test fails if any forbidden view file appears.
- The Site Editor can see the structure of each template. A template does not delegate the whole page to one opaque view block.
- Fixed pages place core/post-content (the imported main). A single places post-title, post-content, and the blocks of that work (editions, share, workshop or event meta, comments on book and article only). An archive places that type’s listing block, which prints the mock’s cards.
- templates/index.html is the only generic core query. It serves no editorial route.
- PHP is allowed only inside a block render_callback, to keep the mock’s BEM where core cannot emit it (header, footer, cards, editions, contact fallback). A block with no data returns an empty string and does not fatal.
- Do not replace the header with core/navigation. The header block prints site-header__* from the current header markup, including both link lists and the menu button.
- Remove the core block-template skip link. The mock’s “Saltar al contenido” is the only one.
- Shield poem, essay, story, and article block output from wptexturize so dashes, ellipses, and chess notation survive.
- Customizer is not used. edit_theme_options stays with the administrator. No second theme. No Next.js. No headless.
- WordPress admin stays WordPress (ADR 0023). Do not unregister `post`, `page`, `category`, or `post_tag`. Do not hide Posts, Pages, Categories, Tags, Media, or Comments. An administrator or editor can create posts, pages, categories, tags, users, and terms of topic, period, and form. A taxonomy other than those is registered in the plugin and written into docs/04 before it exists. Do not install a taxonomy builder.
- Styles → Colors can replace each of the six palette slots. Styles → Typography can change the family for text, headings, and links. The Font Library stays enabled. A block cannot pick a color outside the palette. Font size stays on the scale. Layout and spacing stay in CSS.

A template does not create a Page, a poem, or any other record. get_permalink() is not proof. Proof is an HTTP GET of the canonical URL with a trailing slash.

## Repository shape

Today the mock lives at the repo root. ADR 0003: when this work starts, move that tree to static/ and keep it as the visual oracle. Do not delete it. WordPress core is not vendored.

Create only:

```text
wordpress/wp-content/themes/daniel-arella/
wordpress/wp-content/plugins/daniel-arella-core/
migration/payload.json
tools/
tests/Unit/  tests/WordPress/  tests/Support/
docker-compose.yml
docker-compose.wp-tests.yml
composer.json
phpunit.xml.dist
phpunit-wp.xml.dist
phpcs.xml.dist
.env.example
```

docs/, tests/, tools/, and migration/ are not deployed. content-source/ stays local and is never linked. Do not deploy a zip of static/ onto a WordPress document root.

Local WordPress is Docker Compose only (ADR 0008): wordpress:7.1-php8.3-apache, MariaDB 11.8, WP-CLI wordpress:cli-2.12-php8.3. Bind-mount the theme and the plugin. Mount migration/ read-only. Publish the site on 127.0.0.1:8090 so it does not collide with other local WordPress projects. Put the port in .env.example. Compose is not deployed. Do not use wp-env.

Theme text domain: daniel-arella. Plugin prefix: da_core / DA_CORE_. WordPress Coding Standards reject 3-letter prefixes. Block namespace: danielarella. Code, test names, and commit messages in English. Visible copy stays the Spanish of the mock and docs/10. Do not rewrite the author’s prose.

## Domain (plugin only)

Register these in daniel-arella-core. The theme registers none of them.

CPTs, all public, show_in_rest, has_archive, with_front false:

- poem, rewrite poem
- book, rewrite book
- essay, rewrite essay
- story, rewrite story
- workshop, rewrite talleres
- event, rewrite eventos

post is the native post, permalink /blog/%postname%/. It is only for articles. A poem is never a post. A book is never a page.

Pages, not CPTs: inicio, archivo, sobre-el-autor, correspondencia, contacto, servicios-editoriales, prensa, derechos, multimedia, galeria, sitemap. Multimedia and galeria have no per-item singles. Audio and video are external URLs or embeds stored in the page, never files on the server. There is no Page with slug eventos and no Page whose body is the blog index. /eventos/ is the event archive. /blog/ is the posts page.

Taxonomies topic, period, and form, hierarchical, on poem, book, essay, story, post, and workshop. Not on event. Public slugs: tema, periodo, forma. Native category and post_tag stay registered on post only (ADR 0023). Not on poem, book, essay, story, workshop, or event. No language taxonomy. No edition CPT. Book editions are the repeatable book_editions group on the book. Relations to book are optional post IDs: poem_book, essay_book, story_book, workshop_book, event_book.

Event fields: event_start_date, event_end_date, event_place, event_role, event_program. Start date sorts upcoming before past. Share on books and articles always. Share on workshops and events only while the start date keeps them upcoming.

Comments only on book and post. Every comment stays held for approval. Do not install Akismet or any paid plugin (ADR 0018). Thumbnail required on book and workshop. Thumbnail optional on poem, essay, story, and event.

Spanish public URLs match the mock, with a trailing slash (ADR 0012, ADR 0017): `/`, `/poem/{slug}/`, `/book/`, `/talleres/`, `/eventos/`, `/blog/`, `/tema/{slug}/`, `/contacto/`, and the other fixed pages. The root serves the Spanish home. It does not redirect. Do not create `/es/` or `/en/`. Do not install a translation plugin.

Identity meta for imported objects: `_da_source_key` and `_da_source_hash`. Create-missing-only. Dry-run by default. Writes require an explicit apply flag. Never delete. Never overwrite an object whose key already exists. The importer does not run on activation or on a front request.

SEO is first-party. The plugin builds the document. The theme prints it on wp_head and removes core title, canonical, and robots so they are not doubled. No SEO plugin.

`/llms.txt` is served by the plugin on each request as `text/plain; charset=utf-8` (ADR 0024). It is not a theme template, not a file in static/, and not llms-full.txt. Follow llmstxt.org: H1 “Daniel Arella”, a one-sentence blockquote using the site description, then H2 sections of `- [Title](absolute URL): description`. URLs come from the site address, with a trailing slash, and without `/es/` or `/en/`. Include published fixed pages, published books, and published poem, essay, story, article, workshop, and event singles. An Optional section may list the indexes. Exclude drafts, search, 404, feeds, date archives, author archives, and category, tag, topic, period, and form archives. Publishing is on when the option is absent. An administrator can turn it off, and off answers 404. Flush the rewrite on activation only.

## theme.json and CSS

theme.json version 3. Factory values only. An administrator must be able to change them in Appearance → Editor → Styles (ADR 0015).

Palette, custom colors off, default palette off. These are the initial values, and Styles → Colors can replace each one:

- tinta #0d1303
- pergamino #f3e0cc
- terracota #974319
- siena #802e0e
- castano #472015
- blanco #ffffff

Font families: Fraunces and Source Sans 3, via fontFace, woff2 copied from the mock into the theme’s assets/fonts. These are the factory families. Styles → Typography must be able to change the family for body, headings, and links. Leave the WordPress Font Library enabled. Do not set fontLibraryEnabled to false. customFontSize stays false. contentSize 65ch. templateParts: header and footer only. No customTemplates. Per-slug files are hierarchy templates (templates/page-contacto.html), not picker templates.

Do not hardcode a brand hex or a literal font-family on any role Styles owns. Component CSS uses var(--wp--preset--color--*) and the global style font variables, so a Styles save changes the front without a deploy. A test fails if theme CSS contains #0d1303, #f3e0cc, #974319, #802e0e, #472015, or font-family: Fraunces as a fixed role value. Those factory values live in theme.json.

Enqueue the ITCSS stack. Move or copy assets/css into the theme as assets/css/main.css importing settings, generic, elements, objects, components, utilities, in that order. Components use the mock’s class names. Dequeue wp-block-library on the front. Leave global-styles enqueued. add_editor_style so the editor sees the same CSS. Stylelint from the repo root must cover static/assets/css and the theme CSS. Do not introduce Sass, Tailwind, or a CSS framework.

## Sessions

Do them in order. Finish the gate before starting the next. A failing test comes before the production code it describes (ADR 0009).

### Session 1 — Bench

Move the current root HTML, assets, and parts into static/ without changing markup. Update npm run lint:css to the new paths and keep it green. Add Composer dev tooling: PHPUnit 9.6, wp-phpunit ~7.1, Yoast polyfills, WPCS. Scripts: lint:php, lint:phpcs, audit:deps, test:unit, test:wp. test runs lint, audit, and unit. test:wp is local Docker and is not required for the unit gate.

Add docker-compose.yml and an ephemeral compose file for wp-phpunit that is destroyed on exit. .env.example only. .gitignore for .env, vendor, node_modules, wordpress core, uploads, and zips.

Red-then-green test: the theme directory does not exist yet, then after the empty theme is added the test asserts style.css header, theme.json, templates/index.html, parts/header.html, parts/footer.html, and the absence of every forbidden classic view file.

Gate: composer test and npm run lint:css pass. Docker boots. No editorial content is created.

### Session 2 — Site Editor opens

theme.json as specified. templates/index.html is header part, main#main, footer part, and nothing editorial. functions.php enqueues CSS and JS from the mock (navigation, forms, accessibility only), supports editor styles, thumbnails, and html5, and removes the core skip link. Header and footer parts call danielarella/site-header and danielarella/site-footer. Those blocks print the static header and footer markup with home_url() and escaping. The footer legal line is exactly: © 2026 Daniel Arella. Derechos reservados. El contenido de este sitio (textos e imágenes) es propiedad del autor. Se permite citar fragmentos con atribución al autor. Every public head includes `<meta name="copyright" content="© 2026 Daniel Arella. Derechos reservados.">` (ADR 0028). A theme test finds that sentence in the footer and that meta in the head.

Gate: wp_is_block_theme() is true in the wp-phpunit suite. The front enqueues global-styles and does not enqueue wp-block-library. The rendered header contains site-header__* and does not contain wp-block-navigation. The theme CSS test against hardcoded brand hex and Fraunces passes.

In Docker, as administrator, change Tinta and the body family in Styles, reload the front, and show both changes. A CSS file edit does not count. Screenshot the Docker front against static/index.html header and footer at desktop width and at 320px before that Styles experiment, and report mismatches. Do not restyle them away. Restore the factory palette and families after the check, or leave the experiment only in the local database and say so.

### Session 3 — Domain

Register CPTs, taxonomies, meta, and permalinks in the plugin. Activation flushes rewrites once, not on every request. Capabilities for custom types go to administrator and editor. A test loads the plugin and asserts every type, taxonomy, and meta key from docs/04. Assert no Page slug eventos is required for the archive. Assert the theme still registers no types.

Do not seed dummy works. Do not import yet.

Gate: composer test and the new WordPress tests pass. A request to `/poem/` and `/contacto/` resolves with a trailing slash. `/es/` is not a public route. A WordPress test creates a category, a tag, a topic term, and a published post that uses them, then reads them back. Posts, Categories, and Tags remain in the admin menu. Another test publishes a book, leaves a second book as a draft, and asserts `/llms.txt` is `text/plain`, names the published book, omits the draft, and returns 404 when publishing is off. `/feed/` and `/?feed=rss2` return 404. After activation the installer sample post and sample page are not published.

### Session 4 — Templates

Add every templates/*.html file listed in docs/16. Each one is header part, main#main, the blocks from docs/16 section 6, footer part. Page templates contain core/post-content. single-book contains the editions block. single-book and single contain the comments call. archive-event contains the event listing block, not a Page. home.html is the blog listing. taxonomy-topic.html, taxonomy-period.html, and taxonomy-form.html exist. category.html and tag.html exist and list articles only. 404 and search exist and are not editorial routes.

Listing, edition, share, event meta, workshop meta, and contact blocks are dynamic blocks with block.json and a render_callback. The Archivo listing block calls the plugin search (ADR 0022). A GET to `/archivo/?q=` runs `WP_Query` for published `poem`, `essay`, `story`, and `post`, matching title or `topic`/`period` term names, accent-insensitive. It does not filter the rendered HTML and it does not submit to `/?s=`. Books, workshops, events, and pages stay out. Empty `q` lists that corpus. No matches render the empty copy from docs/10. A WordPress test publishes a poem with a topic and a period, a book, and an unpublished poem, and asserts those three cases. `templates/search.html` stays the native fallback only. Contact renders a mailto or the visible fallback from the mock. It does not store a shortcode. Chess blocks (danielarella/chess-notation, chess-diagram, chess-exercise) match docs/04 section 7, including required alt on the diagram and a native details element for the solution. They are editor blocks inside essay and post content, not CPTs.

Gate: a test lists every template filename, asserts each has header, #main, and footer, and asserts no forbidden PHP view exists. Render one archive and one single in wp-phpunit and compare the class names to the matching file in static/.

### Session 5 — Import

tools/extract-payload.php reads only the main element from static/. It drops script, template, header, footer, and nav. It writes migration/payload.json with source keys (page:inicio, poem:{slug}, event:{slug}, and the same pattern for the other types) and a sha256 source hash. WP-CLI: wp da-core migrate validate, plan, and import. Default is dry-run. --apply creates missing objects and skips existing keys. Wrap non-empty HTML as a core/html block inside post content. Media referenced by that HTML is copied into the library. Do not import all of content-source/.

Gate: a unit test of the extractor on one poem, one book, one event, and the home page. An importer test proves dry-run writes nothing, apply is idempotent, and a second apply does not change content. Then run import --apply on the Docker site and GET `/`, `/poem/`, `/book/`, `/eventos/`, and `/contacto/` with trailing slashes. Fix broken routes. Do not treat a flush or a permalink function as proof.

### Session 6 — Spanish parity

Walk the Spanish routes of the mock (the unprefixed paths in ADR 0017). For each, compare the Docker page with the static file: same headings, same nav labels, same main copy, same BEM classes. Desktop and 320px. Record gaps instead of inventing sections. Empty states use the copy in docs/10.

Stop. Do not add `/es/` or `/en/`. Do not add a deploy workflow. Do not approve a third-party plugin inside this session.

## Quality bar

- One failing test before the production PHP it covers.
- phpcs with WordPress-Extra on the plugin, the theme, and tests.
- Escape on output, prepare SQL, nonce and capability checks on any admin or form write.
- No ACF, no page builder, no SEO suite, no Gutenberg animation blocks in the reading column.
- No new primary or secondary links beyond docs/14. Honor that doc’s “Nunca” lists.
- No feeds, date archives, or author archives as public routes. Those feed URLs answer a real 404, and the head does not advertise RSS or Atom (ADR 0025). The only sitemap is the native `/wp-sitemap.xml`. Category and tag archives stay public for articles (ADR 0023). Do not unregister posts, categories, or tags to enforce that.
- Do not ship Google Analytics, a tag manager, a cookie banner, a service worker, or a web app manifest link in the theme (ADR 0025). On activation, remove the default Hello world post, Sample Page, and sample comment when they are still the installer defaults. Do not seed demo works.
- Domain and SEO fields are `show_in_rest` and edited in a block-editor panel through `core/editor` `editPost` (ADR 0026). Do not add a classic metabox.
- The gallery uses the core Gallery block lightbox (ADR 0027). Do not port `gallery.js` and do not add album URLs.
- Local Apache sends `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, and a Permissions-Policy that closes camera, microphone, and geolocation. Do not send HSTS. Do not add a strict Content-Security-Policy in this version (ADR 0016, ADR 0025).
- Accessibility: one main, the existing skip link, visible focus, alt from the mock, labels on the menu button. Do not ship an empty alt on a chess diagram.

## Report when you stop

State which session gate passed, which tests you ran, which URLs you fetched, and any doc contradiction you refused to paper over. Do not claim visual parity you did not check against static/. Do not claim the palette or the fonts are editable unless the Styles check in session 2 was actually performed.
