# Temas WordPress 2026

Repositorio con plugins y temas personalizados para WordPress desarrollados como recursos educativos.

## Plugins

### dbz-tools
Plugin que crea un Custom Post Type "dbz" y campos meta asociados.

### simpsons-cpt
Plugin que crea un Custom Post Type "simpsons" y la taxonomía "family".

### eit-block
Bloque creado con `@wordpress/create-block` para mostrar el año del copyright. 

**Requisitos para desarrollo:**
- Instalar node_modules: `npm install`

### eit-block-ia
Plugin creado con Cursor + Claude Sonnet que proporciona integración con Claude AI.

**Características:**
- Página de configuración en el backoffice de WordPress
- Bloque personalizado siguiendo la estructura estándar
- Chat en el frontend que conecta con Claude

**Requisitos:**
- API Key de Claude

### ia-post-generator
Plugin creado con Cursor + Claude Sonnet para generar posts automáticamente.

**Características:**
- Página de configuración en el backoffice
- Formulario para introducir prompts
- Genera nuevos posts respetando los bloques básicos de WordPress

**Requisitos:**
- API Key de Claude

## Temas

### twentyseventeen-child
Tema hijo de Twenty Seventeen.

**Requisitos:**
- Tener instalado el tema Twenty Seventeen

### amc-fse
Tema de bloques con Full Site Editing (FSE).

**Características:**
- `theme.json` configurado
- Templates, patterns y parts personalizados
- Funcionalidad de popup activable desde el backoffice (en `inc/utils.php`)
- Bloque eitcopy similar a eit-block

**Requisitos:**
- ACF o SCF instalado para usar el bloque eitcopy

### scf.json
Archivo con los campos ACF registrados.

**Instalación:**
1. Tener instalado ACF o SCF
2. Importar desde: **Tools > Importar JSON**

---

## Enlaces de Interés

### Documentación General
- [Documentación de desarrollo de WordPress](https://developer.wordpress.org/)
- [Handbook de temas](https://developer.wordpress.org/themes)
- [Editor de bloques](https://developer.wordpress.org/block-editor/)

### Patrones y Configuración
- [Registro de patrones](https://developer.wordpress.org/themes/patterns/registering-patterns/)
- [Configuración theme.json](https://developer.wordpress.org/themes/global-settings-and-styles/settings/)

### Bloques
- [Tutorial para crear bloques](https://developer.wordpress.org/block-editor/getting-started/tutorial/)
- [Componentes de bloques](https://developer.wordpress.org/block-editor/reference-guides/components/)
- [Iconos disponibles](https://wordpress.github.io/gutenberg/?path=/story/icons-icon--library)
- [Crear bloque con ACF](https://www.advancedcustomfields.com/resources/create-your-first-acf-block/)
- [Block Bindings](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-bindings/)
- [Block Bindings con ACF](https://www.advancedcustomfields.com/resources/block-bindings/)

### Custom Post Types y Meta
- [Register Post Type](https://developer.wordpress.org/reference/functions/register_post_type/)
- [Register Post Meta](https://developer.wordpress.org/reference/functions/register_post_meta/)
- [Add Meta Box](https://developer.wordpress.org/reference/functions/add_meta_box/)
- [Metabox Documentation](https://developer.wordpress.org/block-editor/how-to-guides/metabox/)