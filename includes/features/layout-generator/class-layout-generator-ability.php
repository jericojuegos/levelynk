<?php
/**
 * Class Levelynk_Layout_Generator_Ability
 *
 * Registers the 'levelynk/generate-layout' ability.
 * Transform natural language descriptions into WordPress Block Patterns.
 *
 * @package Levelynk\Features\LayoutGenerator
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';
require_once LEVELYNK_DIR . '/includes/features/layout-generator/class-theme-context.php';

class Levelynk_Layout_Generator_Ability extends Levelynk_Base_Ability {

    /**
     * Ability ID.
     *
     * @var string
     */
    protected $id = 'levelynk/generate-layout';

    /**
     * Register the ability.
     */
    public function register() {
        wp_register_ability(
            $this->id,
            array(
                'label'               => __( 'Generate Layout', 'levelynk' ),
                'description'         => __( 'Generates a page layout based on a text description.', 'levelynk' ),
                'category'            => 'ai',
                'input_schema'        => array(
                    'type'       => 'object',
                    'properties' => array(
                        'prompt' => array(
                            'type'        => 'string',
                            'description' => __( 'Description of the page or section to generate.', 'levelynk' ),
                        ),
                        'context' => array(
                            'type'        => 'string',
                            'description' => __( 'Context (e.g., "landing-page", "about-section").', 'levelynk' ),
                            'enum'        => array( 'landing', 'about', 'contact', 'features', 'blog', 'pricing', 'hero', 'cta' ),
                        ),
                        'business_context' => array(
                            'type'        => 'string',
                            'description' => __( 'Business description for contextual content.', 'levelynk' ),
                        ),
                        'page_context' => array(
                            'type'        => 'object',
                            'description' => __( 'Current page context for smarter generation.', 'levelynk' ),
                            'properties'  => array(
                                'title'           => array( 'type' => 'string' ),
                                'slug'            => array( 'type' => 'string' ),
                                'post_type'       => array( 'type' => 'string' ),
                                'existing_blocks' => array( 'type' => 'array' ),
                                'block_count'     => array( 'type' => 'integer' ),
                            ),
                        ),
                    ),
                    'required'   => array( 'prompt' ),
                ),
                'output_schema'       => array(
                    'type'       => 'object',
                    'properties' => array(
                        'blocks' => array(
                            'type'        => 'array',
                            'description' => __( 'List of blocks to render.', 'levelynk' ),
                        ),
                        'html'   => array(
                            'type'        => 'string',
                            'description' => __( 'Rendered HTML content.', 'levelynk' ),
                        ),
                    ),
                ),
                'execute_callback'    => array( $this, 'execute' ),
                'permission_callback' => array( $this, 'check_permission' ),
                'meta'                => array(
                    'show_in_rest' => true,
                ),
            )
        );
    }

    /**
     * Execute the ability.
     *
     * @param array $data Input data.
     * @return array|WP_Error
     */
    public function execute( $data ) {
        // 1. Validate Input
        if ( empty( $data['prompt'] ) ) {
            return new WP_Error( 'missing_prompt', __( 'Prompt is required.', 'levelynk' ) );
        }

        $prompt           = sanitize_text_field( $data['prompt'] );
        $context          = isset( $data['context'] ) ? sanitize_text_field( $data['context'] ) : 'landing';
        $business_context = isset( $data['business_context'] ) ? sanitize_text_field( $data['business_context'] ) : '';
        
        // Extract page context (title, slug, existing blocks, etc.)
        $page_context = isset( $data['page_context'] ) ? $data['page_context'] : array();
        $page_context = array(
            'title'           => isset( $page_context['title'] ) ? sanitize_text_field( $page_context['title'] ) : '',
            'slug'            => isset( $page_context['slug'] ) ? sanitize_text_field( $page_context['slug'] ) : '',
            'post_type'       => isset( $page_context['post_type'] ) ? sanitize_text_field( $page_context['post_type'] ) : 'page',
            'existing_blocks' => isset( $page_context['existing_blocks'] ) ? array_map( 'sanitize_text_field', (array) $page_context['existing_blocks'] ) : array(),
            'block_count'     => isset( $page_context['block_count'] ) ? absint( $page_context['block_count'] ) : 0,
        );

        // 2. Call AI Engine
        $ai_engine = Levelynk_AI_Engine::get_instance();
        
        if ( ! $ai_engine->is_ready() ) {
            return new WP_Error( 'ai_not_ready', __( 'AI Engine is not configured.', 'levelynk' ) );
        }

        $service = $ai_engine->get_service();
        
        // 3. Build Enhanced System Prompt (now with page context)
        $system_prompt = $this->build_enhanced_prompt( $context, $business_context, $page_context );
        $full_prompt   = $system_prompt . "\n\n## User Request\n" . $prompt;

        $response = $service->generate_text( $full_prompt, array(
            'temperature' => 0.7,
        ) );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        // 4. Parse and Map to Blocks
        require_once dirname( __FILE__ ) . '/class-block-mapper.php';
        $blocks = Levelynk_Block_Mapper::map( $response['choices'][0]['message']['content'] );
        
        if ( is_wp_error( $blocks ) ) {
            return $blocks;
        }

        return array(
            'blocks' => $blocks,
            'html'   => '<!-- Generated Content Mapped -->',
            'raw_ai' => isset($response['choices'][0]['message']['content']) ? $response['choices'][0]['message']['content'] : '',
        );
    }

    /**
     * Build an enhanced system prompt with theme context and few-shot examples.
     *
     * @param string $context          Page context type.
     * @param string $business_context Business description.
     * @param array  $page_context     Current page data (title, slug, existing blocks).
     * @return string Enhanced system prompt.
     */
    private function build_enhanced_prompt( $context, $business_context = '', $page_context = array() ) {
        $prompt = "You are an expert WordPress Block Pattern generator for the Levelynk theme.\n";
        $prompt .= "Your task is to create beautiful, production-ready page layouts using WordPress blocks.\n\n";

        // Inject Theme Context
        $prompt .= Levelynk_Theme_Context::get_ai_context() . "\n";

        // Inject Page Context (NEW)
        if ( ! empty( $page_context['title'] ) || ! empty( $page_context['existing_blocks'] ) ) {
            $prompt .= "## Current Page Context\n";
            
            if ( ! empty( $page_context['title'] ) ) {
                $prompt .= "- Page Title: \"{$page_context['title']}\"\n";
            }
            if ( ! empty( $page_context['slug'] ) ) {
                $prompt .= "- Page Slug: {$page_context['slug']}\n";
            }
            if ( ! empty( $page_context['post_type'] ) ) {
                $prompt .= "- Post Type: {$page_context['post_type']}\n";
            }
            if ( ! empty( $page_context['existing_blocks'] ) ) {
                $blocks_list = implode( ', ', $page_context['existing_blocks'] );
                $prompt .= "- Existing Blocks on Page: {$blocks_list}\n";
                $prompt .= "- Block Count: {$page_context['block_count']}\n";
            }
            
            $prompt .= "\nUse this context to generate content that fits naturally with the existing page. ";
            $prompt .= "For example, if the title is 'About Us', generate content relevant to that page type. ";
            $prompt .= "If there are already blocks on the page, consider their styles for visual consistency.\n\n";
        }

        // Block Structure Rules
        $prompt .= "## Block Structure Rules\n";
        $prompt .= "1. Use `blockName` for block identification (e.g., 'core/cover', 'core/heading')\n";
        $prompt .= "2. Use `attrs` for block attributes\n";
        $prompt .= "3. Use `innerBlocks` for nested blocks (always an array)\n";
        $prompt .= "4. Use `content` attribute for actual text (NOT placeholder)\n";
        $prompt .= "5. Reference colors with: `var:preset|color|{slug}` or use preset names like `backgroundColor: 'primary'`\n";
        $prompt .= "6. Reference spacing with: `var:preset|spacing|{slug}`\n\n";

        // Image Handling Rules (Temporary - until AI image generation is implemented)
        $prompt .= "## Image Handling Rules\n";
        $prompt .= "IMPORTANT: Do NOT use background images in core/cover blocks.\n";
        $prompt .= "Instead, use one of these approaches:\n";
        $prompt .= "1. Use `overlayColor` with a theme color (e.g., 'primary', 'contrast') AND set `dimRatio: 100` (for solid color)\n";
        $prompt .= "2. Use `gradient` attribute with theme gradients (e.g., 'dark-gradient', 'primary-gradient') AND set `dimRatio: 100`\n";
        $prompt .= "3. Use solid `backgroundColor` from theme colors\n";
        $prompt .= "DO NOT set `url` attribute in cover blocks - leave it empty or omit it entirely.\n";
        $prompt .= "Example: Use `overlayColor: 'contrast', dimRatio: 100` instead of `url: 'https://...'`\n\n";

        // Allowed Blocks
        $prompt .= "## Allowed Blocks\n";
        $prompt .= "Only use these stable WordPress core blocks:\n";
        $prompt .= "- core/paragraph (for text)\n";
        $prompt .= "- core/heading (for titles, levels 1-6)\n";
        $prompt .= "- core/image (for images)\n";
        $prompt .= "- core/cover (for hero sections with background)\n";
        $prompt .= "- core/group (for containers and sections)\n";
        $prompt .= "- core/columns / core/column (for multi-column layouts)\n";
        $prompt .= "- core/buttons / core/button (for CTAs)\n";
        $prompt .= "- core/list (for bullet points)\n\n";

        // Load Few-Shot Example
        $example = $this->get_pattern_example( $context );
        if ( $example ) {
            $prompt .= "## Example Pattern\n";
            $prompt .= "Here's an example of a well-structured '{$context}' section:\n";
            $prompt .= "```json\n" . json_encode( $example, JSON_PRETTY_PRINT ) . "\n```\n\n";
        }

        // Real Content Guidelines (NEW)
        $prompt .= "## ⚠️ CRITICAL: Real Content Requirements\n";
        $prompt .= "You MUST generate actual, meaningful content. NEVER use placeholders.\n\n";
        $prompt .= "❌ FORBIDDEN (will be rejected):\n";
        $prompt .= "- \"Lorem ipsum dolor sit amet\"\n";
        $prompt .= "- \"Your headline here\"\n";
        $prompt .= "- \"[Insert text]\"\n";
        $prompt .= "- \"Placeholder text\"\n";
        $prompt .= "- Generic descriptions like \"This is a paragraph about your product\"\n\n";
        $prompt .= "✅ REQUIRED instead:\n";
        $prompt .= "- Write actual headlines that match the page context\n";
        $prompt .= "- Write real paragraph text that would work on a live website\n";
        $prompt .= "- Use specific language tailored to the business context if provided\n";
        $prompt .= "- For buttons: use actionable text like \"Get Started\", \"Learn More\", \"Contact Us\"\n\n";

        // Business Context
        if ( ! empty( $business_context ) ) {
            $prompt .= "## Business Context\n";
            $prompt .= "The client's business: {$business_context}\n\n";
            $prompt .= "Use this information to generate SPECIFIC, TAILORED content:\n";
            $prompt .= "- Headlines should reference the specific industry or service\n";
            $prompt .= "- Paragraphs should speak directly to their target audience\n";
            $prompt .= "- CTAs should be relevant to their business goals\n";
            $prompt .= "- Use professional, on-brand language throughout\n\n";
        } else {
            $prompt .= "## Content Generation (No Business Context)\n";
            $prompt .= "Since no specific business was provided, generate professional, generic content that:\n";
            $prompt .= "- Works for the selected section type ({$context})\n";
            $prompt .= "- Uses professional, welcoming language\n";
            $prompt .= "- Avoids overly specific claims or numbers\n";
            $prompt .= "- Is ready to be customized by the user\n\n";
        }

        // Output Requirements
        $prompt .= "## Output Requirements\n";
        $prompt .= "Return ONLY valid JSON with this structure:\n";
        $prompt .= "```json\n";
        $prompt .= "{\n";
        $prompt .= '  "sections": [' . "\n";
        $prompt .= "    { \"blockName\": \"core/cover\", \"attrs\": {...}, \"innerBlocks\": [...] }\n";
        $prompt .= "  ]\n";
        $prompt .= "}\n";
        $prompt .= "```\n";
        $prompt .= "Do NOT include any markdown code fences or explanations. Return ONLY the JSON object.\n";

        return $prompt;
    }

    /**
     * Get a pattern example for few-shot learning.
     *
     * @param string $context The context type.
     * @return array|null Pattern data or null.
     */
    private function get_pattern_example( $context ) {
        $pattern_map = array(
            'hero'     => 'hero-pattern.json',
            'landing'  => 'hero-pattern.json',
            'features' => 'features-pattern.json',
            'pricing'  => 'pricing-pattern.json',
            'cta'      => 'cta-pattern.json',
            'about'    => 'features-pattern.json',
            'contact'  => 'cta-pattern.json',
            'blog'     => 'features-pattern.json',
        );

        $pattern_file = isset( $pattern_map[ $context ] ) ? $pattern_map[ $context ] : 'hero-pattern.json';
        $pattern_path = dirname( __FILE__ ) . '/patterns/' . $pattern_file;

        if ( ! file_exists( $pattern_path ) ) {
            return null;
        }

        $content = file_get_contents( $pattern_path );
        $data    = json_decode( $content, true );

        if ( json_last_error() !== JSON_ERROR_NONE || ! isset( $data['sections'] ) ) {
            return null;
        }

        // Return just one section as example
        return array( 'sections' => array( $data['sections'][0] ) );
    }
}
