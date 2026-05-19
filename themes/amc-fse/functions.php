<?php
/**
 * AMC FSE theme setup.
 *
 * @package amc-fse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carrega fitxers d'estil del tema.
 */
function amc_fse_enqueue_styles() {
	wp_enqueue_style(
		'amc-fse-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'amc_fse_enqueue_styles' );



require_once get_theme_file_path( '/inc/utils.php' );

/**
 * Encola assets del popup cuando procede.
 */
function amc_enqueue_popup_assets() {
	if ( is_admin() ) {
		return;
	}

	$options = amc_get_popup_options();
	$enabled = ! empty( $options['enabled'] );
	$message = isset( $options['message'] ) ? trim( (string) $options['message'] ) : '';

	if ( ! $enabled || '' === $message ) {
		return;
	}

	$theme_uri = get_template_directory_uri();
	$theme_dir = get_template_directory();

	wp_enqueue_style(
		'amc-popup',
		$theme_uri . '/assets/popup.css',
		array(),
		filemtime( $theme_dir . '/assets/popup.css' )
	);

	wp_enqueue_script(
		'amc-popup',
		$theme_uri . '/assets/popup.js',
		array(),
		filemtime( $theme_dir . '/assets/popup.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'amc_enqueue_popup_assets' );



/**
 * Registrar nuevo bloque ACF
 */

function eit_register_acf_block(){
	register_block_type( __DIR__ .'/blocks/eitcopy');
}

add_action('init','eit_register_acf_block');



