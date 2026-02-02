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
        $data       = json_decode( $clean_json, true );

        if ( json_last_error() !== JSON_ERROR_NONE ) {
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
     * @param array $section Section data.
     * @return array Block attributes.
     */
    private static function map_section( $section ) {
        $type = isset( $section['type'] ) ? $section['type'] : 'core/group';

        // Basic mapping logic (Expand this with detailed block attribute mapping)
        switch ( $type ) {
            case 'hero':
            case 'core/cover':
                return array(
                    'blockName' => 'core/cover',
                    'attrs'     => array(
                        'overlayColor' => 'black',
                        'dimRatio'     => 50,
                        'align'        => 'full',
                    ),
                    'innerBlocks' => array(
                        array(
                            'blockName' => 'core/heading',
                            'attrs'     => array(
                                'content'   => isset( $section['title'] ) ? $section['title'] : 'Welcome',
                                'textAlign' => 'center',
                                'level'     => 1,
                            ),
                        ),
                        array(
                            'blockName' => 'core/paragraph',
                            'attrs'     => array(
                                'content'   => isset( $section['content'] ) ? $section['content'] : '',
                                'textAlign' => 'center',
                                'fontSize'  => 'large',
                            ),
                        ),
                    ),
                );

            case 'features':
            case 'core/columns':
                return array(
                    'blockName' => 'core/columns',
                    'attrs'     => array(
                        'align' => 'wide',
                    ),
                    'innerBlocks' => self::create_columns( isset( $section['items'] ) ? $section['items'] : array() ),
                );

            default:
                // Fallback to Group
                return array(
                    'blockName' => 'core/group',
                    'attrs'     => array(
                        'layout' => array( 'type' => 'constrained' ),
                    ),
                    'innerBlocks' => array(
                        array(
                            'blockName' => 'core/paragraph',
                            'attrs'     => array(
                                'content' => isset( $section['content'] ) ? $section['content'] : 'Section content',
                            ),
                        ),
                    ),
                );
        }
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
        $string = preg_replace( '/^```json/', '', $string );
        $string = preg_replace( '/```$/', '', $string );
        return trim( $string );
    }
}
