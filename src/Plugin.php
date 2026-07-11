<?php

namespace PluginNameSpace;

use PluginNameSpace\Admin\Admin;
use PluginNameSpace\Frontend\Frontend;
use PluginNameSpace\Services\Services;

class Plugin
{
    public function run()
    {
        if (is_admin()) {
            $settings_page = new Admin();
            $settings_page->init();
        }

        $services = new Services();
        //print_r($services->get_data());
        $frontend = new Frontend();
        $frontend->init();
    }
}