---
description: LearnDash LMS integration guide for educational features
globs: "**/*.php"
---

# LearnDash LMS Integration

## Overview

LearnDash is a powerful Learning Management System (LMS) for WordPress. Integrating it with Levelynk enables educational/training features with AI enhancements.

## Theme Support Declaration

```php
// functions.php
add_action( 'after_setup_theme', 'levelynk_learndash_support' );

function levelynk_learndash_support() {
    // LearnDash doesn't require explicit theme support
    // but we can add custom integrations
    if ( levelynk_is_learndash_active() ) {
        // Initialize LearnDash customizations
        require_once get_template_directory() . '/includes/integrations/class-learndash.php';
    }
}
```

## Detection

```php
function levelynk_is_learndash_active() {
    return defined( 'LEARNDASH_VERSION' );
}

function levelynk_is_learndash_page() {
    if ( ! levelynk_is_learndash_active() ) {
        return false;
    }
    
    return is_singular( array( 'sfwd-courses', 'sfwd-lessons', 'sfwd-topic', 'sfwd-quiz' ) );
}
```

## Template Structure

```
your-theme/
├── learndash/
│   ├── course.php
│   ├── lesson.php
│   ├── topic.php
│   ├── quiz.php
│   └── profile.php
```

## AI Features for LearnDash

### 1. AI Course Content Generator

```php
// Register ability for course content generation
wp_register_ability(
    'levelynk/generate-course-content',
    array(
        'label' => __( 'Generate Course Content', 'levelynk' ),
        'description' => __( 'AI-generated course outlines, lessons, and quizzes', 'levelynk' ),
        'category' => 'content',
        'input_schema' => array(
            'type' => 'object',
            'properties' => array(
                'course_topic' => array( 'type' => 'string' ),
                'difficulty_level' => array( 'type' => 'string', 'enum' => array( 'beginner', 'intermediate', 'advanced' ) ),
                'lesson_count' => array( 'type' => 'integer' ),
            ),
        ),
        'output_schema' => array(
            'type' => 'object',
            'properties' => array(
                'course_outline' => array( 'type' => 'array' ),
                'lessons' => array( 'type' => 'array' ),
                'quizzes' => array( 'type' => 'array' ),
            ),
        ),
        'execute_callback' => 'levelynk_generate_course_content',
        'permission_callback' => function() {
            return current_user_can( 'edit_courses' );
        },
        'meta' => array( 'show_in_rest' => true ),
    )
);

function levelynk_generate_course_content( $input ) {
    // Use AI to generate course structure
    $ai_result = levelynk_ai_engine()->generate_text( array(
        'prompt' => "Create a course outline for: {$input['course_topic']} at {$input['difficulty_level']} level with {$input['lesson_count']} lessons",
        'context' => 'educational_content',
    ) );
    
    return array(
        'course_outline' => $ai_result['outline'],
        'lessons' => $ai_result['lessons'],
        'quizzes' => $ai_result['quizzes'],
    );
}
```

### 2. Smart Quiz Generator

```php
// AI-powered quiz generation
wp_register_ability(
    'levelynk/generate-quiz',
    array(
        'label' => __( 'Generate Quiz Questions', 'levelynk' ),
        'description' => __( 'AI-generated quiz questions based on lesson content', 'levelynk' ),
        'category' => 'content',
        'input_schema' => array(
            'type' => 'object',
            'properties' => array(
                'lesson_content' => array( 'type' => 'string' ),
                'question_count' => array( 'type' => 'integer' ),
                'question_type' => array( 'type' => 'string', 'enum' => array( 'multiple_choice', 'true_false', 'essay' ) ),
            ),
        ),
        'execute_callback' => 'levelynk_generate_quiz_questions',
        'permission_callback' => function() {
            return current_user_can( 'edit_courses' );
        },
        'meta' => array( 'show_in_rest' => true ),
    )
);
```

### 3. Personalized Learning Paths

