<?php
/*
* Plugin Name: Book Store
* Description: A simple plugin.
* Version: 1.0.0
* Author: bPlugins
* Author URI: https://bplugins.com
* License: GPLv3
* License URI: https://www.gnu.org/licenses/gpl-3.0.txt
* Text Domain: book-store
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'BS_VERSION', defined( 'WP_DEBUG' ) && WP_DEBUG ? time() : '1.0.0' );
define( 'BS_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'BS_DIR_PATH', plugin_dir_path( __FILE__ ) );

class Book_Store {

    public $bs_table_version = '1.0.1';

    function __construct() {
        register_activation_hook( __FILE__, [ $this, 'register_activation_hook' ] );

        add_action( 'admin_init', [ $this, 'admin_init' ] );
        $this->load_classes();
    }

    private function load_classes() {
        require_once BS_DIR_PATH . 'inc/Admin_Menu.php';
        require_once BS_DIR_PATH . 'inc/Enqueue.php';
        require_once BS_DIR_PATH . 'inc/Ajax.php';

        new BS\Admin_Menu();
        new BS\Enqueue();
        new BS\Ajax();
    }

    public function register_activation_hook() {
        $this->create_or_update_db();
    }

    function admin_init() {
        if ( ! current_user_can( 'update_plugins' ) ) {
            return;
        }

        $db_table_version = get_option( 'bs_custom_data' );

        if ( version_compare( $db_table_version, $this->bs_table_version, '<' ) ) {
            $this->create_or_update_db();
        }
    }

   

    function create_or_update_db() {
        global $wpdb;

        $table_name= $wpdb->prefix . 'book_store';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table_name} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            book_name VARCHAR(255) NOT NULL,
            book_description TEXT,
            publish_year YEAR NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) {$charset_collate};";


        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );

        update_option( 'bs_custom_data', $this->bs_table_version );
    }

}

new Book_Store();