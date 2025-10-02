<?php

/**
 * Plugin Name: Gravity Forms Shamsi Date
 * Description: Add Jalali (Shamsi) Date field to Gravity Forms using jalaliDatepicker
 * Plugin URI:  https://github.com/rr-rad/gf-shamsi-date
 * Version: 1.2
 * Author: Reza Rad
 * Author URI:  https://technocloud.ir
 * Text Domain: gf-shamsi-date
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) exit;

class GF_Field_Shamsi_Date extends GF_Field
{

    public $type = 'shamsi_date';

    public function get_form_editor_field_title()
    {
        return esc_attr__('Shamsi Date', 'gf-shamsi-date');
    }

    public function get_form_editor_button()
    {
        return array(
            'group' => 'advanced_fields',
            'text'  => $this->get_form_editor_field_title(),
        );
    }

    public function get_form_editor_field_settings()
    {
        return [
            'label_setting',
            'description_setting',
            'admin_label_setting',
            'rules_setting',
            'required_setting',
            'error_message_setting',
            'visibility_setting',
            'size_setting',
            'placeholder_setting',
            'default_value_setting',
            'conditional_logic_field_setting',
            'shamsi_date_min_setting',
            'shamsi_date_max_setting',
        ];
    }

    public function is_conditional_logic_supported()
    {
        return true;
    }

    public function get_field_input($form, $value = '', $entry = null)
    {
        $id       = (int) $this->id;
        $form_id  = (int) $form['id'];
        $field_id = "input_{$form_id}_{$id}";
        $tabindex = $this->get_tabindex();

        $value    = esc_attr($value);
        $min_date = esc_attr($this->shamsiDateMin);
        $max_date = esc_attr($this->shamsiDateMax);

        return sprintf(
            '<input type="text" data-jdp %s %s id="%s" name="input_%d" value="%s" class="jumpto-input medium ginput_text" %s readonly />',
            $min_date ? 'data-jdp-max-date="' . $min_date . '"' : '',
            $max_date ? 'data-jdp-max-date="' . $max_date . '"' : '',
            esc_attr($field_id),
            $id,
            $value,
            $tabindex
        );
    }

    public function validate($value, $form)
    {
        if ($this->isRequired && rgblank($value)) {
            $this->failed_validation  = true;
            $this->validation_message = empty($this->errorMessage) ? __('This field is required.', 'gf-shamsi-date') : $this->errorMessage;
        }
    }
}

// Register field only if Gravity Forms is active
add_action('plugins_loaded', function () {
    if (class_exists('GFForms')) {
        GF_Fields::register(new GF_Field_Shamsi_Date());
    }
});

// Add settings (min/max date) to editor
add_action('gform_field_standard_settings', function ($position, $form_id) {
    if ($position == 25) {
?>
        <li class="shamsi_date_min_setting field_setting">
            <label for="field_shamsi_date_min" class="section_label">
                <?php esc_html_e('Minimum Date (e.g., 140/01/01)', 'gf-shamsi-date'); ?>
            </label>
            <input type="text" id="field_shamsi_date_min" onchange="SetFieldProperty('shamsiDateMin', this.value);" />
        </li>
        <li class="shamsi_date_max_setting field_setting">
            <label for="field_shamsi_date_max" class="section_label">
                <?php esc_html_e('Maximum Date (e.g., 1403/12/29)', 'gf-shamsi-date'); ?>
            </label>
            <input type="text" id="field_shamsi_date_max" onchange="SetFieldProperty('shamsiDateMax', this.value);" />
        </li>
    <?php
    }
}, 10, 2);

add_action('gform_editor_js_set_default_values', function () {
    ?>
    case "shamsi_date" :
    field.label = "<?php esc_html_e('Shamsi Date', 'gf-shamsi-date'); ?>";
    field.shamsiDateMin = "";
    field.shamsiDateMax = "";
    break;
    <?php
});

// Enqueue local assets
add_action('gform_enqueue_scripts', function ($form, $is_ajax) {
    $plugin_url = plugin_dir_url(__FILE__);
    wp_enqueue_script('jalalidatepicker', $plugin_url . 'assets/js/jalalidatepicker.min.js', ['jquery'], null, true);
    wp_enqueue_style('jalalidatepicker-css', $plugin_url . 'assets/css/jalalidatepicker.min.css', [], null);

    add_action('wp_footer', function () {
    ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                if (typeof jalaliDatepicker !== "undefined") {
                    jalaliDatepicker.startWatch({
                        minDate: "attr",
                        maxDate: "attr"
                    });
                }
            });
        </script>
<?php
    });
}, 10, 2);

// Load translations
add_action('plugins_loaded', function () {
    load_plugin_textdomain('gf-shamsi-date', false, dirname(plugin_basename(__FILE__)) . '/languages/');
});
