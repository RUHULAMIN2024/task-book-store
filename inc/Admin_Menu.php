<?php

namespace BS;

class Admin_Menu{
    function __construct()  {
        add_action("admin_menu", [$this, "adminMenu"]);
    }

    function adminMenu(){
        add_menu_page(
            "Book Store",
            "Book Store",
            "manage_options",
            "book_store",
            [$this, "menu_callback"]
        );
    }

    function menu_callback(){
        echo "<div id='root'></div>";
    }
}