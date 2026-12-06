# Daniel Arella — UI Copy Sheet

**Repertorio de microcopy, navegación y sistema**  
**Versión 2.9**

Este documento define todos los textos que la interfaz puede usar. Es la fuente única de verdad para botones, menús, mensajes, formularios y estados.

**Se apoya en:** `07-sistema-editorial-web`, `08-guia-voz-microcopy-ux`, `09-voice-dictionary`, `03-arquitectura-editorial`, `04-wordpress-content-model`, `14-arquitectura-informacion-navegacion`, `22-tendencias-ux-ui-sistema-editorial`  
**Alimenta a:** `13-wireframes`, `14-arquitectura-informacion-navegacion`, `16-theme-file-structure`

**Regla central:** El sitio no funciona como tienda. Invita a leer, contactar o solicitar información.

---

## 1. Convenciones del sistema

### 1.1 Persona gramatical

| Contexto | Voz |
|----------|-----|
| Navegación | Sustantivos neutros |
| Sistema UX | Segunda persona suave |
| Editorial (Home, introducciones) | Primera persona del autor cuando aplique |

**Ejemplos:**

- Navegación: “Libros”, “Poemas”, “Archivo”
- Sistema: “No fue posible mostrar este texto.”
- Editorial: “Escribo desde la memoria y el cuerpo.”

**Nunca tercera persona promocional:** “Daniel Arella presenta…”

### 1.2 Estilo

- Frases cortas
- Sin signos de entusiasmo
- Sin tecnicismos
- Sin gerundios técnicos (“cargando”, “procesando”)

Preferir siempre formulaciones editoriales:

- No: “Cargando resultados…”
- Sí: “Buscando en el archivo.”

### 1.3 Verbos permitidos

Leer, Abrir, Ver, Buscar, Explorar, Recibir, Entrar, Volver, Continuar, Adquirir, Descargar, Contactar, Enviar, Cerrar, Cambiar.

**Nunca:** suscribirse, comprar, empezar, desbloquear, registrarse.

---

## 2. Navegación global

**Regla:** la cabecera debe ser clara y corta, pero puede superar 5 ítems si eso evita esconder una sección estructural.

### 2.1 Menú principal (cabecera)

- Inicio
- Archivo
- Libros
- Sobre el autor
- Servicios editoriales
- Talleres
- Contacto

`Libros` tiene acceso directo desde cabecera. `Archivo` agrupa poemas, ensayos, relatos y artículos; los listados por tipo se acceden desde el archivo o desde breadcrumbs. Ver `14-arquitectura-informacion-navegacion`.

### 2.2 Footer

- Prensa
- Servicios editoriales
- Derechos y permisos
- Contacto
- Correspondencia
- Créditos del sitio

Opcional: Descargas (si aplica).

La línea legal del pie es fija (ADR 0028):

© 2026 Daniel Arella. Derechos reservados. El contenido de este sitio (textos e imágenes) es propiedad del autor. Se permite citar fragmentos con atribución al autor.

### 2.3 Migas de pan

**Formatos:**

- Inicio → Poemas → El Arcángel → [Poema]
- Inicio → Ensayos → Mística → [Ensayo]
- Inicio → Archivo → Periodo → [Pieza]
- Inicio → Libros → [Libro]

**Botones de retorno:** “Volver”, “Volver al archivo”, “Volver al libro”, “Volver a Poemas”

---

## 3. Home editorial

La Home responde una sola cosa: **“Esto es lo que estoy escribiendo ahora.”**

### 3.1 Bloques

- Ahora
- Poema destacado
- Ensayo reciente
- Libro activo
- Taller próximo
- Entrada al archivo
- Correspondencia

### 3.2 Botones

- Leer el poema
- Leer el ensayo
- Abrir el libro
- Abrir el taller
- Explorar archivo
- Recibir nuevos textos

### 3.3 Encabezados editoriales

**Opciones:** “Obra”, “Escritura”, “Cuaderno”, “Archivo”

**Subtítulos:** “Este sitio es una biblioteca en movimiento.”, “Aquí la obra se ordena por libros y temas.”, “Escribo desde la memoria, el cuerpo y el tiempo.”

---

## 4. Secciones y listados

### 4.1 Títulos

Los nombres de secciones usan plural: Poemas, Ensayos, Relatos, Libros.

Poemas, Ensayos, Relatos, Libros, Talleres, Artículos, Biblioteca de audio, Videoteca

