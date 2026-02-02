<?php
/**
 * Class Levelynk_Demo_Generator
 *
 * Logic for generating demo content using AI.
 *
 * @package Levelynk\Features\DemoContent
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Demo_Generator {

    /**
     * Generate Content.
     *
     * @param string $site_type Site Type.
     * @param string $topic     Site Topic.
     * @return array Result stats.
     */
    public function generate( $site_type, $topic ) {
        // 1. Get AI Content Suggestions
        $ai_engine = Levelynk_AI_Engine::get_instance();
        
        if ( $ai_engine->is_ready() ) {
            $content_plan = $this->get_ai_content_plan( $ai_engine->get_service(), $site_type, $topic );
            
            if ( ! is_wp_error( $content_plan ) ) {
                 // Create Pages
                 $pages = isset( $content_plan['pages'] ) ? $content_plan['pages'] : array();
                 $posts = isset( $content_plan['posts'] ) ? $content_plan['posts'] : array();
                 
                 $page_count = $this->create_posts( $pages, 'page' );
                 $post_count = $this->create_posts( $posts, 'post' );
                 
                 return array(
                     'pages_created' => $page_count,
                     'posts_created' => $post_count,
                     'message'       => sprintf( __( 'Successfully created %d pages and %d posts for %s.', 'levelynk' ), $page_count, $post_count, $topic ),
                 );
            }
        }

        return new WP_Error( 'ai_error', __( 'Could not generate content plan.', 'levelynk' ) );
    }

    /**
     * Get Content Plan from AI.
     *
     * @param Levelynk_AI_Service_Interface $service AI Service.
     * @param string                        $site_type Site Type.
     * @param string                        $topic     Site Topic.
     * @return array|WP_Error
     */
    private function get_ai_content_plan( $service, $site_type, $topic ) {
        $prompt = "Create a content plan for a WordPress site.
        Site Type: {$site_type}
        Topic: {$topic}
        Return JSON structure:
        {
            \"pages\": [
                { \"title\": \"Home\", \"content\": \"...HTML content...\" },
                { \"title\": \"About\", \"content\": \"...HTML content...\" }
            ],
            \"posts\": [
                { \"title\": \"Blog Post 1\", \"content\": \"...HTML...\" }
            ]
        }
        Make the content realistic and relevant to the topic. Limit content to 3 paragraphs per item. Return ONLY valid JSON.";

        $response = $service->generate_text( $prompt, array(
            'model' => 'gpt-4o-mini',
            'temperature' => 0.7,
        ) );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        $json = isset( $response['choices'][0]['message']['content'] ) ? $response['choices'][0]['message']['content'] : '';
        
        // Clean JSON
        $json = preg_replace( '/^```json/', '', $json );
        $json = preg_replace( '/```$/', '', $json );
        $json = trim( $json );

        return json_decode( $json, true );
    }

    /**
     * Create posts from array.
     *
     * @param array  $items List of items.
     * @param string $type  Post type.
     * @return int Count created.
     */
    private function create_posts( $items, $type = 'post' ) {
        $count = 0;
        foreach ( $items as $item ) {
            $post_data = array(
                'post_title'   => sanitize_text_field( $item['title'] ),
                'post_content' => wp_kses_post( $item['content'] ),
                'post_status'  => 'publish',
                'post_type'    => $type,
                'post_author'  => get_current_user_id(),
            );

            $id = wp_insert_post( $post_data );
            if ( ! is_wp_error( $id ) ) {
                $count++;
            }
        }
        return $count;
    }
}
