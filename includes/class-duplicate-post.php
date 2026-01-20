<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WAUE_Duplicate_Post {

    public function __construct() {
        add_filter( 'post_row_actions', [ $this, 'add_duplicate_link' ], 10, 2 );
        add_filter( 'page_row_actions', [ $this, 'add_duplicate_link' ], 10, 2 );
        add_action( 'admin_action_waue_duplicate_post', [ $this, 'duplicate_post' ] );
    }

    public function add_duplicate_link( $actions, $post ) {

        if ( ! current_user_can( 'edit_posts' ) ) {
            return $actions;
        }

        $url = wp_nonce_url(
            admin_url( 'admin.php?action=waue_duplicate_post&post_id=' . $post->ID ),
            'waue_duplicate_post_' . $post->ID
        );

        $actions['waue_duplicate'] = '<a href="' . esc_url( $url ) . '">Duplicate this</a>';

        return $actions;
    }

    public function duplicate_post() {

        if ( ! isset( $_GET['post_id'] ) ) {
            wp_die( 'Invalid request.' );
        }

        $post_id = absint( $_GET['post_id'] );

        if ( ! wp_verify_nonce( $_GET['_wpnonce'], 'waue_duplicate_post_' . $post_id ) ) {
            wp_die( 'Security check failed.' );
        }

        $post = get_post( $post_id );

        if ( ! $post ) {
            wp_die( 'Post not found.' );
        }

        $new_post = [
            'post_title'   => $post->post_title . ' (copy)',
            'post_content' => $post->post_content,
            'post_excerpt' => $post->post_excerpt,
            'post_status'  => 'draft',
            'post_type'    => $post->post_type,
            'post_author'  => get_current_user_id(),
        ];

        $new_post_id = wp_insert_post( $new_post );

        if ( ! is_wp_error( $new_post_id ) ) {
            $this->duplicate_post_meta( $post_id, $new_post_id );
        }

        wp_safe_redirect(
            admin_url( 'edit.php?post_type=' . $post->post_type )
        );
        exit;
    }

    private function duplicate_post_meta( $old_post_id, $new_post_id ) {

        $meta = get_post_meta( $old_post_id );

        foreach ( $meta as $key => $values ) {

            if ( '_wp_old_slug' === $key ) {
                continue;
            }

            foreach ( $values as $value ) {
                add_post_meta( $new_post_id, $key, maybe_unserialize( $value ) );
            }
        }
    }
}

new WAUE_Duplicate_Post();
