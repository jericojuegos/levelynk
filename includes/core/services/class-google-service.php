<?php
/**
 * Class Google_Service
 *
 * Adapter for Google Gemini API.
 *
 * @package Levelynk\Core\Services
 */

require_once LEVELYNK_DIR . '/includes/core/interfaces/interface-ai-service.php';

class Levelynk_Google_Service implements Levelynk_AI_Service_Interface {

	/**
	 * API Key.
	 *
	 * @var string
	 */
	private $api_key;

	/**
	 * API Base URL.
	 *
	 * @var string
	 */
	private $api_url = 'https://generativelanguage.googleapis.com/v1beta';

	/**
	 * Constructor.
	 *
	 * @param string $api_key Google API key.
	 */
	public function __construct( $api_key ) {
		$this->api_key = $api_key;
	}

	/**
	 * Get service name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'google';
	}

	/**
	 * Generate text completion.
	 *
	 * @param string $prompt  The prompt.
	 * @param array  $options Options.
	 * @return array|WP_Error
	 */
	public function generate_text( $prompt, $options = array() ) {
		$model = isset( $options['model'] ) ? $options['model'] : 'gemini-2.5-flash';
		$endpoint = "/models/{$model}:generateContent";
		
		$body = array(
			'contents' => array(
				array(
					'parts' => array(
						array(
							'text' => $prompt,
						),
					),
				),
			),
			'generationConfig' => array(
				'temperature' => isset( $options['temperature'] ) ? (float) $options['temperature'] : 0.7,
				'maxOutputTokens' => isset( $options['max_tokens'] ) ? (int) $options['max_tokens'] : 8192,
			),
		);

		$response = $this->request( $endpoint, $body );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		// Debug: Log the full response to see why it's truncated
		error_log( 'Gemini Full Response: ' . json_encode( $response ) );

		// Transform Gemini response to match OpenAI format for compatibility
		if ( isset( $response['candidates'][0]['content']['parts'][0]['text'] ) ) {
			return array(
				'choices' => array(
					array(
						'message' => array(
							'role' => 'assistant',
							'content' => $response['candidates'][0]['content']['parts'][0]['text'],
						),
					),
				),
			);
		}

		return new WP_Error( 'ai_error', __( 'No text generated', 'levelynk' ) );
	}

	/**
	 * Moderate content.
	 *
	 * Note: Google doesn't have a direct moderation API like OpenAI.
	 * We'll use Gemini to analyze content for safety.
	 *
	 * @param string $content Content to moderate.
	 * @return array|WP_Error
	 */
	public function moderate_content( $content ) {
		$prompt = "Analyze the following content for harmful, hateful, violent, sexual, or otherwise inappropriate material. Respond with a JSON object containing 'flagged' (boolean) and 'categories' (array of strings). Content to analyze:\n\n{$content}";
		
		$response = $this->generate_text( $prompt, array( 'temperature' => 0.1 ) );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		// Parse the AI response to extract moderation results
		$text = $response['choices'][0]['message']['content'] ?? '';
		
		// Try to extract JSON from the response
		if ( preg_match( '/\{[^}]*"flagged"[^}]*\}/', $text, $matches ) ) {
			$result = json_decode( $matches[0], true );
			if ( $result ) {
				return array(
					'results' => array(
						array(
							'flagged' => $result['flagged'] ?? false,
							'categories' => $result['categories'] ?? array(),
						),
					),
				);
			}
		}

		// Default to not flagged if we can't parse
		return array(
			'results' => array(
				array(
					'flagged' => false,
					'categories' => array(),
				),
			),
		);
	}

	/**
	 * Generate image.
	 *
	 * Note: Google doesn't have an image generation API in Gemini yet.
	 * This is a placeholder that returns an error.
	 *
	 * @param string $prompt Image prompt.
	 * @param array  $options Options.
	 * @return string|WP_Error Image URL.
	 */
	public function generate_image( $prompt, $options = array() ) {
		return new WP_Error( 
			'not_supported', 
			__( 'Image generation is not supported by Google Gemini API.', 'levelynk' ) 
		);
	}

	/**
	 * Generate embedding.
	 *
	 * @param string $text    Input text.
	 * @param array  $options Options.
	 * @return array|WP_Error Vector.
	 */
	public function generate_embedding( $text, $options = array() ) {
		$model = isset( $options['model'] ) ? $options['model'] : 'text-embedding-004';
		$endpoint = "/models/{$model}:embedContent";
		
		$body = array(
			'content' => array(
				'parts' => array(
					array(
						'text' => $text,
					),
				),
			),
		);

		$response = $this->request( $endpoint, $body );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		return isset( $response['embedding']['values'] ) ? $response['embedding']['values'] : new WP_Error( 'ai_error', __( 'No embedding generated', 'levelynk' ) );
	}

	/**
	 * Make API Request.
	 *
	 * @param string $endpoint API Endpoint.
	 * @param array  $body     Request body.
	 * @return array|WP_Error
	 */
	private function request( $endpoint, $body ) {
		if ( empty( $this->api_key ) ) {
			return new WP_Error( 'missing_key', __( 'Google API Key is missing.', 'levelynk' ) );
		}

		$url = $this->api_url . $endpoint . '?key=' . $this->api_key;

		$args = array(
			'body'    => json_encode( $body ),
			'headers' => array(
				'Content-Type' => 'application/json',
			),
			'timeout' => 60,
		);

		$response = wp_remote_post( $url, $args );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		$data = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( $code !== 200 ) {
			$message = isset( $data['error']['message'] ) ? $data['error']['message'] : __( 'Unknown AI Error', 'levelynk' );
			return new WP_Error( 'api_error', $message, array( 'status' => $code ) );
		}

		return $data;
	}
}