### 4.2 Archivo por tipo

- “Archivo de poemas”
- “Archivo de ensayos”
- “Archivo de relatos”
- “Libros”
- “Archivo de talleres”
- “Biblioteca de audio” (poemas en audio, audiolibros, podcast)
- “Videoteca” (poemas leídos, videopoemas, conferencias, clases)

### 4.3 Etiquetas de estado

**Textos:** Publicado, Inédito, Borrador, Retirado, Archivado

**Talleres:** Próximo, En curso, Finalizado

**Grupos cronológicos:** Próximos talleres, Talleres realizados, Próximos eventos, Eventos realizados

En listados, las actividades próximas se ordenan por fecha de inicio ascendente y las realizadas por fecha de inicio descendente. En actividades de varios días siempre se toma la fecha del primer día.

Cada tarjeta de “Próximos talleres” muestra “Solicitar inscripción” como acción principal y “Ver el taller” como acción secundaria. La solicitud abre Contacto con el asunto del taller completado; no es necesario entrar antes en la ficha.

---

## 5. Búsqueda y filtros

### 5.1 Buscador

- **Placeholder:** “Buscar en el archivo”
- **Botón:** “Buscar”
- **Ayuda:** “Puedes buscar por título, tema o periodo.”

### 5.2 Filtros

**Etiquetas:** Tipo, Tema, Periodo (y Forma, si está implementada)

**Acciones:** Aplicar, Quitar filtro, Ver todo

**Estados:** Filtros, Sin filtros

### 5.3 Orden

Más reciente, Más antiguo, Por título, Por libro

---

## 6. Páginas individuales

### 6.1 Poema

- Siguiente poema
- Poema anterior
- Explorar archivo
- Ver la lectura, cuando exista audio o video asociado
- **Contexto:** “Este poema pertenece al libro: [Libro]”, “Abrir el libro”

Las tarjetas del listado usan siempre la etiqueta “Poema” y la acción “Leer el poema”. La fecha, publicación de origen y medios asociados pertenecen a la ficha individual; el listado no anuncia si incluye audio o video, porque estos medios son complementos opcionales de cualquier poema.

### 6.2 Libro

**Acciones:** Abrir el libro, Leer fragmentos, Ver índice, Ver presentación en prensa, Descargar PDF, Descargar EPUB, Adquirir el libro, Dónde encontrar el libro, Compartir

**Regla:** Descargar PDF, Descargar EPUB y Adquirir el libro solo aparecen si aplican a ese título.

**Secciones:** Descripción, Cita o fragmento, Índice, Ficha bibliográfica, Edición, Dónde encontrar el libro, Prensa y referencias, Derechos, Comentarios

**Breadcrumb:** Inicio → Libros → [Libro]

**Regla editorial:** “Dónde encontrar el libro” contiene solo editoriales, librerías y marketplaces con una ficha verificable del título. Goodreads se presenta como un elemento externo independiente, sin crear una sección propia, porque funciona como red social, catálogo comunitario y espacio de reseñas y recomendaciones; no se trata como punto de venta. Un CTA de compra mostrado por Goodreads solo se replica si su destino abre una ficha válida del mismo libro.

### 6.3 Ensayo

- Leer el ensayo
- Siguiente ensayo, Ensayo anterior
- Explorar ensayos
- **Secciones:** Notas, Referencias

### 6.4 Relato

- Leer el relato
- Siguiente relato, Relato anterior
- Explorar relatos

### 6.5 Taller

- Abrir el taller
- Enviar solicitud (formulario de inscripción)
- Contactar
- Compartir, solo mientras el taller pertenezca a “Próximos talleres”
- Descargar programa (PDF), solo cuando exista un programa curricular público
- **Datos:** Modalidad, Fecha, Lugar, Cupo, Valor
- **Estados:** “No hay talleres programados por ahora.”, “Este taller ya finalizó.”

Cuando exista un programa, sus objetivos, sesiones, metodología y materiales se leen completos en la ficha; el PDF es una descarga complementaria, no el único acceso al contenido.

### 6.6 Artículo

- Leer el artículo
- Siguiente artículo, Artículo anterior
- Explorar artículos
- Compartir
- Comentarios

### 6.7 Comentarios en libros y artículos

