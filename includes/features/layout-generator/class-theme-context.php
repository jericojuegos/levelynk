<?php
/**
 * Theme Context - Extracts design tokens from theme.json for AI context.
 *
 * @package Levelynk
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Levelynk_Theme_Context
 *
 * Extracts design tokens from theme.json to provide context to AI generators.
 */
class Levelynk_Theme_Context {

    /**
     * Cached theme.json data.
     *
     * @var array|null
     */
    private static $theme_json_data = null;

    /**
     * Get the full theme.json data.
     *
     * @return array Theme JSON data.
     */
    public static function get_theme_json() {
        if ( self::$theme_json_data !== null ) {
            return self::$theme_json_data;
        }

        $theme_json_path = get_stylesheet_directory() . '/theme.json';
        
        if ( ! file_exists( $theme_json_path ) ) {
            self::$theme_json_data = array();
            return self::$theme_json_data;
        }

        $theme_json_content = file_get_contents( $theme_json_path );
        self::$theme_json_data = json_decode( $theme_json_content, true );

        if ( json_last_error() !== JSON_ERROR_NONE ) {
            self::$theme_json_data = array();
        }

        return self::$theme_json_data;
    }

    /**
     * Get color palette from theme.json.
     *
     * @return array Array of colors with slug, color, and name.
     */
    public static function get_colors() {
        $data = self::get_theme_json();
        
        if ( isset( $data['settings']['color']['palette'] ) ) {
            return $data['settings']['color']['palette'];
        }

        return array();
    }

    /**
     * Get gradients from theme.json.
     *
     * @return array Array of gradients.
     */
    public static function get_gradients() {
        $data = self::get_theme_json();
        
        if ( isset( $data['settings']['color']['gradients'] ) ) {
            return $data['settings']['color']['gradients'];
        }

        return array();
    }

    /**
     * Get font families from theme.json.
     *
     * @return array Array of font families.
     */
    public static function get_fonts() {
        $data = self::get_theme_json();
        
        if ( isset( $data['settings']['typography']['fontFamilies'] ) ) {
            return $data['settings']['typography']['fontFamilies'];
        }

        return array();
    }

    /**
     * Get font sizes from theme.json.
     *
     * @return array Array of font sizes.
     */
    public static function get_font_sizes() {
        $data = self::get_theme_json();
        
        if ( isset( $data['settings']['typography']['fontSizes'] ) ) {
            return $data['settings']['typography']['fontSizes'];
        }

        return array();
    }

    /**
     * Get spacing presets from theme.json.
     *
     * @return array Array of spacing sizes.
     */
    public static function get_spacing() {
        $data = self::get_theme_json();
        
        if ( isset( $data['settings']['spacing']['spacingSizes'] ) ) {
            return $data['settings']['spacing']['spacingSizes'];
        }

        return array();
    }

    /**
     * Get layout settings from theme.json.
     *
     * @return array Layout settings (contentSize, wideSize).
     */
    public static function get_layout() {
        $data = self::get_theme_json();
        
        if ( isset( $data['settings']['layout'] ) ) {
            return $data['settings']['layout'];
        }

        return array(
            'contentSize' => '800px',
            'wideSize'    => '1200px',
        );
    }

    /**
     * Format colors for AI prompt context.
     *
     * @return string Formatted color list for AI.
     */
    public static function format_colors_for_ai() {
        $colors = self::get_colors();
        
        if ( empty( $colors ) ) {
            return "No theme colors defined.";
        }

        $lines = array();
        foreach ( $colors as $color ) {
            $lines[] = sprintf(
                '- %s (%s): %s',
                $color['name'],
                $color['slug'],
                $color['color']
            );
        }

        return implode( "\n", $lines );
    }

    /**
     * Format spacing for AI prompt context.
     *
     * @return string Formatted spacing list for AI.
     */
    public static function format_spacing_for_ai() {
        $spacing = self::get_spacing();
        
        if ( empty( $spacing ) ) {
            return "Use standard spacing: 10, 20, 30, 40, 50, 60, 70, 80";
        }

        $slugs = array_map( function( $s ) {
            return $s['slug'];
        }, $spacing );

        return "Available spacing presets: " . implode( ', ', $slugs );
    }

    /**
     * Get complete AI context string.
     *
     * This is the main method used by the Layout Generator to inject theme context.
     *
     * @return string Complete theme context for AI prompt.
     */
    public static function get_ai_context() {
        $context = "## Theme Design Tokens\n\n";

        // Colors
        $context .= "### Available Colors\n";
        $context .= "Use these color slugs with `var:preset|color|{slug}` format:\n";
        $context .= self::format_colors_for_ai() . "\n\n";

        // Gradients
        $gradients = self::get_gradients();
        if ( ! empty( $gradients ) ) {
            $context .= "### Available Gradients\n";
            foreach ( $gradients as $gradient ) {
                $context .= sprintf( "- %s (%s)\n", $gradient['name'], $gradient['slug'] );
            }
            $context .= "\n";
        }

        // Spacing
        $context .= "### Spacing\n";
        $context .= self::format_spacing_for_ai() . "\n";
        $context .= "Use format: `var:preset|spacing|{slug}`\n\n";

        // Layout
        $layout = self::get_layout();
        $context .= "### Layout\n";
        $context .= sprintf( "- Content width: %s\n", $layout['contentSize'] );
        $context .= sprintf( "- Wide width: %s\n", $layout['wideSize'] );

        return $context;
    }
}
