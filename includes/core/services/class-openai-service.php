<?php
/**
 * Class Open_AI_Service
 *
 * Adapter for OpenAI API.
 *
 * @package Levelynk\Core\Services
 */

require_once LEVELYNK_DIR . '/includes/core/interfaces/interface-ai-service.php';

class Levelynk_Open_AI_Service implements Levelynk_AI_Service_Interface {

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
    private $api_url = 'https://api.openai.com/v1';

    /**
     * Constructor.
     *
     * @param string $api_key OpenAI API key.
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
        return 'openai';
    }

    /**
     * Generate text completion (Chat Completion).
     *
     * @param string $prompt  The prompt.
     * @param array  $options Options.
     * @return array|WP_Error
     */
    public function generate_text( $prompt, $options = array() ) {
        $endpoint = '/chat/completions';
        
        $body = array(
            'model'       => isset( $options['model'] ) ? $options['model'] : 'gpt-4o-mini',
            'messages'    => array(
                array(
                    'role'    => 'user',
                    'content' => $prompt,
                ),
            ),
            'temperature' => isset( $options['temperature'] ) ? (float) $options['temperature'] : 0.7,
        );

        return $this->request( $endpoint, $body );
    }

    /**
     * Moderate content.
     *
     * @param string $content Content to moderate.
     * @return array|WP_Error
     */
    public function moderate_content( $content ) {
        $endpoint = '/moderations';
        
        $body = array(
            'input' => $content,
        );

        return $this->request( $endpoint, $body );
    }

    /**
     * Generate image (DALL-E).
     *
     * @param string $prompt Image prompt.
     * @param array  $options Options.
     * @return string|WP_Error Image URL.
     */
    public function generate_image( $prompt, $options = array() ) {
        $endpoint = '/images/generations';
        
        $body = array(
            'prompt' => $prompt,
            'n'      => 1,
            'size'   => isset( $options['size'] ) ? $options['size'] : '1024x1024',
        );

        $response = $this->request( $endpoint, $body );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        return isset( $response['data'][0]['url'] ) ? $response['data'][0]['url'] : new WP_Error( 'ai_error', 'No image generated' );
    }

    /**
     * Generate embedding.
     *
     * @param string $text    Input text.
     * @param array  $options Options.
     * @return array|WP_Error Vector.
     */
    public function generate_embedding( $text, $options = array() ) {
        $endpoint = '/embeddings';
        
        $body = array(
            'input' => $text,
            'model' => isset( $options['model'] ) ? $options['model'] : 'text-embedding-3-small',
        );

        $response = $this->request( $endpoint, $body );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        return isset( $response['data'][0]['embedding'] ) ? $response['data'][0]['embedding'] : new WP_Error( 'ai_error', 'No embedding generated' );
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
            return new WP_Error( 'missing_key', __( 'OpenAI API Key is missing.', 'levelynk' ) );
        }

        $args = array(
            'body'    => json_encode( $body ),
            'headers' => array(
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_key,
            ),
            'timeout' => 60,
        );

        $response = wp_remote_post( $this->api_url . $endpoint, $args );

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
