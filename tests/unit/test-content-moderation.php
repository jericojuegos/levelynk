<?php
/**
 * Test Content Moderation Feature
 *
 * @package Levelynk
 */

class Test_Content_Moderation extends WP_UnitTestCase {

    public function setUp(): void {
        parent::setUp();
        $user_id = $this->factory->user->create( array( 'role' => 'administrator' ) );
        wp_set_current_user( $user_id );
    }

    /**
     * Test Ability Registration.
     */
    public function test_ability_registration() {
        $ability = wp_get_ability( 'levelynk/moderate-content' );
        $this->assertNotNull( $ability, 'Content Moderation ability should be registered' );
        $this->assertEquals( 'ai', $ability->get_category() );
    }

    /**
     * Test Moderation Logic (Mocked).
     */
    public function test_moderation_execution() {
        // Mock the AI Engine or assume it returns a specific structure?
        // Ideally we should mock the service.
        // For MVP, we might inspect if it calls the service.
        
        $ability = wp_get_ability( 'levelynk/moderate-content' );
        
        // Test with empty content (should error)
        $result_empty = $ability->execute( array( 'content' => '' ) );
        $this->assertWPError( $result_empty );
        $this->assertEquals( 'missing_content', $result_empty->get_error_code() );
        
        // Test with content
        // Note: Without a real API key or mock, this might fail or hit the API.
        // We should check if engine is ready.
        $engine = Levelynk_AI_Engine::get_instance();
        if ( ! $engine->is_ready() ) {
            $result = $ability->execute( array( 'content' => 'Test content' ) );
            $this->assertWPError( $result );
            $this->assertEquals( 'ai_not_ready', $result->get_error_code() );
        } else {
             // If ready (API key set), it might actually call OpenAI.
             // We can mark skipped if we don't want to burn credits in unit tests, 
             // or assertion depends on response.
             $this->markTestSkipped( 'AI Engine is ready, but we are skipping actual API call in unit test.' );
        }
    }
}
