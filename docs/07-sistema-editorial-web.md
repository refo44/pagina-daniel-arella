# Daniel Arella — Sistema editorial para la web

**Versión 2.5**

Este documento define el marco para escribir, editar y presentar textos en el sitio. No define la poética de Daniel, sino la forma en que la obra habita la pantalla.

**Complementa:** `02-identidad-corporativa`, `01-plataforma-autor-plan`, `03-arquitectura-editorial`, `04-wordpress-content-model`, `05-mapa-pantallas`, `06-estrategia-publicacion`, `08-guia-voz-microcopy-ux`, `09-voice-dictionary`  
**Alimenta a:** `10-ui-copy-sheet`, `13-wireframes`

---

## 1. Niveles de texto

En la plataforma conviven tres niveles claramente separados:

### 1. Texto de obra

Poemas, relatos, ensayos, fragmentos, aforismos.

- Se respetan saltos de línea, estrofas y puntuación original.
- No se adapta a la web sacrificando ritmo o forma.

### 2. Texto editorial

Presentaciones, descripciones de libro, bio, notas de contexto.

- Voz de editorial pequeña o del propio autor.
- Acompaña la obra sin explicarla de más.

### 3. Texto de sistema

Botones, navegación, mensajes de estado, formularios.

- Voz del editor silencioso.
- Sobria, cálida, intelectual.

**Este documento regula los niveles 2 y 3. La obra, en el nivel 1, no se toca.**

### 1.4 Convenciones de extensión

Los rangos de este documento son **guías de legibilidad**, no límites estéticos ni editoriales rígidos. El autor decide qué publicar y con qué extensión; el sistema solo ayuda a elegir el formato adecuado.

**Unidad de referencia:** la **palabra** es la medida principal. Los caracteres y las cuartillas son aproximaciones útiles para estimar espacio en pantalla o en impresión.

| Medida | Definición en este proyecto |
|--------|----------------------------|
| **Palabra** | Unidad base para todos los rangos |
| **Cuartilla** | ≈ **250 palabras** (convención editorial habitual en español) |
| **Caracteres con espacios** | ≈ **5,5 × palabras** en prosa en español (orientativo) |

**Tabla de conversión rápida:**

| Cuartillas | Palabras (aprox.) | Caracteres con espacios (aprox.) |
|------------|-------------------|----------------------------------|
| 1 | 250 | 1 400 |
| 2 | 500 | 2 750 |
| 4 | 1 000 | 5 500 |
| 6 | 1 500 | 8 250 |
| 10 | 2 500 | 13 750 |

La medida de **60–70 caracteres por línea** en `24-principios-layout` define el ancho de columna en pantalla, no la extensión total del texto.

**Regla de formato:** si un texto supera de forma sostenida los rangos de su tipo, conviene revisar si corresponde a otro (ensayo, relato, libro web o PDF). Ver rangos por tipo en las secciones siguientes.

---

## 2. Ensayos en la web

### 2.1 Longitud

Rangos orientativos (ver §1.4 para cuartillas y caracteres):

| Rango | Palabras | Cuartillas aprox. |
|-------|----------|-------------------|
| **Breve** | 800 – 1 500 | 3 – 6 |
| **Medio** | 1 500 – 3 000 | 6 – 12 |
| **Largo** | más de 3 000 | más de 12 |

- Por encima de **3 000 palabras**, considerar formato de libro web o PDF.
- Por encima de **5 000 palabras**, dividir en secciones o publicar como unidad editorial distinta.

La longitud nunca es una restricción estética, solo una guía de legibilidad.

### 2.2 Estructura

Un ensayo estándar contiene:

- Título
- Abstract breve si existe
- Cuerpo
- Notas o referencias si aplica

No se interrumpe el flujo con cajas, popups o llamadas externas.

Evitar párrafos excesivamente largos.

### 2.3 Notas

- Las notas largas van al final.
- En el texto se marcan con superíndices o corchetes.
- No se colocan notas dentro de versos o frases poéticas.

---

