<?php
/**
 * Plugin Name: PluginName
 * Description: PluginDescription
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/src/Plugin.php';
require_once __DIR__ . '/src/Admin/Admin.php';
require_once __DIR__ . '/src/Frontend/Frontend.php';
require_once __DIR__ . '/src/Services/Services.php';
require_once __DIR__ . '/src/Settings/Settings.php';

use PluginNameSpace\Plugin;

define('MYPLUGIN_VERSION', '1.0.1');
define('MYPLUGIN_PATH', plugin_dir_path(__FILE__));
define('MYPLUGIN_URL', plugin_dir_url(__FILE__));


$plugin = new Plugin();
$plugin->run();