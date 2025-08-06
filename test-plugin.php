<?php

/**
 * The plugin bootstrap file
 *
 * @link              https://fossengine.com/
 * @since             1.0.2
 * @package           foss engine
 *
 * @wordpress-plugin
 * Plugin Name:       Test plugin
 * Plugin URI:        https://fossengine.com/
 * Description:       A WordPress plugin that generates content using AI models based on topics from a CSV file, with editing and publishing capabilities.
 * Version:           1.0.2
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Designomate
 * Author URI:        https://designomate.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       foss-engine
 * Domain Path:       /languages
 * contributor:      Kunal Kumar
 * contributor url:  https://kunalkr.in/
 * 
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

require plugin_dir_path(__FILE__) . 'admin/class-test.php';