## 3. Poemas en la web

### 3.1 Respiración

- Saltos de línea y estrofas intactos.
- Alineación a la izquierda.
- Nunca justificar ni compactar.

### 3.2 Vista de archivo

**En listados:**

- Mostrar título
- Opcionalmente uno a tres versos o líneas
- El excerpt no debe superar tres líneas

**En página individual:**

- El poema completo, sin cortes.
- Si se muestra un fragmento, debe indicarse con claridad.

### 3.3 Títulos

El título forma parte del poema. Nunca se sustituye por encabezados editoriales.

---

## 4. Textos breves y relatos

### 4.1 Fragmentos y aforismos

- Cada pieza debe poder leerse sola.
- En listados se agrupan por tema o libro.
- Nunca se apilan sin contexto ni navegación.

### 4.2 Relatos

Cada relato es una unidad:

- Página individual
- Navegación anterior y siguiente
- Enlace a archivo de relatos
- Los relatos no se dividen en múltiples páginas

**Longitud orientativa:**

| Rango | Palabras | Cuartillas aprox. |
|-------|----------|-------------------|
| **Corto** | hasta 1 500 | hasta 6 |
| **Medio** | 1 500 – 5 000 | 6 – 20 |
| **Largo** | más de 5 000 | más de 20 |

Un relato largo sigue siendo una sola página. Si la extensión y la argumentación se acercan a un ensayo, valorar si el texto pertenece al archivo de ensayos.

### 4.3 Artículos y notas (blog)

Los artículos y notas del autor (definidos como Article en `03-arquitectura-editorial`) son textos **circunstanciales**: publicaciones externas, columnas, notas de contexto o reflexiones puntuales. No forman parte del corpus principal de libros ni sustituyen a un ensayo.

En WordPress se implementan como `post`. El cuerpo siempre usa la superficie de lectura (`.content-body--reading`). Nunca lenguaje promocional. Tono: breve y circunstancial (`08-guia-voz-microcopy-ux`).

#### 4.3.1 Longitud

Los artículos admiten más flexibilidad que los ensayos, pero su territorio natural es la brevedad.

| Tipo | Palabras | Caracteres aprox. | Cuartillas aprox. | Uso |
|------|----------|-------------------|-------------------|-----|
| **Nota** | 100 – 400 | 500 – 2 400 | menos de 2 | Aviso, comentario breve, pieza de circunstancia |
| **Artículo** | 400 – 1 200 | 2 100 – 7 200 | 2 – 5 | Reflexión, columna, texto de blog estándar |
| **Artículo desarrollado** | 1 200 – 2 000 | 6 300 – 12 000 | 5 – 8 | Solo cuando el tema lo exige; revisar si no conviene ensayo |
| **Fuera de rango** | más de 2 000 | más de 12 000 | más de 8 | Valorar publicar como ensayo, libro web o PDF |

**Reglas:**

- El rango habitual es **400 – 1 200 palabras** (2 – 5 cuartillas).
- Por debajo de 100 palabras, preferir otro formato (correspondencia, nota editorial en ficha de libro o evento).
- Por encima de 2 000 palabras, el texto probablemente no es un artículo: revisar si corresponde a un ensayo (§2).
- La longitud no altera la superficie de lectura ni la voz del sistema.

#### 4.3.2 Estructura

Más flexible que un ensayo. Un artículo típico puede incluir:

- Título
- Metadatos (fecha, tema si aplica)
- Cuerpo
- Notas o referencias solo si aportan

No se exige abstract. Los encabezados (H2, H3) aparecen solo si estructuran una lectura real; nunca como decoración.

#### 4.3.3 Listados y extractos

En archivo y tarjetas:

- Mostrar título
- Extracto de **1 a 3 líneas** (como en poemas, §3.2)
- No anticipar el argumento completo ni usar lenguaje de gancho

### 4.4 Correspondencia

La correspondencia (`06-estrategia-publicacion`) publica textos breves e íntimos: poemas inéditos, notas de proceso, avances de libros, invitaciones.

