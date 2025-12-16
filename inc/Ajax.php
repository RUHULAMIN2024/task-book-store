<?php

namespace BS;

class Ajax {

    public function __construct() {
        add_action( 'wp_ajax_bs_save_values', [ $this, 'save_values' ] );
        add_action( 'wp_ajax_bs_get_list', [ $this, 'get_list' ] );
        add_action( 'wp_ajax_bs_delete_item', [ $this, 'delete_item' ] );
        add_action( 'wp_ajax_bs_get_item', [ $this, 'get_item' ] );
        add_action( 'wp_ajax_bs_update_values', [ $this, 'update_values' ] );
    }

    
 

    
    public function save_values() {
        check_ajax_referer( 'book-store-nonce', 'nonce' );

        $book_name        = sanitize_text_field( $_POST['book_name'] ?? '' );
        $book_description = sanitize_textarea_field( $_POST['book_description'] ?? '' );
        $publish_year     = intval( $_POST['publish_year'] ?? 0 );

        if ( empty( $book_name ) || empty( $publish_year ) ) {
            wp_send_json_error( [ 'message' => 'Required fields missing' ] );
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'book_store';

        $inserted = $wpdb->insert(
            $table_name,
            [
                'book_name'        => $book_name,
                'book_description' => $book_description,
                'publish_year'     => $publish_year,
            ],
            [ '%s', '%s', '%d' ]
        );

        if ( $inserted ) {
            wp_send_json_success();
        }

        wp_send_json_error();
    }

    
    public function get_list() {
        check_ajax_referer( 'book-store-nonce', 'nonce' );

        global $wpdb;
    $table_name = $wpdb->prefix . 'book_store';

        $data = $wpdb->get_results(
            "SELECT * FROM {$table_name} ORDER BY id DESC"
        );

        wp_send_json_success( $data );
    }

    
    public function get_item() {
        check_ajax_referer( 'book-store-nonce', 'nonce' );

        $id = intval( $_GET['id'] ?? 0 );

        if ( ! $id ) {
            wp_send_json_error();
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'book_store';

        $data = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$table_name} WHERE id = %d",
                $id
            )
        );

        wp_send_json_success( $data );
    }

  
    public function update_values() {
        check_ajax_referer( 'book-store-nonce', 'nonce' );

        $id                = intval( $_POST['id'] ?? 0 );
        $book_name         = sanitize_text_field( $_POST['book_name'] ?? '' );
        $book_description  = sanitize_textarea_field( $_POST['book_description'] ?? '' );
        $publish_year      = intval( $_POST['publish_year'] ?? 0 );

        if ( ! $id || empty( $book_name ) || empty( $publish_year ) ) {
            wp_send_json_error();
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'book_store';

        $updated = $wpdb->update(
            $table_name,
            [
                'book_name'        => $book_name,
                'book_description' => $book_description,
                'publish_year'     => $publish_year,
            ],
            [ 'id' => $id ],
            [ '%s', '%s', '%d' ],
            [ '%d' ]
        );

        if ( false !== $updated ) {
            wp_send_json_success();
        }

        wp_send_json_error();
    }

    
    public function delete_item() {
        check_ajax_referer( 'book-store-nonce', 'nonce' );

        $id = intval( $_POST['id'] ?? 0 );

        if ( ! $id ) {
            wp_send_json_error();
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'book_store';

        $deleted = $wpdb->delete(
            $table_name,
            [ 'id' => $id ],
            [ '%d' ]
        );

        if ( $deleted ) {
            wp_send_json_success();
        }

        wp_send_json_error();
    }
}