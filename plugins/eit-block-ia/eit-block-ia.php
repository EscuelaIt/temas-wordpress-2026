<?php
/**
 * Plugin Name:       EIT Block IA
 * Plugin URI:        https://example.com/eit-block-ia
 * Description:       Widget de chat flotante con IA (Claude) para páginas de WordPress.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      8.0
 * Author:            EIT
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       eit-block-ia
 * Domain Path:       /languages
 *
 * @package Eit_Block_Ia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EIT_BLOCK_IA_VERSION', '1.0.0' );
define( 'EIT_BLOCK_IA_DIR', plugin_dir_path( __FILE__ ) );
define( 'EIT_BLOCK_IA_URL', plugin_dir_url( __FILE__ ) );

require_once EIT_BLOCK_IA_DIR . 'includes/class-eit-block-ia-settings.php';
require_once EIT_BLOCK_IA_DIR . 'includes/class-eit-block-ia-api.php';

/**
 * Registra el bloque leyendo block.json del directorio build/.
 *
 * El block.json declara:
 *   - render:     build/render.php  (generado por @wordpress/scripts desde src/render.php)
 *   - viewScript: build/view.js     (generado desde src/view.js — widget de chat)
 *   - style:      build/style-index.css (estilos del widget, cargados solo cuando el bloque está presente)
 *   - editorScript/editorStyle: componentes del editor Gutenberg
 *
 * WordPress encolará automáticamente viewScript y style cuando el bloque
 * aparezca en una página, sin necesidad de enqueue manual.
 */
function eit_block_ia_init(): void {
	register_block_type( EIT_BLOCK_IA_DIR . 'build' );
}
add_action( 'init', 'eit_block_ia_init' );

/**
 * Registra las rutas REST de la API del chat.
 */
function eit_block_ia_register_rest_routes(): void {
	Eit_Block_Ia_Api::get_instance()->register_routes();
}
add_action( 'rest_api_init', 'eit_block_ia_register_rest_routes' );

// Inicializa la página de ajustes del plugin.
Eit_Block_Ia_Settings::get_instance();
