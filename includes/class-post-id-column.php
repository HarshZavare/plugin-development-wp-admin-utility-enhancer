<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WAUE_Post_ID_Column {

    public function __construct() {
        add_filter( 'manage_posts_columns', [ $this, 'add_id_column' ] );
        add_filter( 'manage_pages_columns', [ $this, 'add_id_column' ] );

        add_action( 'manage_posts_custom_column', [ $this, 'render_id_column' ], 10, 2 );
        add_action( 'manage_pages_custom_column', [ $this, 'render_id_column' ], 10, 2 );
    }

    public function add_id_column( $columns ) {
        $columns['waue_post_id'] = 'ID';
        return $columns;
    }

    public function render_id_column( $column_name, $post_id ) {
        if ( 'waue_post_id' === $column_name ) {
            echo (int) $post_id;
        }
    }
}

new WAUE_Post_ID_Column();