| Tipo | Palabras | Cuartillas aprox. |
|------|----------|-------------------|
| **Carta breve** | 150 – 600 | menos de 3 |
| **Carta extensa** | 600 – 1 200 | 2 – 5 |

No es un canal de marketing. Si el texto supera 1 200 palabras o desarrolla un argumento sostenido, valorar artículo, ensayo u obra según corresponda.

---

## 5. Biografía y Sobre el autor

La biografía es una entrada editorial a la obra, no un currículum.

**Reglas:**

- Bio corta para Home y navegación (**80 – 150 palabras**; menos de 1 cuartilla).
- Bio larga para Sobre el autor (**300 – 800 palabras**; 1 – 3 cuartillas).
- Logros, premios y publicaciones se mencionan sin lenguaje de marketing.
- Los premios aparecen como bloque breve dentro de `Sobre el autor`; no abren categoría, archivo ni página independiente.

---

## 6. Prensa y referencias

La sección Prensa muestra solo dónde aparece la obra en fuentes externas.

**Formato:**

- Título de la pieza
- Medio
- Año
- Enlace

Solo entran aquí:

- noticias
- artículos
- reseñas
- menciones
- referencias editoriales publicadas fuera del sitio

No entran aquí:

- posts del blog propio
- páginas del sitio
- retratos, carteles, diplomas o archivos internos
- fichas de circulación del libro dentro del propio ecosistema del sitio

No se reproducen artículos completos salvo permiso explícito.

No añadir comentarios editoriales a las referencias.

Si un enlace externo ya no existe:

- mantener la referencia solo si puede verificarse
- marcarla como referencia archivada o como enlace original no disponible
- no inventar extractos ni reconstruir el contenido
- no dejar enlaces rotos visibles como si siguieran activos

---

## 7. Idiomas

**Principios:**

- La estructura del sitio es la misma en todos los idiomas.
- El español usa variante neutra venezolana (autor venezolano).
- Bio y páginas fijas siempre traducidas.
- Libros y poemas mantienen su título original salvo decisión expresa.

Un mismo texto no mezcla idiomas.

Las traducciones conservan la estructura del original.

**Ejemplo:** “El Arcángel” se mantiene como título. En inglés se puede añadir una nota breve.

---

## 8. Jerarquía visual y tipografía

Las reglas tipográficas se definen en `02-identidad-corporativa`:

- Un H1 por página.
- H2 y H3 solo para estructura real.
- Texto de cuerpo legible en móvil y escritorio.
- Nunca usar títulos como decoración.
- Tipografía: Fraunces para obra y títulos; Source Sans 3 para metadatos y UI. Ritmo y medida en 02.
- Solo el bloque tipográfico de lectura concentrada —versos o prosa continua— usa `--reading-bg` (Blanco) y `--text` (Tinta, no negro puro). Títulos, metadatos, imágenes, multimedia, acciones, navegación e introducciones permanecen fuera de esa superficie; los paneles con información pueden usar `--content-bg` (Blanco) como unidades independientes sobre el lienzo Pergamino.
- En lectura continua se prioriza legibilidad y foco; en portadas, destacados, navegación y CTAs se permite mayor impacto visual.

---

## 9. Qué decide el autor

El sistema no decide:

- Qué publicar
- Cuánto publicar
- En qué tono
- En qué orden

Solo asegura que la obra no se rompa al pasar por la web.

La voz editorial debe permanecer coherente en todo el sitio.

---

## 10. Checklist editorial

Antes de publicar:

1. ¿El texto respira en pantalla?
2. ¿Se distingue obra de editorial y de sistema?
3. ¿La voz es sobria y clara?
4. ¿La extensión corresponde al tipo de pieza (artículo, ensayo, relato, correspondencia)?
5. ¿Las notas no interrumpen la lectura?
6. ¿Se entiende en móvil sin perder ritmo?
7. ¿Los fragmentos o citas indican claramente si el texto está incompleto?

**Si la respuesta es sí, el texto pertenece a este territorio.**

