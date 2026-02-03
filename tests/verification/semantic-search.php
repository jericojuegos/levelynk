/**
 * Verification Script for Semantic Search.
 * Run with: php tests/verification/semantic-search.php
 */

require_once dirname( __FILE__ ) . '/bootstrap.php';

// 1. Create a Test Post
$post_id = wp_insert_post( array(
    'post_title'   => 'The Wonders of Arabica Coffee',
    'post_content' => 'Arabica beans are known for their sweet, soft taste and higher acidity.',
    'post_status'  => 'publish',
) );

echo "Created Post ID: $post_id\n";

// 2. Index the Content
$indexer = wp_get_ability( 'levelynk/index-content' );
if ( ! $indexer ) {
    die( "FAIL: Indexer Ability not found.\n" );
}

$result = $indexer->execute( array( 'post_id' => $post_id ) );

if ( is_wp_error( $result ) ) {
    die( "FAIL: Indexing error: " . $result->get_error_message() . "\n" );
}
echo "Indexing Success.\n";

// 3. Search for "Caffeine" (should match contextually)
$searcher = wp_get_ability( 'levelynk/search-semantic' );
if ( ! $searcher ) {
    die( "FAIL: Searcher Ability not found.\n" );
}

$results = $searcher->execute( array( 'query' => 'sweet coffee beans' ) );

if ( is_wp_error( $results ) ) {
    die( "FAIL: Search error: " . $results->get_error_message() . "\n" );
}

print_r( $results );

// 4. Cleanup
wp_delete_post( $post_id, true );
echo "Cleanup Complete.\n";
