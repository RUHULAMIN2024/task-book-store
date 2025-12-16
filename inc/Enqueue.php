<?php

namespace BS;

class Enqueue{
    function __construct()  {
        add_action("admin_enqueue_scripts", [$this, "adminScripts"]);
    }

    function adminScripts($screen){
        if ($screen === "toplevel_page_book_store") {

            $indexAssets = require BS_DIR_PATH . 'build/index.asset.php';

            wp_enqueue_script(
                "book-store-js",
                BS_DIR_URL . 'build/index.js',
                $indexAssets['dependencies'],
                $indexAssets['version'],
                ['in_footer'=> true]
            );
            wp_enqueue_style(
                "book-store-css",
                BS_DIR_URL . 'build/index.css',
                [],
                $indexAssets['version'],
            );

            wp_localize_script( 'book-store-js', 'ajaxData', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'book-store-nonce' ),
        ] );
        }
    }
}