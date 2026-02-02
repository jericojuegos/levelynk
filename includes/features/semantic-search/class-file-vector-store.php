<?php
/**
 * Class Levelynk_File_Vector_Store
 *
 * A simple file-based vector store for MVP.
 * Stores vectors in a JSON file in the uploads directory.
 * NOTE: Not performant for >1000 items, but fine for small demos.
 *
 * @package Levelynk\Features\SemanticSearch
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once dirname( __FILE__ ) . '/interface-vector-store.php';

class Levelynk_File_Vector_Store implements Levelynk_Vector_Store_Interface {

    /**
     * File path.
     *
     * @var string
     */
    private $file_path;

    /**
     * Data cache.
     *
     * @var array
     */
    private $data = null;

    /**
     * Constructor.
     */
    public function __construct() {
        $upload_dir = wp_upload_dir();
        $this->file_path = $upload_dir['basedir'] . '/levelynk-search/embeddings.json';
        
        if ( ! file_exists( dirname( $this->file_path ) ) ) {
            wp_mkdir_p( dirname( $this->file_path ) );
        }
    }

    /**
     * Store embedding.
     */
    public function upsert( $id, $embedding, $metadata = array() ) {
        $this->load();
        $this->data[ $id ] = array(
            'vector'   => $embedding,
            'metadata' => $metadata,
        );
        return $this->save();
    }

    /**
     * Query.
     */
    public function query( $query_vector, $limit = 5 ) {
        $this->load();
        $results = array();

        foreach ( $this->data as $id => $item ) {
            $score = $this->cosine_similarity( $query_vector, $item['vector'] );
            $results[] = array(
                'id'       => $id,
                'score'    => $score,
                'metadata' => $item['metadata'],
            );
        }

        // Sort by score DESC
        usort( $results, function( $a, $b ) {
            return $b['score'] <=> $a['score'];
        } );

        return array_slice( $results, 0, $limit );
    }

    /**
     * Delete.
     */
    public function delete( $id ) {
        $this->load();
        if ( isset( $this->data[ $id ] ) ) {
            unset( $this->data[ $id ] );
            return $this->save();
        }
        return false;
    }

    /**
     * Clear.
     */
    public function clear() {
        $this->data = array();
        return $this->save();
    }

    /**
     * Load data.
     */
    private function load() {
        if ( $this->data === null ) {
            if ( file_exists( $this->file_path ) ) {
                $content = file_get_contents( $this->file_path );
                $this->data = json_decode( $content, true );
                if ( ! is_array( $this->data ) ) {
                    $this->data = array();
                }
            } else {
                $this->data = array();
            }
        }
    }

    /**
     * Save data.
     */
    private function save() {
        return file_put_contents( $this->file_path, json_encode( $this->data ) ) !== false;
    }

    /**
     * Calculate Cosine Similarity.
     */
    private function cosine_similarity( $vec_a, $vec_b ) {
        $dot_product = 0;
        $norm_a      = 0;
        $norm_b      = 0;

        foreach ( $vec_a as $key => $val ) {
            $dot_product += $val * $vec_b[ $key ];
            $norm_a      += $val * $val;
            $norm_b      += $vec_b[ $key ] * $vec_b[ $key ];
        }

        return ($norm_a * $norm_b) ? $dot_product / (sqrt($norm_a) * sqrt($norm_b)) : 0;
    }
}
