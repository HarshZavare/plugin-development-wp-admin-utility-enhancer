<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WAUE_Disable_Gutenberg {

    public function __construct() {
        add_filter( 'use_block_editor_for_post_type', [ $this, 'disable_gutenberg' ], 10, 2 );
    }

    public function disable_gutenberg( $use_block_editor, $post_type ) {

        /**
         * Filter to control which post types should disable Gutenberg.
         *
         * @param array $post_types
         */
        $disabled_post_types = apply_filters(
            'waue_disable_gutenberg_post_types',
            [ 'page' ]
        );

        if ( in_array( $post_type, $disabled_post_types, true ) ) {
            return false;
        }

        return $use_block_editor;
    }
}

new WAUE_Disable_Gutenberg();
