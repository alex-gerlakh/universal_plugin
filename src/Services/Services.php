<?php

namespace PluginNameSpace\Services;
use PluginNameSpace\Admin\Admin;

class Services
{
    private Admin $settingsPage;
    private string $option_name = Admin::OPTION_NAME;
    public function __construct()
    {
        $this->settingsPage = new Admin();
    }

    public function get_data()
    {
        $options = get_option(Admin::OPTION_NAME, []);

        return $options;

    }
}