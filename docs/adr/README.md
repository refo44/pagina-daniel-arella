# Architecture Decision Records (ADR)

Registro de decisiones técnicas del sitio de Daniel Arella.

Los documentos numerados de `docs/` explican cómo se construye el sitio. Los ADR explican por qué se decidió construirlo así. No forman parte de la secuencia `00`–`25` (`00-orden-documentos`).

---

## Cuándo crear un ADR

Crear un ADR cuando una decisión:

- afecte la arquitectura, el despliegue, la seguridad o la estructura de contenido;
- implique elegir entre varias alternativas razonables;
- establezca una restricción que deba mantenerse en fases posteriores;
- pueda resultar difícil de entender sin conocer su contexto original.

No crear un ADR para un detalle reversible que ya explica un documento numerado.

---

## Estados

| Estado | Significado |
| ------ | ----------- |
| **Propuesta** | En discusión; aún no vincula al proyecto. |
| **Aceptada** | Decisión vigente. La implementación se alinea con ella. |
| **Rechazada** | Alternativa descartada. Se conserva como registro. |
| **Sustituida** | Reemplazada por un ADR posterior. Enlazar ambos. |
| **Obsoleta** | Ya no aplica. Se conserva por trazabilidad. |

Un ADR aceptado no se edita para cambiar su sentido. Si la arquitectura cambia, un ADR nuevo sustituye al anterior y el estado del previo pasa a **Sustituida**.

---

## Formato

```text
docs/adr/NNNN-titulo-en-kebab-case.md
```

Estructura: Estado, Fecha, Contexto, Decisión, Alternativas consideradas, Consecuencias, Referencias.

---

## Índice

| ADR | Título | Estado |
| --- | ------ | ------ |
| [0001](0001-maqueta-estatica-como-base.md) | La maqueta estática es el contrato visual | Aceptada |
| [0002](0002-wordpress-sin-rediseno.md) | WordPress adapta la maqueta y no la rediseña | Aceptada |
| [0003](0003-monorepo-static-y-wordpress.md) | Monorepo: `static/` y `wordpress/` | Aceptada |
| [0004](0004-block-theme-sin-puente-clasico.md) | Block theme desde el inicio, sin theme clásico intermedio | Aceptada; el bloque `view` único → [0014](0014-full-site-editing.md) |
| [0005](0005-plugin-dominio-theme-presentacion.md) | El plugin posee el dominio; el theme presenta | Aceptada; categorías y etiquetas del artículo → [0023](0023-escritorio-wordpress-nativo.md) |
| [0006](0006-contrato-migracion.md) | Migración en cinco entregables | Aceptada |
| [0007](0007-importador-create-missing-only.md) | Importador distinto de fixtures; solo crea lo que falta | Aceptada |
| [0008](0008-entorno-local-docker.md) | WordPress local solo con Docker Compose | Aceptada |
| [0009](0009-pruebas-y-calidad.md) | Pruebas TDD; un merge no despliega | Aceptada; la puerta de la pull request es Stylelint y Markdownlint hasta que exista Composer → [0021](0021-tronco-e-integracion-continua.md) |
| [0010](0010-theme-json-y-css.md) | `theme.json` bloquea paleta y tipografía; el layout sigue en CSS | Aceptada; paleta y familias editables en Estilos → [0015](0015-estilos-paleta-y-fuentes-editables.md) |
| [0011](0011-plugins-de-terceros.md) | Un plugin de terceros exige su propio ADR | Aceptada |
| [0012](0012-urls-con-barra-final.md) | Las URLs públicas llevan barra final | Aceptada; la raíz de la primera versión no redirige → [0017](0017-primera-version-espanol-sin-prefijo.md) |
| [0013](0013-idiomas-es-en.md) | `/es/` y `/en/` sobre las mismas plantillas | Aceptada; la primera versión no lleva prefijo → [0017](0017-primera-version-espanol-sin-prefijo.md) |
| [0014](0014-full-site-editing.md) | Full Site Editing es la presentación pública | Aceptada |
| [0015](0015-estilos-paleta-y-fuentes-editables.md) | El administrador puede cambiar la paleta y las fuentes en Estilos | Aceptada |
| [0016](0016-primera-version-solo-docker.md) | La primera versión vive solo en Docker local | Aceptada |
| [0017](0017-primera-version-espanol-sin-prefijo.md) | La primera versión es solo español y no lleva prefijo | Aceptada |
| [0018](0018-sin-plugins-de-pago.md) | Ningún plugin de pago. Akismet queda rechazado | Aceptada |
| [0019](0019-revision-copilot-y-sonar.md) | Copilot comenta cada pull request. SonarQube Cloud sigue en Automatic Analysis | Aceptada |
| [0020](0020-dependabot.md) | Dependabot abre pull requests de npm y de seguridad, y no las mergea | Aceptada |
| [0021](0021-tronco-e-integracion-continua.md) | `main` es el tronco. Cada pull request debe pasar Stylelint y Markdownlint | Aceptada |
| [0022](0022-busqueda-archivo-consulta-base-de-datos.md) | La búsqueda de Archivo consulta la base de datos | Aceptada |
| [0023](0023-escritorio-wordpress-nativo.md) | El escritorio puede crear entradas, categorías, etiquetas y términos | Aceptada |
| [0024](0024-llms-txt.md) | `/llms.txt` es el mapa curado para agentes | Aceptada |
| [0025](0025-superficie-tecnica-wordpress.md) | Feeds 404, sitemap nativo, sin demo ni analítica ni aplicación instalable | Aceptada |
| [0026](0026-meta-en-gutenberg.md) | La meta de dominio se edita en Gutenberg, sin metabox clásico | Aceptada |
| [0027](0027-lightbox-nativo.md) | La galería usa el lightbox de WordPress | Aceptada |
| [0028](0028-aviso-derechos-reservados.md) | El aviso del pie dice «Derechos reservados» | Aceptada |

El hosting y el plugin de traducción se deciden cuando existan un dominio y la necesidad de inglés. Hasta entonces no hay workflow de deploy ni prefijo de idioma.
