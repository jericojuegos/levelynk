<?php
/**
 * Interface Levelynk_Vector_Store_Interface
 *
 * Contract for Vector Database operations.
 *
 * @package Levelynk\Features\SemanticSearch
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

interface Levelynk_Vector_Store_Interface {

    /**
     * Store an embedding for a specific ID.
     *
     * @param string|int $id        Unique Identifier (e.g., Post ID).
     * @param array      $embedding Vector array.
     * @param array      $metadata  Optional metadata.
     * @return bool Success.
     */
    public function upsert( $id, $embedding, $metadata = array() );

    /**
     * Search for similar vectors.
     *
     * @param array $query_vector The query vector.
     * @param int   $limit        Number of results.
     * @return array List of results with 'id' and 'score'.
     */
    public function query( $query_vector, $limit = 5 );

    /**
     * Delete an item.
     *
     * @param string|int $id Identifier.
     * @return bool Success.
     */
    public function delete( $id );
    
    /**
     * Clear all data.
     * 
     * @return bool Success.
     */
    public function clear();
}
