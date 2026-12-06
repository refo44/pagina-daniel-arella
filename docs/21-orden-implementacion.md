# Daniel Arella — Orden de implementación

**Secuencia acordada para llevar el sistema editorial a la web**  
**Versión 1.4**

**No saltar etapas.**

**Se apoya en:** `01-plataforma-autor-plan`, `02-identidad-corporativa`, `03-arquitectura-editorial`, `04-wordpress-content-model`, `10-ui-copy-sheet`, `13-wireframes`, `14-arquitectura-informacion-navegacion`, `15-arbol-urls-final`, `16-theme-file-structure`, `17-static-file-structure`, `18-css-architecture`, `19-assets-strategy`, `20-content-source-inventario`, `22-tendencias-ux-ui-sistema-editorial`, `23-estandares-accesibilidad`, `24-principios-layout`

---

## Fase 0: Preparación

1. Revisar documentos rectores.
2. Confirmar árbol de URLs (`15-arbol-urls-final`).
3. Confirmar inventario de contenido (`20-content-source-inventario`).
4. Seleccionar assets prioritarios.

Esto evita empezar la maqueta sin insumos cerrados.

---

## Fase 1: Maqueta estática

1. **Maqueta responsiva** con:
   - HTML5 semántico
   - CSS3 (1 CSS principal, roles semánticos, sin hex en componentes)
   - Stylelint configurado según `18-css-architecture` (sección 9)
   - JS mínimo con `defer` (solo navegación, formularios, accesibilidad)
   - Assets y fuentes según `19-assets-strategy`
2. Contenido y estructura según: `13-wireframes`, `14-arquitectura-informacion-navegacion`, `15-arbol-urls-final`, `17-static-file-structure`, `18-css-architecture`, `02-identidad-corporativa`, `10-ui-copy-sheet`.
3. Validar accesibilidad base según `23-estandares-accesibilidad`.
4. **Validar contra checklist** de `22-tendencias-ux-ui-sistema-editorial` (sección 4: Checklist de maqueta estática) antes de dar por cerrada la fase.

---

## Fase 2: Despliegue estático

Queda fuera de esta etapa. No hay dominio ni hosting, y la maqueta no se publica (ADR 0016). El archivo estático del repositorio sigue siendo el contrato visual.

---

## Fase 3: Integración WordPress

Empieza en Docker local. No espera un despliegue de la maqueta ni un dominio (ADR 0016). El theme nace como block theme. No se escribe antes un theme clásico. La tarea de implementación es `docs/fse-implementation-prompt.md`.

1. Mover la maqueta a `static/` (`docs/adr/0003`). La raíz del repositorio deja de ser la raíz del sitio.
2. Abrir el banco local con Docker (`docs/adr/0008`) y el plugin de dominio (`docs/adr/0005`).
3. **Construir** el theme según `16-theme-file-structure` y ADR 0014: Full Site Editing desde el primer archivo, con `theme.json`, `templates/*.html` y `parts/`.
4. Ajustar tipos, campos y URLs a `04-wordpress-content-model`. La primera versión es solo español y usa las rutas de la maqueta, sin prefijo (ADR 0017).
5. Importar el `<main>` de `static/` con el importador de solo alta (`docs/adr/0006`, `docs/adr/0007`).
6. Cerrar la paridad en español contra la maqueta. `/en/` no entra en esta versión.

Un merge no despliega. El pipeline de publicación espera un ADR de hosting (`docs/adr/0009`).

---

## Fase 4: Carga y publicación

1. **Asociar** imágenes y documentos a las fichas ya importadas en la fase 3, según `20-content-source-inventario`. El texto de la maqueta no se vuelve a cargar aquí.

   **Prioridad de contenido:**

   1. Fotos de autor
   2. Portadas de libros
   3. PDFs de libros (solo si se publican)
   4. Prensa y eventos
   5. Ilustraciones de terceros

2. Asociar imágenes y, si aplica, PDFs a entidades.
3. Configurar hosting cuando exista un dominio y un ADR de hosting. Hasta entonces el sitio vive en Docker.
4. Validar en vivo:
   - Enlaces rotos
   - SEO técnico básico
   - Performance
   - Formularios
   - Carga de imágenes y documentos públicos

**No importar automáticamente todo `content-source/`.** Solo se publica el material seleccionado y optimizado para web.

---

## Regla

La conversión a WordPress puede empezar en Docker sin publicar la maqueta y sin dominio (ADR 0016). No se publica en un hosting hasta que exista ese ADR.

---

## Relación con otros documentos

- **Fase 0:** `01-plataforma-autor-plan`, `15-arbol-urls-final`, `20-content-source-inventario`.
- **Fase 1:** `17-static-file-structure` define el árbol de archivos; `18-css-architecture` las reglas CSS y Stylelint; `19-assets-strategy` iconos, fuentes y JS; `24-principios-layout` layout y espaciado.
- **Fase 3:** `16-theme-file-structure` mapea HTML → plantillas de bloque. Las decisiones de motor están en `docs/adr/`.
- **Fase 4:** `20-content-source-inventario` detalla qué copiar de content-source a assets y cómo asociar a entidades.

Cada fase depende de la validación completa de la fase anterior. No se corrige arquitectura en fases posteriores.
