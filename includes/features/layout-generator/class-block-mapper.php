<?php
/**
 * Class Levelynk_Block_Mapper
 *
 * Converts AI JSON output into WordPress Block structures.
 *
 * @package Levelynk\Features\LayoutGenerator
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Block_Mapper {

    /**
     * Map JSON string to Block Array.
     *
     * @param string $json_content JSON string from AI.
     * @return array|WP_Error
     */
    public static function map( $json_content ) {
        // 1. Clean JSON (AI sometimes wraps in markdown ```json ... ```)
        $clean_json = self::clean_json( $json_content );
        
        // Debug logging
        error_log( 'Block Mapper - Raw JSON Length: ' . strlen( $json_content ) );
        error_log( 'Block Mapper - Raw JSON: ' . substr( $json_content, 0, 2000 ) );
        error_log( 'Block Mapper - Clean JSON Length: ' . strlen( $clean_json ) );
        error_log( 'Block Mapper - Clean JSON: ' . substr( $clean_json, 0, 2000 ) );
        
        $data       = json_decode( $clean_json, true );

        if ( json_last_error() !== JSON_ERROR_NONE ) {
            error_log( 'Block Mapper - JSON Error: ' . json_last_error_msg() );
            return new WP_Error( 'invalid_json', __( 'AI returned invalid JSON.', 'levelynk' ) );
        }

        if ( ! isset( $data['sections'] ) || ! is_array( $data['sections'] ) ) {
            return array(); // Return empty if structure doesn't match
        }

        $blocks = array();

        foreach ( $data['sections'] as $section ) {
            $blocks[] = self::map_section( $section );
        }

        // Return flat list of blocks
        return $blocks;
    }

    /**
     * Map a single section to a block.
     * 
     * Since Gemini returns proper WordPress block JSON structure,
     * we pass it through directly, just normalizing the format.
     *
     * @param array $section Section data.
     * @return array Block attributes.
     */
    private static function map_section( $section ) {
        // Get block type - support both 'type' and 'blockName'
        $block_name = isset( $section['type'] ) ? $section['type'] : 
                     ( isset( $section['blockName'] ) ? $section['blockName'] : 'core/group' );
        
        // Get attributes - support both 'attrs' and 'attributes'
        $attrs = isset( $section['attrs'] ) ? $section['attrs'] : 
                ( isset( $section['attributes'] ) ? $section['attributes'] : array() );
        
        // Recursively process inner blocks
        $inner_blocks = array();
        if ( isset( $section['innerBlocks'] ) && is_array( $section['innerBlocks'] ) ) {
            foreach ( $section['innerBlocks'] as $inner_block ) {
                $inner_blocks[] = self::map_section( $inner_block );
            }
        }
        
        return array(
            'blockName'   => $block_name,
            'attrs'       => $attrs,
            'innerBlocks' => $inner_blocks,
        );
    }

    /**
     * Create columns from items.
     *
     * @param array $items List of items.
     * @return array InnerBlocks.
     */
    private static function create_columns( $items ) {
        $columns = array();

        foreach ( $items as $item ) {
            $columns[] = array(
                'blockName' => 'core/column',
                'innerBlocks' => array(
                    array(
                        'blockName' => 'core/heading',
                        'attrs'     => array(
                            'content' => isset( $item['title'] ) ? $item['title'] : 'Feature',
                            'level'   => 3,
                        ),
                    ),
                    array(
                        'blockName' => 'core/paragraph',
                        'attrs'     => array(
                            'content' => isset( $item['description'] ) ? $item['description'] : 'Description',
                        ),
                    ),
                ),
            );
        }

        return $columns;
    }

    /**
     * Clean markdown code blocks from JSON string.
     *
     * @param string $string Raw string.
     * @return string Clean JSON.
     */
    private static function clean_json( $string ) {
        $string = trim( $string );
        
        // Remove opening markdown markers
        if ( strpos( $string, '```json' ) === 0 ) {
            $string = substr( $string, 7 ); // Remove ```json
        } elseif ( strpos( $string, '```' ) === 0 ) {
            $string = substr( $string, 3 ); // Remove ```
        }
        
        // Remove closing markdown markers
        if ( substr( $string, -3 ) === '```' ) {
            $string = substr( $string, 0, -3 );
        }
        
        // Sanitize control characters that break JSON parsing
        // Replace literal newlines/tabs inside strings with escaped versions
        $string = preg_replace( '/[\x00-\x1F\x7F]/u', '', $string );
        
        return trim( $string );
    }
}
