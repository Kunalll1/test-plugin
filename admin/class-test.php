<?php

// Adding Menu

function test_admin_menu()
{

    add_menu_page(
        'Test Plugin',
        'Test',
        'manage_options',
        'test',
        'test_main_page',
        'dashicons-cover-image',
        6
    );
}

add_action('admin_menu', 'test_admin_menu');
// adding Main Page
require plugin_dir_path(__FILE__) . 'partials/admin-mainpage.php';


// Loading Script
