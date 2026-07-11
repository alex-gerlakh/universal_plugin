<?php

namespace PluginNameSpace\Admin;

use PluginNameSpace\Settings\Settings;

class Admin
{
    private Settings $settings;
    public const OPTION_NAME = 'pluginslug_settings';

    public function __construct() {
        $this->settings = new Settings();
    }

    public function init(): void {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function enqueue_assets(string $hook_suffix): void {
        $page = $this->settings->get_page_config();
        if (strpos($hook_suffix, $page['menu_slug']) === false) return;

        wp_enqueue_media();
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('pluginslug-backend', MYPLUGIN_URL . 'assets/js/backend.js', ['jquery', 'wp-color-picker'], time(), true);
        wp_enqueue_style('pluginslug-backend', MYPLUGIN_URL . 'assets/css/backend.css', [], time());
    }

    public function register_menu(): void {
        $page = $this->settings->get_page_config();
        $callback = [$this, 'render_page'];

        if ($page['menu_parent'] === 'none') {
            add_menu_page($page['page_title'], $page['menu_title'], $page['capability'], $page['menu_slug'], $callback, $page['icon'], $page['position']);
        } else {
            add_submenu_page($page['menu_parent'], $page['page_title'], $page['menu_title'], $page['capability'], $page['menu_slug'], $callback);
        }
    }

    public function register_settings(): void {
        register_setting(self::OPTION_NAME . '_group', self::OPTION_NAME, [$this, 'sanitize']);
    }

    public function render_page(): void {
        $page_config = $this->settings->get_page_config();
        $tabs        = $this->settings->admin_data();
        $values      = get_option(self::OPTION_NAME, []);
        ?>
        <div class="wrap">
            <h1><?php echo esc_html($page_config['page_title']); ?></h1>
            <?php if ($page_config['page_description']): ?>
                <p class="description"><?php echo esc_html($page_config['page_description']); ?></p>
            <?php endif; ?>

            <h2 class="nav-tab-wrapper">
                <?php $i = 0; foreach ($tabs as $id => $tab) : ?>
                    <a href="#tab-<?php echo esc_attr($id); ?>" class="nav-tab <?php echo $i === 0 ? 'nav-tab-active' : ''; ?>">
                        <?php echo esc_html($tab['title']); ?>
                    </a>
                    <?php $i++; endforeach; ?>
            </h2>

            <form method="post" action="options.php" style="margin-top: 20px;">
                <?php settings_fields(self::OPTION_NAME . '_group'); ?>
                <?php $i = 0; foreach ($tabs as $id => $tab) : ?>
                    <div id="tab-<?php echo esc_attr($id); ?>" class="tab-content <?php echo $i === 0 ? 'active' : ''; ?>">
                        <table class="form-table custom-admin-fields">
                            <?php foreach ($tab['fields'] as $field) : ?>
                                <tr>
                                    <td>
                                        <label class="main-field-label"><?php echo esc_html($field['field_name']); ?></label>
                                    </td>
                                    <td>
                                        <?php
                                        $val = $values[$field['field_slug']] ?? '';
                                        if (($field['field_type'] ?? '') === 'repeater') {
                                            $this->render_repeater($field, $val);
                                        } else {
                                            $this->render_element($field, self::OPTION_NAME . '[' . $field['field_slug'] . ']', $val);
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                    <?php $i++; endforeach; ?>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    private function render_element($conf, $name, $val) {
        $type = $conf['type'] ?? $conf['field_type'] ?? 'text';
        $style = 'width: 100%; max-width: 400px;';

        switch ($type) {
            case 'image':
                $url = $val ? wp_get_attachment_image_url($val, 'thumbnail') : '';
                echo '<div class="img-picker-wrapper">';
                echo '<input type="hidden" name="'.esc_attr($name).'" value="'.esc_attr($val).'" class="img-id">';
                echo '<div class="img-display-area">';
                echo '<div class="img-prev">'.($url ? '<img src="'.$url.'">' : '').'</div>';
                echo '<button type="button" class="remove-img" style="'.($val?'':'display:none').'">✕</button>';
                echo '</div>';
                echo '<div class="picker-controls"><button type="button" class="button button-small select-img">Фото</button></div>';
                echo '</div>';
                break;
            case 'file':
                $file_name = $val ? basename(get_attached_file($val)) : 'Файл';
                echo '<div class="file-picker-wrapper">';
                echo '<input type="hidden" name="'.esc_attr($name).'" value="'.esc_attr($val).'" class="file-id">';
                echo '<div class="file-display-area">';
                echo '<span class="file-info">'.esc_html($file_name).'</span>';
                echo '<button type="button" class="remove-file" style="'.($val?'':'display:none').'">✕</button>';
                echo '</div>';
                echo '<div class="picker-controls"><button type="button" class="button button-small select-file">Вибрати</button></div>';
                echo '</div>';
                break;
            case 'textarea': echo '<textarea rows="3" name="'.esc_attr($name).'" style="'.$style.'">'.esc_textarea($val).'</textarea>'; break;
            case 'checkbox': echo '<input type="checkbox" name="'.esc_attr($name).'" value="1" '.checked($val, 1, false).'>'; break;
            case 'color': echo '<input type="text" name="'.esc_attr($name).'" value="'.esc_attr($val).'" class="wp-color-picker-field">'; break;
            case 'category': wp_dropdown_categories(['name'=>$name,'selected'=>$val,'show_option_all'=>'— Всі —','style'=>$style,'taxonomy'=>$conf['taxonomy']??'category','hierarchical'=>true]); break;
            default: echo '<input type="text" name="'.esc_attr($name).'" value="'.esc_attr($val).'" style="'.$style.'">'; break;
        }
    }

    private function render_repeater($field, $value) {
        $items = is_array($value) ? $value : [];
        $layout = $field['layout'] ?? 'table';
        echo '<div class="pluginslug-repeater layout-'.esc_attr($layout).'">';
        echo '<div class="repeater-items">';
        foreach ($items as $index => $item) { $this->render_repeater_row($field, $index, $item); }
        echo '</div>';
        echo '<button type="button" class="button add-repeater-item">Додати запис</button>';
        echo '<script type="text/template" class="repeater-template">';
        $this->render_repeater_row($field, '__INDEX__', []);
        echo '</script></div>';
    }

    private function render_repeater_row($field, $index, $item) {
        echo '<div class="repeater-item">';
        echo '<button type="button" class="remove-repeater-item" title="Видалити рядок">✕</button>';
        foreach ($field['fields'] as $slug => $f) {
            $name = self::OPTION_NAME . '[' . $field['field_slug'] . '][' . $index . '][' . $slug . ']';
            $val = $item[$slug] ?? '';
            echo '<div class="field-row"><b>'.esc_html($f['title']).'</b>';
            $this->render_element($f, $name, $val);
            echo '</div>';
        }
        echo '</div>';
    }

    public function sanitize($input) {
        if (!is_array($input)) return [];
        return $input; // Тут можна додати глибшу очистку
    }
}