<?php
/**
 * Página de ajustes del plugin EIT Block IA.
 *
 * @package Eit_Block_Ia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gestiona la página de opciones del plugin en el panel de administración.
 */
class Eit_Block_Ia_Settings {

	private static ?self $instance = null;

	private const OPTION_GROUP = 'eit_block_ia_options';
	private const OPTION_PAGE  = 'eit-block-ia';
	private const CAPABILITY   = 'manage_options';

	/**
	 * Constructor privado — patrón Singleton.
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
		add_action( 'wp_ajax_eit_block_ia_test_connection', array( $this, 'ajax_test_connection' ) );
	}

	/**
	 * Devuelve la instancia única de la clase.
	 */
	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Registra la página bajo Ajustes.
	 */
	public function add_menu_page(): void {
		add_options_page(
			__( 'EIT Block IA', 'eit-block-ia' ),
			__( 'EIT IA', 'eit-block-ia' ),
			self::CAPABILITY,
			self::OPTION_PAGE,
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Registra las opciones y sus secciones/campos.
	 */
	public function register_settings(): void {
		register_setting(
			self::OPTION_GROUP,
			'eit_block_ia_api_key',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);

		register_setting(
			self::OPTION_GROUP,
			'eit_block_ia_instructions',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'default'           => '',
			)
		);

		register_setting(
			self::OPTION_GROUP,
			'eit_block_ia_max_tokens',
			array(
				'type'              => 'integer',
				'sanitize_callback' => array( $this, 'sanitize_max_tokens' ),
				'default'           => 300,
			)
		);

		register_setting(
			self::OPTION_GROUP,
			'eit_block_ia_model',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_model' ),
				'default'           => 'claude-haiku-4-5-20251001',
			)
		);

		// Sección: Configuración de la API.
		add_settings_section(
			'eit_block_ia_section_api',
			__( 'Configuración de la API', 'eit-block-ia' ),
			'__return_false',
			self::OPTION_PAGE
		);

		// Sección: Comportamiento del chat.
		add_settings_section(
			'eit_block_ia_section_behavior',
			__( 'Comportamiento del chat', 'eit-block-ia' ),
			'__return_false',
			self::OPTION_PAGE
		);

		add_settings_field(
			'eit_block_ia_api_key',
			__( 'API Key de Claude', 'eit-block-ia' ),
			array( $this, 'field_api_key' ),
			self::OPTION_PAGE,
			'eit_block_ia_section_api'
		);

		add_settings_field(
			'eit_block_ia_model',
			__( 'Modelo de Claude', 'eit-block-ia' ),
			array( $this, 'field_model' ),
			self::OPTION_PAGE,
			'eit_block_ia_section_api'
		);

		add_settings_field(
			'eit_block_ia_instructions',
			__( 'Instrucciones del sistema', 'eit-block-ia' ),
			array( $this, 'field_instructions' ),
			self::OPTION_PAGE,
			'eit_block_ia_section_behavior'
		);

		add_settings_field(
			'eit_block_ia_max_tokens',
			__( 'Tokens máximos por respuesta', 'eit-block-ia' ),
			array( $this, 'field_max_tokens' ),
			self::OPTION_PAGE,
			'eit_block_ia_section_behavior'
		);
	}

	// -------------------------------------------------------------------------
	// Sanitize callbacks.
	// -------------------------------------------------------------------------

	/**
	 * Fuerza el valor entre 50 y 2000 tokens.
	 *
	 * @param mixed $value Valor enviado.
	 */
	public function sanitize_max_tokens( mixed $value ): int {
		$value = absint( $value );

		return max( 50, min( 2000, $value ) );
	}

	/**
	 * Solo acepta modelos de la lista permitida.
	 *
	 * @param mixed $value Valor enviado.
	 */
	public function sanitize_model( mixed $value ): string {
		$allowed = array_keys( $this->get_available_models() );

		if ( in_array( $value, $allowed, true ) ) {
			return $value;
		}

		return 'claude-haiku-4-5-20251001';
	}

	// -------------------------------------------------------------------------
	// Renderizado de campos.
	// -------------------------------------------------------------------------

	/** Render: campo API Key. */
	public function field_api_key(): void {
		$value = get_option( 'eit_block_ia_api_key', '' );
		?>
		<input
			type="password"
			id="eit_block_ia_api_key"
			name="eit_block_ia_api_key"
			value="<?php echo esc_attr( $value ); ?>"
			class="regular-text"
			autocomplete="new-password"
		/>
		<button type="button" id="eit-block-ia-test-btn" class="button button-secondary" style="margin-left:8px">
			<?php esc_html_e( 'Probar conexión', 'eit-block-ia' ); ?>
		</button>
		<span id="eit-block-ia-test-result" style="margin-left:10px;font-weight:600"></span>
		<p class="description">
			<?php esc_html_e( 'Introduce tu API Key de Anthropic. Disponible en console.anthropic.com.', 'eit-block-ia' ); ?>
		</p>
		<?php
	}

