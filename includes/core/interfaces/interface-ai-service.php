<?php
/**
 * Interface AI_Service_Interface
 *
 * Defines the contract for all AI service providers.
 *
 * @package Levelynk\Core\Interfaces
 */

interface Levelynk_AI_Service_Interface {

    /**
     * Generate text completion.
     *
     * @param string $prompt  The input prompt.
     * @param array  $options Optional parameters (temperature, max_tokens, etc.).
     * @return array|WP_Error Response data or error.
     */
    public function generate_text( $prompt, $options = array() );

    /**
     * Moderate content for sensitive or prohibited material.
     *
     * @param string $content The text to analyze.
     * @return array|WP_Error Moderation result.
     */
    public function moderate_content( $content );

    /**
     * Generate an image based on a text prompt.
     *
     * @param string $prompt  The image description.
     * @param array  $options Size and quality options.
     * @return string|WP_Error Image URL or error.
     */
    public function generate_image( $prompt, $options = array() );

    /**
     * Generate an embedding vector for text.
     *
     * @param string $text    The input text.
     * @param array  $options Optional parameters.
     * @return array|WP_Error Vector array or error.
     */
    public function generate_embedding( $text, $options = array() );

    /**
     * Get the service name.
     *
     * @return string
     */
    public function get_name();
}
