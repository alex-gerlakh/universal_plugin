<?php

namespace PluginNameSpace\Settings;

class Settings
{
    public function get_page_config(): array
    {
        return [
            'page_title'       => 'Налаштування плагіну',
            'menu_title'       => 'Мій Плагін',
            'page_description' => 'Керуйте налаштуваннями контенту та відображенням медіафайлів.',

            /**
             * ВАРІАНТИ РОЗТАШУВАННЯ МЕНЮ (menu_parent):
             * --------------------------------------------------
             */
            'menu_parent'      => 'none',                // Окрема сторінка (головне меню)
            // 'menu_parent'   => 'edit.php',            // В розділі "Записи" (Posts)
            // 'menu_parent'   => 'upload.php',          // В розділі "Медіафайли" (Media)
            // 'menu_parent'   => 'edit.php?post_type=page', // В розділі "Сторінки" (Pages)
            // 'menu_parent'   => 'themes.php',          // В розділі "Вигляд" (Appearance)
            // 'menu_parent'   => 'woocommerce',         // Головне меню WooCommerce
            // 'menu_parent'   => 'edit.php?post_type=product', // В розділі "Товари" (Woo)
            // 'menu_parent'   => 'options-general.php', // В розділі "Налаштування" (Settings)
            // 'menu_parent'   => 'tools.php',           // В розділі "Інструменти" (Tools)
            // 'menu_parent'   => 'users.php',           // В розділі "Користувачі"
            'capability'       => 'manage_options',
            'menu_slug'        => 'pluginslug-settings',
            'icon'             => 'dashicons-admin-generic',
            'position'         => 25
        ];
    }

    public function admin_data(): array
    {
        $use_tabs = true; // Ваша внутрішня логіка
        if($use_tabs) {
            return [
                'general' => [
                    'title' => 'Основні налаштування',
                    'fields' => [
                        [
                            'field_name' => 'Text Field',
                            'field_slug' => 'text_field',
                            'field_type' => 'text',
                        ],
                        [
                            'field_name' => 'Category',
                            'field_slug' => 'category',
                            'field_type' => 'category',
                            'taxonomy' => 'category',
                        ],
                        [
                            'field_name' => 'Логотип (Image)',
                            'field_slug' => 'plugin_logo',
                            'field_type' => 'image',
                        ],
                        [
                            'field_name' => 'Увімкнути функцію',
                            'field_slug' => 'enabled',
                            'field_type' => 'checkbox',
                        ],
                    ]
                ],
                'additional' => [
                    'title' => 'Додатково',
                    'fields' => [
                        [
                            'field_name' => 'Опис',
                            'field_slug' => 'description',
                            'field_type' => 'textarea',
                        ],
                        [
                            'field_name' => 'Кількість',
                            'field_slug' => 'quantity',
                            'field_type' => 'number',
                            'min' => 0,
                        ],
                        [
                            'field_name' => 'Інструкція (PDF)',
                            'field_slug' => 'plugin_doc',
                            'field_type' => 'file',
                            'mimes' => ['application/pdf'],
                        ],
                    ]
                ],
                'repeater_tab' => [
                    'title' => 'Списки та Ріпітери',
                    'fields' => [
                        [
                            'field_name' => 'Елементи списку',
                            'field_slug' => 'my_repeater_field',
                            'field_type' => 'repeater',
                            'layout' => 'table', // Зробив table для компактності
                            'fields' => [
                                'title' => ['type' => 'text', 'title' => 'Заголовок'],
                                'bg_color' => ['type' => 'color', 'title' => 'Колір'],
                                'img' => ['type' => 'image', 'title' => 'Фото'],
                                'doc' => ['type' => 'file', 'title' => 'Файл', 'mimes' => ['application/pdf']],
                            ]
                        ],
                    ]
                ]
            ];
        }
        else {
            return [
                [
                    'field_name' => 'Text Field',
                    'field_slug' => 'text_field',
                    'field_type' => 'text',
                ],
                [
                    'field_name' => 'Category',
                    'field_slug' => 'category',
                    'field_type' => 'category',
                    'taxonomy' => 'category',
                ],
                [
                    'field_name' => 'Логотип (Image)',
                    'field_slug' => 'plugin_logo',
                    'field_type' => 'image',
                ],
                [
                    'field_name' => 'Увімкнути функцію',
                    'field_slug' => 'enabled',
                    'field_type' => 'checkbox',
                ]
            ];
        }
    }
}