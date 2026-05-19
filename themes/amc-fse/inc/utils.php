<?php
/**
 * Utilidades del tema AMC.
 *
 * @package AMC
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Obtiene los ajustes del popup.
 *
 * @return array<string, mixed>
 */
function amc_get_popup_options() {
	$defaults = array(
		'enabled' => 0,
		'delay'   => 3,
		'message' => '',
	);

	$options = get_option( 'amc_popup_options', array() );

	if ( ! is_array( $options ) ) {
		$options = array();
	}

	return wp_parse_args( $options, $defaults );
}

/**
 * Sanitiza los ajustes del popup.
 *
 * @param array<string, mixed> $input Datos recibidos desde ajustes.
 * @return array<string, mixed>
 */
function amc_sanitize_popup_options( $input ) {
	$sanitized = array();

	$sanitized['enabled'] = isset( $input['enabled'] ) ? 1 : 0;
	$sanitized['delay']   = isset( $input['delay'] ) ? max( 0, absint( $input['delay'] ) ) : 0;
	$sanitized['message'] = isset( $input['message'] ) ? sanitize_text_field( $input['message'] ) : '';

	return $sanitized;
}

/**
 * Registra los ajustes del popup.
 */
function amc_register_popup_settings() {
	register_setting(
		'amc_popup_settings_group',
		'amc_popup_options',
		array(
			'sanitize_callback' => 'amc_sanitize_popup_options',
		)
	);

	add_settings_section(
		'amc_popup_settings_section',
		__( 'Configuracion del popup', 'amc' ),
		'__return_false',
		'amc-popup-settings'
	);

	add_settings_field(
		'amc_popup_enabled',
		__( 'Activar funcionalidad', 'amc' ),
		'amc_render_popup_enabled_field',
		'amc-popup-settings',
		'amc_popup_settings_section'
	);

	add_settings_field(
		'amc_popup_delay',
		__( 'Segundos de espera', 'amc' ),
		'amc_render_popup_delay_field',
		'amc-popup-settings',
		'amc_popup_settings_section'
	);

	add_settings_field(
		'amc_popup_message',
		__( 'Texto del popup', 'amc' ),
		'amc_render_popup_message_field',
		'amc-popup-settings',
		'amc_popup_settings_section'
	);
}
add_action( 'admin_init', 'amc_register_popup_settings' );

/**
 * Campo checkbox para activar popup.
 */
function amc_render_popup_enabled_field() {
	$options = amc_get_popup_options();
	?>
	<label for="amc_popup_enabled">
		<input
			type="checkbox"
			id="amc_popup_enabled"
			name="amc_popup_options[enabled]"
			value="1"
			<?php checked( 1, (int) $options['enabled'] ); ?>
		/>
		<?php esc_html_e( 'Mostrar popup en el frontend', 'amc' ); ?>
	</label>
	<?php
}

/**
 * Campo numerico para segundos de espera.
 */
function amc_render_popup_delay_field() {
	$options = amc_get_popup_options();
	?>
	<input
		type="number"
		id="amc_popup_delay"
		name="amc_popup_options[delay]"
		min="0"
		step="1"
		value="<?php echo esc_attr( (string) $options['delay'] ); ?>"
	/>
	<p class="description"><?php esc_html_e( 'Tiempo en segundos antes de mostrar el popup.', 'amc' ); ?></p>
	<?php
}

/**
 * Campo de texto para mensaje.
 */
function amc_render_popup_message_field() {
	$options = amc_get_popup_options();
	?>
	<input
		type="text"
		id="amc_popup_message"
		name="amc_popup_options[message]"
		class="regular-text"
		value="<?php echo esc_attr( (string) $options['message'] ); ?>"
	/>
	<p class="description"><?php esc_html_e( 'Texto que se mostrara dentro del popup.', 'amc' ); ?></p>
	<?php
}

/**
 * Añade la pagina de opciones al menu Ajustes.
 */
function amc_add_popup_options_page() {
	add_options_page(
		__( 'AMC Popup', 'amc' ),
		__( 'AMC Popup', 'amc' ),
		'manage_options',
		'amc-popup-settings',
		'amc_render_popup_options_page'
	);
}
add_action( 'admin_menu', 'amc_add_popup_options_page' );

/**
 * Render de la pagina de opciones.
 */
function amc_render_popup_options_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'AMC Popup', 'amc' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'amc_popup_settings_group' );
			do_settings_sections( 'amc-popup-settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Imprime el popup en el frontend si esta activado.
 */
function amc_render_frontend_popup() {
	if ( is_admin() ) {
		return;
	}

	$options = amc_get_popup_options();
	$enabled = ! empty( $options['enabled'] );
	$message = isset( $options['message'] ) ? trim( (string) $options['message'] ) : '';
	$delay   = isset( $options['delay'] ) ? max( 0, absint( $options['delay'] ) ) : 0;

	if ( ! $enabled || '' === $message ) {
		return;
	}
	?>
	<div id="amc-popup-overlay" data-delay="<?php echo esc_attr( (string) $delay ); ?>">
		<div id="amc-popup-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Aviso', 'amc' ); ?>">
			<p><?php echo esc_html( $message ); ?></p>
			<button type="button" id="amc-popup-close"><?php esc_html_e( 'Cerrar', 'amc' ); ?></button>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'amc_render_frontend_popup' );
