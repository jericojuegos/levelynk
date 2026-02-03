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
        // 1. Mock the Service
        $mock_service = $this->getMockBuilder( 'Levelynk_Open_AI_Service' )
                             ->setMethods( array( 'moderate_content' ) )
                             ->disableOriginalConstructor()
                             ->getMock();

        // 2. Define Mock Response (Raw OpenAI format)
        $raw_response = array(
            'id' => 'modr-12345',
            'model' => 'text-moderation-007',
            'results' => array(
                array(
                    'flagged' => true,
                    'categories' => array(
                        'hate' => true,
                        'sexual' => false,
                    ),
                    'category_scores' => array(
                        'hate' => 0.95,
                        'sexual' => 0.01,
                    ),
                ),
            ),
        );

        $mock_service->method( 'moderate_content' )
                     ->willReturn( $raw_results = $raw_response );

        // 3. Inject Mock into Engine
        Levelynk_AI_Engine::get_instance()->set_service( $mock_service );

        // 4. Test Ability
        $ability = wp_get_ability( 'levelynk/moderate-content' );
        $result = $ability->execute( array( 'content' => 'I hate everything.' ) );

        // 5. Assertions
        $this->assertNotWPError( $result );
        $this->assertTrue( $result['flagged'] );
        $this->assertEquals( 0.95, $result['score'] );
        $this->assertTrue( $result['categories']['hate'] );
    }
}