```php
// AI recommends courses based on user profile and progress
add_action( 'learndash_course_completed', 'levelynk_ai_recommend_next_course', 10, 2 );

function levelynk_ai_recommend_next_course( $data ) {
    $user_id = $data['user']->ID;
    $course_id = $data['course']->ID;
    
    // Analyze user's learning history
    $completed_courses = learndash_user_get_enrolled_courses( $user_id, array( 'status' => 'completed' ) );
    $user_interests = get_user_meta( $user_id, 'learning_interests', true );
    
    // Use AI to recommend next course
    $recommendations = levelynk_ai_recommend_courses( array(
        'user_id' => $user_id,
        'completed_courses' => $completed_courses,
        'interests' => $user_interests,
        'last_completed' => $course_id,
    ) );
    
    // Store recommendations
    update_user_meta( $user_id, 'ai_course_recommendations', $recommendations );
    
    // Send notification
    levelynk_send_course_recommendation_email( $user_id, $recommendations );
}
```

### 4. AI Study Assistant

```php
// Chatbot that helps students with course content
wp_register_ability(
    'levelynk/study-assistant',
    array(
        'label' => __( 'AI Study Assistant', 'levelynk' ),
        'description' => __( 'AI assistant that answers questions about course content', 'levelynk' ),
        'category' => 'ai',
        'input_schema' => array(
            'type' => 'object',
            'properties' => array(
                'course_id' => array( 'type' => 'integer' ),
                'question' => array( 'type' => 'string' ),
                'user_id' => array( 'type' => 'integer' ),
            ),
        ),
        'execute_callback' => 'levelynk_study_assistant',
        'permission_callback' => function() {
            return is_user_logged_in();
        },
        'meta' => array( 'show_in_rest' => true ),
    )
);

function levelynk_study_assistant( $input ) {
    // Get course content for context
    $course_content = levelynk_get_course_content( $input['course_id'] );
    
    // Use AI to answer question
    $answer = levelynk_ai_engine()->generate_text( array(
        'prompt' => $input['question'],
        'context' => $course_content,
        'role' => 'helpful_tutor',
    ) );
    
    return array(
        'answer' => $answer,
        'confidence' => 0.85,
        'sources' => array( 'Course materials' ),
    );
}
```

### 5. Automated Essay Grading

```php
// AI-assisted essay grading
add_filter( 'learndash_quiz_essay_grading', 'levelynk_ai_grade_essay', 10, 3 );

function levelynk_ai_grade_essay( $grade, $essay_answer, $question ) {
    // Use AI to analyze essay
    $ai_analysis = levelynk_ai_analyze_essay( array(
        'essay' => $essay_answer,
        'rubric' => $question['rubric'],
        'max_points' => $question['points'],
    ) );
    
    return array(
        'score' => $ai_analysis['score'],
        'feedback' => $ai_analysis['feedback'],
        'strengths' => $ai_analysis['strengths'],
        'improvements' => $ai_analysis['improvements'],
    );
}
```

### 6. Progress Prediction

```php
// Predict student success and intervene early
add_action( 'learndash_lesson_completed', 'levelynk_ai_predict_progress', 10, 2 );

function levelynk_ai_predict_progress( $data ) {
    $user_id = $data['user']->ID;
    $course_id = $data['course']->ID;
    
    // Analyze learning patterns
    $progress_data = array(
        'completion_rate' => learndash_course_get_percentage_complete( $user_id, $course_id ),
        'quiz_scores' => learndash_get_user_quiz_attempts( $user_id, $course_id ),
        'time_spent' => get_user_meta( $user_id, 'course_time_spent_' . $course_id, true ),
        'engagement' => levelynk_calculate_engagement_score( $user_id, $course_id ),
    );
    
    // AI predicts likelihood of completion
    $prediction = levelynk_ai_predict_completion( $progress_data );
    
    if ( $prediction['risk_level'] === 'high' ) {
        // Send intervention notification
        levelynk_send_intervention_email( $user_id, $course_id, $prediction );
    }
}
```

## Integration with BuddyPress

### Course Activity in Activity Stream

```php
// Post course completions to BuddyPress activity stream
add_action( 'learndash_course_completed', 'levelynk_bp_course_activity', 10, 2 );

function levelynk_bp_course_activity( $data ) {
    if ( ! function_exists( 'bp_activity_add' ) ) {
        return;
    }
    
    $user_id = $data['user']->ID;
    $course_id = $data['course']->ID;
    $course_title = get_the_title( $course_id );
    
    bp_activity_add( array(
        'user_id' => $user_id,
        'action' => sprintf(
            __( '%s completed the course %s', 'levelynk' ),
            bp_core_get_userlink( $user_id ),
            '<a href="' . get_permalink( $course_id ) . '">' . $course_title . '</a>'
        ),
        'component' => 'learndash',
        'type' => 'course_completed',
        'item_id' => $course_id,
    ) );
}
```