	/** Render: selector de modelo. */
	public function field_model(): void {
		$value  = get_option( 'eit_block_ia_model', 'claude-haiku-4-5-20251001' );
		$models = $this->get_available_models();
		?>
		<select id="eit_block_ia_model" name="eit_block_ia_model">
			<?php foreach ( $models as $id => $label ) : ?>
				<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $value, $id ); ?>>
					<?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<p class="description">
			<?php esc_html_e( 'Haiku: rápido y económico. Sonnet: equilibrado. Opus: máxima capacidad (mayor coste).', 'eit-block-ia' ); ?>
		</p>
		<?php
	}

	/** Render: campo instrucciones (system prompt). */
	public function field_instructions(): void {
		$value = get_option( 'eit_block_ia_instructions', '' );
		?>
		<textarea
			id="eit_block_ia_instructions"
			name="eit_block_ia_instructions"
			rows="7"
			class="large-text code"
		><?php echo esc_textarea( $value ); ?></textarea>
		<p class="description">
			<?php
			esc_html_e(
				'System prompt: define el contexto y las reglas que Claude debe seguir. Sé conciso para reducir el consumo de tokens. Ejemplo: "Eres un asistente de soporte para clientes de [empresa]. Solo responde preguntas sobre nuestros servicios. Responde en español, de forma breve y amable."',
				'eit-block-ia'
			);
			?>
		</p>
		<?php
	}

	/** Render: campo tokens máximos. */
	public function field_max_tokens(): void {
		$value = (int) get_option( 'eit_block_ia_max_tokens', 300 );
		?>
		<input
			type="number"
			id="eit_block_ia_max_tokens"
			name="eit_block_ia_max_tokens"
			value="<?php echo esc_attr( $value ); ?>"
			min="50"
			max="2000"
			step="50"
			class="small-text"
		/>
		<span style="margin-left:4px">tokens</span>
		<p class="description">
			<?php esc_html_e( 'Número máximo de tokens en cada respuesta (50–2000). Valores bajos reducen el coste. Recomendado para chat de soporte: 300–500.', 'eit-block-ia' ); ?>
		</p>
		<?php
	}

	// -------------------------------------------------------------------------
	// Helpers.
	// -------------------------------------------------------------------------

	/**
	 * Lista de modelos disponibles.
	 *
	 * @return array<string,string>
	 */
	private function get_available_models(): array {
		return array(
			'claude-haiku-4-5-20251001' => __( 'Claude Haiku 4.5 — Rápido y económico (recomendado)', 'eit-block-ia' ),
			'claude-sonnet-4-6'         => __( 'Claude Sonnet 4.6 — Equilibrado', 'eit-block-ia' ),
			'claude-opus-4-7'           => __( 'Claude Opus 4.7 — Máxima capacidad', 'eit-block-ia' ),
		);
	}

	// -------------------------------------------------------------------------
	// Enqueue assets de administración.
	// -------------------------------------------------------------------------

	/**
	 * Solo carga el script en la página de ajustes del plugin.
	 *
	 * @param string $hook Sufijo del hook de la página actual.
	 */
	public function enqueue_admin_scripts( string $hook ): void {
		if ( 'settings_page_eit-block-ia' !== $hook ) {
			return;
		}

		wp_enqueue_script(
			'eit-block-ia-admin',
			EIT_BLOCK_IA_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			EIT_BLOCK_IA_VERSION,
			true
		);

		wp_localize_script(
			'eit-block-ia-admin',
			'eitBlockIaAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'eit_block_ia_admin' ),
				'i18n'    => array(
					'testing' => __( 'Probando conexión…', 'eit-block-ia' ),
					'success' => __( '✓ Conexión correcta', 'eit-block-ia' ),
					'error'   => __( '✗ Error: ', 'eit-block-ia' ),
				),
			)
		);
	}

	// -------------------------------------------------------------------------
	// AJAX: probar conexión.
	// -------------------------------------------------------------------------

	/**
	 * Realiza una petición mínima a Claude para comprobar que la API Key es válida.
	 */
	public function ajax_test_connection(): void {
		check_ajax_referer( 'eit_block_ia_admin', 'nonce' );

		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_send_json_error( array( 'message' => __( 'Sin permisos.', 'eit-block-ia' ) ) );
		}

		$api_key = sanitize_text_field( wp_unslash( $_POST['api_key'] ?? '' ) );
		$model   = sanitize_text_field( wp_unslash( $_POST['model'] ?? 'claude-haiku-4-5-20251001' ) );

		if ( empty( $api_key ) ) {
			wp_send_json_error( array( 'message' => __( 'Introduce una API Key.', 'eit-block-ia' ) ) );
		}

		$response = wp_remote_post(
			'https://api.anthropic.com/v1/messages',
			array(
				'headers' => array(
					'x-api-key'         => $api_key,
					'anthropic-version' => '2023-06-01',
					'content-type'      => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'model'      => $model,
						'max_tokens' => 5,
						'messages'   => array(
							array(
								'role'    => 'user',
								'content' => 'Hi',
							),
						),
					)
				),
				'timeout' => 15,
			)
		);

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( array( 'message' => $response->get_error_message() ) );
		}

		$code = (int) wp_remote_retrieve_response_code( $response );

		if ( 200 === $code ) {
			wp_send_json_success( array( 'message' => __( 'Conexión correcta.', 'eit-block-ia' ) ) );
		}

		$body    = json_decode( wp_remote_retrieve_body( $response ), true );
		$message = $body['error']['message'] ?? __( 'Error desconocido.', 'eit-block-ia' );

		wp_send_json_error( array( 'message' => $message ) );
	}

	// -------------------------------------------------------------------------
	// Render página de ajustes.
	// -------------------------------------------------------------------------

	/** Renderiza la página de opciones. */
	public function render_settings_page(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'Sin permisos suficientes.', 'eit-block-ia' ) );
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'EIT Block IA — Configuración', 'eit-block-ia' ); ?></h1>
			<p>
				<?php esc_html_e( 'Configura la conexión con la API de Claude (Anthropic) y el comportamiento del chat flotante.', 'eit-block-ia' ); ?>
			</p>
			<hr />
			<form method="post" action="options.php">
				<?php
				settings_fields( self::OPTION_GROUP );
				do_settings_sections( self::OPTION_PAGE );
				submit_button( __( 'Guardar cambios', 'eit-block-ia' ) );
				?>
			</form>
		</div>
		<?php
	}
}
