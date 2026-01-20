<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WAUE_Page_Template_Column {

    public function __construct() {
        add_filter( 'manage_pages_columns', [ $this, 'add_template_column' ] );
        add_action( 'manage_pages_custom_column', [ $this, 'render_template_column' ], 10, 2 );
    }

    public function add_template_column( $columns ) {
        $columns['waue_page_template'] = __( 'Template', 'wp-admin-utility-enhancer' );
        return $columns;
    }

    public function render_template_column( $column_name, $post_id ) {
        if ( 'waue_page_template' !== $column_name ) {
            return;
        }

        $template = get_post_meta( $post_id, '_wp_page_template', true );

        if ( empty( $template ) || 'default' === $template ) {
            echo esc_html__( 'Default', 'wp-admin-utility-enhancer' );
        } else {
            echo esc_html( basename( $template ) );
        }
    }
}

new WAUE_Page_Template_Column();
