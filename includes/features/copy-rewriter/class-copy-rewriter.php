<?php
/**
 * Class Levelynk_Copy_Rewriter
 *
 * Logic for AI text rewriting.
 *
 * @package Levelynk\Features\CopyRewriter
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Copy_Rewriter {

    /**
     * Process text.
     *
     * @param string $text Original text.
     * @param string $tone Desired tone.
     * @param string $mode Operation mode.
     * @return array Result.
     */
    public function process( $text, $tone, $mode ) {
        $ai_engine = Levelynk_AI_Engine::get_instance();
        
        if ( ! $ai_engine->is_ready() ) {
            return new WP_Error( 'ai_not_ready', __( 'AI Engine is not configured.', 'levelynk' ) );
        }

        $prompt = $this->build_prompt( $text, $tone, $mode );
        $service = $ai_engine->get_service();

        $response = $service->generate_text( $prompt, array(
            'model' => 'gpt-4o-mini',
            'temperature' => 0.7,
        ) );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        $rewritten = isset( $response['choices'][0]['message']['content'] ) ? $response['choices'][0]['message']['content'] : '';

        return array(
            'rewritten_text' => trim( $rewritten ),
            'original_text'  => $text,
        );
    }

    /**
     * Build Prompt.
     *
     * @param string $text Original text.
     * @param string $tone Desired tone.
     * @param string $mode Mode.
     * @return string
     */
    private function build_prompt( $text, $tone, $mode ) {
        switch ( $mode ) {
            case 'grammar':
                return "Correct the grammar and spelling of the following text. Do not change the tone or style.\n\nText: \"{$text}\"";
            
            case 'summary':
                return "Summarize the following text in a {$tone} tone.\n\nText: \"{$text}\"";

            case 'expand':
                return "Expand on the following text, adding more detail and context in a {$tone} tone.\n\nText: \"{$text}\"";

            case 'rewrite':
            default:
                return "Rewrite the following text to be more {$tone}. Keep the same meaning but change the style.\n\nText: \"{$text}\"";
        }
    }
}
