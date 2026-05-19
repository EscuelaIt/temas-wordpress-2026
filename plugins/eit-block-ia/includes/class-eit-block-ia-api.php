<?php
/**
 * Endpoint REST que actúa como proxy seguro hacia la API de mensajes de Claude.
 *
 * La API Key nunca se expone al frontend: reside únicamente en la base de datos
 * de WordPress y se usa server-side en cada petición.
 *
 * @package Eit_Block_Ia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra y gestiona la ruta REST del chat.
 */
class Eit_Block_Ia_Api {

	private static ?self $instance = null;

	private const REST_NAMESPACE = 'eit-block-ia/v1';
	private const RATE_LIMIT     = 20;
	private const RATE_WINDOW    = HOUR_IN_SECONDS;

	private function __construct() {}

	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Registra la ruta REST /chat.
	 */
	public function register_routes(): void {
		register_rest_route(
			self::REST_NAMESPACE,
			'/chat',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_chat' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'message' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
						'validate_callback' => static function ( string $value ): bool {
							$trimmed = trim( $value );

							return '' !== $trimmed && mb_strlen( $trimmed ) <= 1000;
						},
					),
				),
			)
		);
	}

	/**
	 * Procesa una petición de chat y devuelve la respuesta de Claude.
	 *
	 * @param WP_REST_Request $request La petición entrante.
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle_chat( WP_REST_Request $request ) {
		// Comprobación de límite de tasa por IP.
		$ip_hash  = md5( $this->get_client_ip() );
		$rate_key = 'eit_ia_rate_' . $ip_hash;
		$count    = (int) get_transient( $rate_key );

		if ( $count >= self::RATE_LIMIT ) {
			return new WP_Error(
				'rate_limit_exceeded',
				__( 'Demasiadas solicitudes. Inténtalo más tarde.', 'eit-block-ia' ),
				array( 'status' => 429 )
			);
		}

		// Recuperar ajustes almacenados.
		$api_key      = (string) get_option( 'eit_block_ia_api_key', '' );
		$instructions = (string) get_option( 'eit_block_ia_instructions', '' );
		$max_tokens   = (int) get_option( 'eit_block_ia_max_tokens', 300 );
		$model        = (string) get_option( 'eit_block_ia_model', 'claude-haiku-4-5-20251001' );

		if ( empty( $api_key ) || empty( $instructions ) ) {
			return new WP_Error(
				'not_configured',
				__( 'El asistente no está configurado.', 'eit-block-ia' ),
				array( 'status' => 503 )
			);
		}

		$message = $request->get_param( 'message' );

		// Llamada a la API de Claude.
		$claude_response = wp_remote_post(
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
						'max_tokens' => $max_tokens,
						'system'     => $instructions,
						'messages'   => array(
							array(
								'role'    => 'user',
								'content' => $message,
							),
						),
					)
				),
				'timeout' => 30,
			)
		);

		if ( is_wp_error( $claude_response ) ) {
			return new WP_Error(
				'claude_connection_error',
				$claude_response->get_error_message(),
				array( 'status' => 502 )
			);
		}

		$status_code   = (int) wp_remote_retrieve_response_code( $claude_response );
		$response_body = json_decode( wp_remote_retrieve_body( $claude_response ), true );

		if ( 200 !== $status_code ) {
			$error_msg = $response_body['error']['message'] ?? __( 'Error en la API de Claude.', 'eit-block-ia' );

			return new WP_Error(
				'claude_api_error',
				$error_msg,
				array( 'status' => 502 )
			);
		}

		$response_text = $response_body['content'][0]['text'] ?? '';

		if ( '' === $response_text ) {
			return new WP_Error(
				'empty_response',
				__( 'Respuesta vacía de Claude.', 'eit-block-ia' ),
				array( 'status' => 502 )
			);
		}

		// Incrementar contador de tasa.
		if ( 0 === $count ) {
			set_transient( $rate_key, 1, self::RATE_WINDOW );
		} else {
			set_transient( $rate_key, $count + 1, self::RATE_WINDOW );
		}

		return rest_ensure_response(
			array(
				'response' => $response_text,
			)
		);
	}

	/**
	 * Obtiene la IP real del cliente teniendo en cuenta proxies habituales.
	 */
	private function get_client_ip(): string {
		$headers = array(
			'HTTP_CF_CONNECTING_IP',
			'HTTP_X_FORWARDED_FOR',
			'HTTP_X_REAL_IP',
			'REMOTE_ADDR',
		);

		foreach ( $headers as $header ) {
			if ( ! empty( $_SERVER[ $header ] ) ) {
				$ip = sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) );
				$ip = trim( explode( ',', $ip )[0] );

				if ( rest_is_ip_address( $ip ) ) {
					return $ip;
				}
			}
		}

		return '0.0.0.0';
	}
}
