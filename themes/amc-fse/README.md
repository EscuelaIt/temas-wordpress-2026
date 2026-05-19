# Tema `amc-fse` (WordPress Full Site Editing)

## Objetivo

Este tema se ha creado como base mínima funcional compatible con **WordPress FSE (Full Site Editing)**.  
Está preparado para activarse y editarse desde el Editor del sitio, manteniendo una estructura simple y mantenible.

## Estructura del tema

- `style.css`: cabecera obligatoria del tema + estilos base.
- `theme.json`: configuración global FSE (ajustes, estilos y partes de plantilla).
- `functions.php`: carga de estilos del frontend.
- `templates/index.html`: plantilla principal del sitio para listado de entradas.
- `parts/header.html`: parte reutilizable de cabecera.
- `parts/footer.html`: parte reutilizable de pie de página.

## Requisitos mínimos para un tema FSE funcional

Para que un tema sea reconocido como de bloques/FSE y funcione correctamente, se recomienda como mínimo:

1. **`style.css` con cabecera válida**
   - Debe incluir al menos `Theme Name`.
   - Conviene añadir `Version`, `Text Domain`, `Requires at least`, `Requires PHP`.

2. **`templates/index.html`**
   - Es la plantilla de fallback principal en temas de bloques.
   - Sin esta plantilla el tema no puede renderizar correctamente el contenido.

3. **`theme.json`**
   - Define opciones globales de diseño y estilos en el ecosistema de bloques.
   - Permite consistencia entre frontend y editor.

4. **WordPress compatible con FSE**
   - Recomendado WordPress 6.4+ para mejor compatibilidad con `theme.json` moderno.

## Buenas prácticas aplicadas

- **Arquitectura mínima y clara**  
  Se evita complejidad innecesaria para tener una base estable y fácil de extender.

- **Uso de `theme.json` como fuente principal de diseño**  
  Tipografía, paleta, espaciados y layout se centralizan en una única configuración.

- **Template parts reutilizables (`header` y `footer`)**  
  Se separan zonas comunes para simplificar mantenimiento y personalización.

- **Estilos versionados encolados desde `functions.php`**  
  El uso de la versión del tema como caché-buster facilita despliegues sin problemas de caché.

- **Protección básica en PHP**  
  Comprobación `ABSPATH` para evitar acceso directo al archivo `functions.php`.

- **Nombres consistentes y prefijados (`amc_fse_*`)**  
  Reduce riesgo de colisiones con plugins u otros temas.

## Cómo ampliar esta base

Siguientes pasos recomendados:

- Añadir más plantillas en `templates/` (`page.html`, `single.html`, `archive.html`, `search.html`, `404.html`).
- Crear patrones en `patterns/` para bloques reutilizables.
- Incorporar variaciones de estilo (`styles/*.json`) para múltiples "skins".
- Preparar internacionalización completa con archivos de traducción en `languages/`.

## Validación rápida

1. Activar el tema `AMC FSE` desde el admin de WordPress.
2. Ir a **Apariencia > Editor** y comprobar que abre el editor del sitio sin errores.
3. Revisar que se muestran cabecera, listado de entradas y pie de página.
4. Crear o editar una página para confirmar edición visual y estilos globales.
