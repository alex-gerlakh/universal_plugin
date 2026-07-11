<?php

namespace PluginNameSpace\Frontend;

use PluginNameSpace\Services\Services;

class Frontend
{
    public function init()
    {
        // Обидва типи активів реєструються на одному хуку
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);
        add_shortcode('pluginslug_shortcode', [$this, 'render']);
    }

    public function register_assets(): void
    {
        // Реєструємо стилі
        wp_register_style(
            'pluginslug-frontend',
            MYPLUGIN_URL . 'assets/css/frontend.css', // Виправив шлях
            [],
            MYPLUGIN_VERSION
        );

        // Реєструємо скрипти
        wp_register_script(
            'pluginslug-frontend',
            MYPLUGIN_URL . 'assets/js/frontend.js', // Виправив шлях
            ['jquery'], // Можна додати залежності, якщо треба
            MYPLUGIN_VERSION,
            true // Краще завантажувати в футері
        );
    }

    public function render($atts)
    {
        // Підключаємо зареєстровані файли саме тоді, коли викликається шорткод
        wp_enqueue_style('pluginslug-frontend');
        wp_enqueue_script('pluginslug-frontend');

        ob_start();
        ?>
        <div class="plugin-wrapper">
            <p>Ваш контент шорткоду!!!</p>
        </div>
        <?php
        return ob_get_clean();
    }
}