- **Título:** “Comentarios”
- **Estado vacío:** “Todavía no hay comentarios.”
- **Invitación:** “Deja un comentario”
- **Campos:** Nombre, Correo, Comentario
- **Ayuda del correo:** “Tu correo no se publicará.”
- **Acción:** “Publicar comentario”
- **Moderación:** “Tu comentario está pendiente de moderación.”
- **Error:** “No fue posible publicar el comentario. Inténtalo de nuevo.”

Los comentarios aparecen únicamente en las páginas individuales de libros y artículos. No se muestran contadores ni extractos de comentarios en tarjetas o listados.

### 6.8 Compartir

- **Acción:** “Compartir”
- **Opciones:** Facebook, X, WhatsApp, Threads, Instagram · publicación, Instagram · historia, Copiar enlace
- **Confirmación:** “Enlace copiado.”

El panel propio se abre en todos los sistemas para mantener opciones consistentes. En teléfonos y tabletas, las imágenes para Instagram se envían al selector nativo cuando admite archivos; en computadoras se descargan con una indicación para subirlas manualmente. La acción aparece en todos los libros y artículos, y únicamente en talleres y eventos próximos. No se añade a tarjetas ni a actividades realizadas.

Cada página compartible debe ofrecer una vista previa con título, descripción e imagen propios. La imagen se publica en un formato raster compatible con los rastreadores sociales; los diagramas SVG requieren una versión PNG destinada a la vista previa. WhatsApp usa esta información al compartir el enlace. Para Instagram, el sitio genera una composición 1:1 para publicaciones o 9:16 para historias porque esa plataforma no renderiza tarjetas Open Graph dentro de esos formatos.

---

## 7. Servicios editoriales

- **Nombre:** Servicios editoriales
- **Descripción:** “Edición, corrección y lectura crítica de manuscritos.”
- **Servicios:** Edición literaria, Corrección de estilo, Lectura crítica, Acompañamiento de manuscritos
- **Botón:** Solicitar información
- **Regla:** no mostrar precios públicos; la salida siempre deriva a Contacto

---

## 8. Correspondencia

- **Nombre:** Lista de correos, Correspondencia
- **Botón:** Suscribirme
- **Campos:** Tu correo
- **Mensajes:** “Listo. Ya estás en la lista.”, “Revisa tu correo para confirmar.”, “No fue posible enviar la solicitud.”

---

## 9. Contacto

- **Descripción:** “Para prensa, edición o lecturas.”
- **Campos:** Nombre, Correo, Asunto, Mensaje
- **Placeholders:** Tu nombre, Tu correo, Asunto, Escribe aquí
- **Botón:** Enviar
- **Mensajes:** “Mensaje enviado.”, “No fue posible enviar el mensaje.”

---

## 10. Sobre el autor

- **Bloque breve:** Premios y reconocimientos
- **Regla:** se integra dentro de `Sobre el autor` como parte de la trayectoria
- **Nunca:** Premio, Premios o Reconocimientos como sección autónoma del sitio o como CTA principal

---

## 11. Estados y errores

**Vacíos:** “Aún no hay textos en esta sección.”, “Este archivo aún está en construcción.”, “No hay talleres programados por ahora.”

**Filtros:** “No hay textos con este filtro.”

**404:** “Este texto no existe o fue retirado.”

**Error:** “No fue posible mostrar este texto.”

### 11.1 Referencias externas

- **Activo:** “Abrir sitio”
- **Archivado:** “Ver archivo”
- **Sin enlace activo:** “Enlace original no disponible”

---

## 12. Modales y acciones menores

- Cerrar, Volver, Volver al archivo, Continuar
- Copiar enlace, Descargar
- **Mensajes:** “Enlace copiado.”

---

## 13. Idioma

- Cambiar idioma
- Español (neutro venezolano), Inglés
- **Nota opcional:** “El contenido puede variar según el idioma.”

---

## 14. Accesibilidad

**Alt text:** “Portada de El Arcángel”, “Retrato de Daniel Arella”, “Descargar PDF de [título]”

**Avisos:** “Archivo PDF.”, “Abre en una nueva pestaña.”

---

## 15. Checklist editorial

Antes de aprobar cualquier texto:

1. ¿Suena a editorial, no a marketing?
2. ¿Usa Leer, Abrir o Recibir en vez de Comprar o Suscribirse?
3. ¿Es claro sin explicar de más?
4. ¿Respeta el Voice Dictionary? (`09-voice-dictionary`)

---

**Documento canónico para todo el copy del sistema.**
