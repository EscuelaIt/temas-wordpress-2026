<?php
/**
 * Render del bloque EIT IA Chat.
 *
 * En este contexto están disponibles como variables:
 *   $attributes (array)  — atributos del bloque.
 *   $content    (string) — contenido interior del bloque.
 *   $block      (WP_Block) — instancia del bloque.
 *
 * @package Eit_Block_Ia
 */

// Solo renderiza si la API Key y las instrucciones están configuradas.
$eit_api_key      = get_option( 'eit_block_ia_api_key', '' );
$eit_instructions = get_option( 'eit_block_ia_instructions', '' );

if ( empty( $eit_api_key ) || empty( $eit_instructions ) ) {
	return;
}

$eit_placeholder = isset( $attributes['placeholder'] )
	? wp_strip_all_tags( $attributes['placeholder'] )
	: __( 'Escribe tus dudas', 'eit-block-ia' );

// Datos serializados en JSON para que el viewScript los consuma.
$eit_config = wp_json_encode(
	array(
		'restUrl'     => esc_url_raw( rest_url( 'eit-block-ia/v1/chat' ) ),
		'nonce'       => wp_create_nonce( 'wp_rest' ),
		'placeholder' => $eit_placeholder,
		'i18n'        => array(
			'send'       => __( 'Enviar', 'eit-block-ia' ),
			'thinking'   => __( 'Pensando…', 'eit-block-ia' ),
			'error'      => __( 'Error al conectar. Inténtalo de nuevo.', 'eit-block-ia' ),
			'closeLabel' => __( 'Cerrar chat', 'eit-block-ia' ),
			'inputLabel' => __( 'Escribe tu pregunta', 'eit-block-ia' ),
			'welcome'    => __( '¡Hola! ¿En qué puedo ayudarte?', 'eit-block-ia' ),
		),
	)
);
?>
<div
	class="eit-ia-data"
	data-config="<?php echo esc_attr( $eit_config ); ?>"
	hidden
	aria-hidden="true"
></div>