### Course Groups

```php
// Create BuddyPress groups for courses
add_action( 'save_post_sfwd-courses', 'levelynk_create_course_group', 10, 2 );

function levelynk_create_course_group( $post_id, $post ) {
    if ( ! function_exists( 'groups_create_group' ) ) {
        return;
    }
    
    // Check if group already exists
    $group_id = get_post_meta( $post_id, 'bp_group_id', true );
    
    if ( ! $group_id ) {
        // Create new group
        $group_id = groups_create_group( array(
            'name' => $post->post_title,
            'description' => get_the_excerpt( $post_id ),
            'creator_id' => $post->post_author,
            'status' => 'private',
        ) );
        
        update_post_meta( $post_id, 'bp_group_id', $group_id );
    }
}

// Auto-add enrolled students to course group
add_action( 'learndash_update_course_access', 'levelynk_add_to_course_group', 10, 4 );

function levelynk_add_to_course_group( $user_id, $course_id, $access_list, $remove ) {
    $group_id = get_post_meta( $course_id, 'bp_group_id', true );
    
    if ( $group_id && ! $remove ) {
        groups_join_group( $group_id, $user_id );
    } elseif ( $group_id && $remove ) {
        groups_leave_group( $group_id, $user_id );
    }
}
```

## Integration with WooCommerce

### Sell Courses

```php
// LearnDash integrates with WooCommerce natively
// Add AI features to course products

// AI-powered course pricing
add_action( 'woocommerce_product_options_pricing', 'levelynk_ai_course_pricing' );

function levelynk_ai_course_pricing() {
    global $post;
    
    // Check if product is a course
    $course_id = get_post_meta( $post->ID, '_related_course', true );
    
    if ( $course_id ) {
        // AI suggests pricing based on:
        // - Course length
        // - Difficulty level
        // - Market demand
        // - Competitor pricing
        
        $suggested_price = levelynk_ai_suggest_course_price( array(
            'course_id' => $course_id,
            'lesson_count' => learndash_get_course_lessons_list( $course_id ),
            'difficulty' => get_post_meta( $course_id, 'difficulty_level', true ),
        ) );
        
        echo '<div class="ai-price-suggestion">';
        echo '<strong>AI Suggested Price:</strong> ' . wc_price( $suggested_price );
        echo '</div>';
    }
}
```

## Hooks & Filters

### Course Hooks

```php
// Course enrollment
add_action( 'learndash_update_course_access', 'levelynk_on_course_enrollment', 10, 4 );

// Lesson completion
add_action( 'learndash_lesson_completed', 'levelynk_on_lesson_complete', 10, 2 );

// Quiz submission
add_action( 'learndash_quiz_submitted', 'levelynk_on_quiz_submit', 10, 2 );

// Course completion
add_action( 'learndash_course_completed', 'levelynk_on_course_complete', 10, 2 );
```

## AI-Enhanced Features Summary

| Feature | Description | Ability ID |
|---------|-------------|------------|
| Course Generator | Generate course outlines and content | `levelynk/generate-course-content` |
| Quiz Generator | Create quiz questions from content | `levelynk/generate-quiz` |
| Study Assistant | Answer student questions | `levelynk/study-assistant` |
| Essay Grading | AI-assisted essay evaluation | Built-in filter |
| Progress Prediction | Predict student success | Background process |
| Course Recommendations | Personalized learning paths | `levelynk/recommend-courses` |

## Compatibility Checklist

- [ ] Test with LearnDash (latest version)
- [ ] Verify course pages display correctly
- [ ] Test lesson progression
- [ ] Check quiz functionality
- [ ] Test AI course generation
- [ ] Verify BuddyPress integration
- [ ] Test WooCommerce course sales
- [ ] Check mobile responsiveness

## Resources

- [LearnDash Documentation](https://www.learndash.com/support/docs/)
- [LearnDash Developer Docs](https://developers.learndash.com/)
- [LearnDash Hooks Reference](https://developers.learndash.com/hook-reference/)
- [LearnDash + BuddyPress](https://www.learndash.com/support/docs/add-ons/buddypress/)
