<?php

/**
 * Learnify Homepage Editor
 * Description: Adds Editor -> Homepage admin page. Stores data in options prefixed with home_*. Provides shortcode [learnify_homepage].
 * Version: 1.1
 */

if (! defined('ABSPATH')) {
    exit;
}

class Learnify_Homepage_Editor
{

    private $sections = array();

    public function __construct()
    {
        $this->setup_sections();
        add_action('admin_menu', array($this, 'add_editor_menu'));
        add_action('admin_enqueue_scripts', array($this, 'admin_assets'));
        add_shortcode('learnify_homepage', array($this, 'homepage_shortcode'));
    }

    private function setup_sections()
    {
        $this->sections = array(
            'carousel' => array(
                'title' => 'Carousel',
                'description' => '3 initial items; you can add/remove items. Each item: image, title, subtitle, two buttons (text+url).',
                'fields' => array(
                    'items' => array(
                        'type' => 'repeatable',
                        'fields' => array(
                            'image' => array('type' => 'media', 'label' => 'Image (URL)'),
                            'title' => array('type' => 'text', 'label' => 'Title'),
                            'subtitle' => array('type' => 'text', 'label' => 'Subtitle'),
                            'btn1_text' => array('type' => 'text', 'label' => 'Button 1 Text'),
                            'btn1_url' => array('type' => 'url', 'label' => 'Button 1 URL'),
                            'btn2_text' => array('type' => 'text', 'label' => 'Button 2 Text'),
                            'btn2_url' => array('type' => 'url', 'label' => 'Button 2 URL'),
                        ),
                        'default_count' => 3
                    )
                )
            ),
            'about' => array(
                'title' => 'About',
                'fields' => array(
                    'section_name' => array('type' => 'text', 'label' => 'Section name'),
                    'title' => array('type' => 'text', 'label' => 'Title'),
                    'paragraph' => array('type' => 'wysiwyg', 'label' => 'Paragraph (only &lt;p&gt; and &lt;br&gt; will be allowed)'),
                    'btn_text' => array('type' => 'text', 'label' => 'Button text'),
                    'btn_url' => array('type' => 'url', 'label' => 'Button URL')
                )
            ),
            'apply_courses' => array(
                'title' => 'Apply Course',
                'description' => 'Two items',
                'fields' => array(
                    'items' => array(
                        'type' => 'repeatable',
                        'fields' => array(
                            'title' => array('type' => 'text', 'label' => 'Title'),
                            'subtitle' => array('type' => 'text', 'label' => 'Subtitle'),
                            'btn_text' => array('type' => 'text', 'label' => 'Button text'),
                            'btn_url' => array('type' => 'url', 'label' => 'Button URL')
                        ),
                        'default_count' => 2,
                        'fixed_count' => true
                    )
                )
            ),
            'our_course' => array(
                'title' => 'Our Course',
                'fields' => array(
                    'section_name' => array('type' => 'text', 'label' => 'Section name'),
                    'title' => array('type' => 'text', 'label' => 'Title')
                )
            ),
            'featured_teachers' => array(
                'title' => 'Featured Teachers',
                'description' => '4 items',
                'fields' => array(
                    'section_name' => array('type' => 'text', 'label' => 'Section name'),
                    'title' => array('type' => 'text', 'label' => 'Title'),
                    'paragraph' => array('type' => 'wysiwyg', 'label' => 'Paragraph (only &lt;p&gt; and &lt;br&gt; allowed)'),
                    'btn_text' => array('type' => 'text', 'label' => 'Button text'),
                    'btn_url' => array('type' => 'url', 'label' => 'Button URL'),
                    'items' => array(
                        'type' => 'repeatable',
                        'fields' => array(
                            'image' => array('type' => 'media', 'label' => 'Image (URL)'),
                            'name' => array('type' => 'text', 'label' => 'Name'),
                            'role' => array('type' => 'text', 'label' => 'Role')
                        ),
                        'default_count' => 4,
                        'fixed_count' => true
                    )
                )
            ),
            'publications' => array(
                'title' => 'Publications',
                'description' => 'Repeatable items',
                'fields' => array(
                    'section_name' => array('type' => 'text', 'label' => 'Section name'),
                    'title' => array('type' => 'text', 'label' => 'Title'),
                    'items' => array(
                        'type' => 'repeatable',
                        'fields' => array(
                            'image' => array('type' => 'media', 'label' => 'Image (URL)'),
                            'para' => array('type' => 'textarea', 'label' => 'Paragraph'),
                            'name' => array('type' => 'text', 'label' => 'Name'),
                            'role' => array('type' => 'text', 'label' => 'Role')
                        ),
                        'default_count' => 0
                    )
                )
            ),
            'latest_news' => array(
                'title' => 'Latest News',
                'fields' => array(
                    'section_name' => array('type' => 'text', 'label' => 'Section name'),
                    'title' => array('type' => 'text', 'label' => 'Title')
                )
            ),
            'clients' => array(
                'title' => 'Clients',
                'description' => '4 images (client logos)',
                'fields' => array(
                    'images' => array(
                        'type' => 'repeatable',
                        'fields' => array(
                            // For simple_array true we will accept string items (image urls).
                            'image' => array('type' => 'media', 'label' => 'Image (URL)')
                        ),
                        'default_count' => 4,
                        'fixed_count' => true,
                        'simple_array' => true
                    )
                )
            )
        );
    }

    public function add_editor_menu()
    {
        add_menu_page(
            'Editor',
            'Editor',
            'manage_options',
            'lf-editor',
            array($this, 'empty_editor_page'),
            'dashicons-edit',
            58
        );

        add_submenu_page(
            'lf-editor',
            'Homepage Editor',
            'Homepage',
            'manage_options',
            'lf-editor-homepage',
            array($this, 'homepage_editor_page')
        );
    }

    public function empty_editor_page()
    {
        if (current_user_can('manage_options')) {
            wp_safe_redirect(admin_url('admin.php?page=lf-editor-homepage'));
            exit;
        }
    }

    public function admin_assets($hook)
    {
        if (isset($_GET['page']) && $_GET['page'] === 'lf-editor-homepage') {
            wp_enqueue_media();
            wp_enqueue_script('jquery');
        }
    }

    public function homepage_editor_page()
    {
        if (! current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }

        if (isset($_POST['lf_homepage_save'])) {
            if (! isset($_POST['lf_homepage_editor_nonce']) || ! wp_verify_nonce($_POST['lf_homepage_editor_nonce'], 'lf_homepage_editor_save')) {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            } else {
                $this->handle_save();
                echo '<div class="notice notice-success is-dismissible"><p>Homepage settings saved.</p></div>';
            }
        }

?>
        <div class="wrap">
            <h1>Homepage Editor</h1>
            <form method="post" action="">
                <?php wp_nonce_field('lf_homepage_editor_save', 'lf_homepage_editor_nonce'); ?>
                <input type="hidden" name="lf_homepage_save" value="1" />

                <?php
                // Use a counter for section numbering (avoid possible array_search problems)
                $section_idx = 0;
                foreach ($this->sections as $section_key => $section) :
                    $section_idx++;
                    $option_value = get_option("home_{$section_key}", array());
                ?>
                    <h2 style="margin-top:1.2em;">Section <?php echo intval($section_idx); ?> — <?php echo esc_html(isset($section['title']) ? $section['title'] : $section_key); ?></h2>

                    <?php if (! empty($section['description'])) : ?>
                        <p><?php echo wp_kses_post($section['description']); ?></p>
                    <?php endif; ?>

                    <?php
                    if (isset($section['fields']) && is_array($section['fields'])) {
                        foreach ($section['fields'] as $field_key => $field_config) {
                            $this->render_field($section_key, $field_key, $field_config, $option_value);
                        }
                    }
                    ?>

                    <hr>
                <?php endforeach; ?>

                <p><input type="submit" class="button button-primary" value="Save Homepage" /></p>
            </form>
        </div>

        <style>
            .lf-preview img {
                max-width: 180px;
                margin-top: 6px;
                display: block;
            }

            .lf-item .lf-preview img {
                max-width: 220px;
            }

            .lf-repeatable-item {
                border: 1px solid #ddd;
                padding: 10px;
                margin-bottom: 10px;
            }

            .lf-repeatable-item.dashed {
                border-style: dashed;
            }
        </style>

        <script>
            (function($) {
                // Remove the global frame variable - create a new one for each click

                // Media uploader
                $(document).on('click', '.lf-media-btn', function(e) {
                    e.preventDefault();
                    var btn = $(this);
                    var input = btn.siblings('input[type="text"]').first();

                    // Create a new frame for each click
                    var frame = wp.media({
                        title: 'Select or Upload Image',
                        library: {
                            type: 'image'
                        },
                        multiple: false,
                        button: {
                            text: 'Use this image'
                        }
                    });

                    frame.on('select', function() {
                        var attachment = frame.state().get('selection').first().toJSON();
                        input.val(attachment.url);
                        var preview = input.siblings('.lf-preview').first();
                        preview.html('<img src="' + attachment.url + '" style="max-width:160px;height:auto;border:1px solid #ccc;padding:4px;">');
                    });

                    frame.open();
                });

                // Add repeatable item
                $(document).on('click', '.lf-add-repeatable', function(e) {
                    e.preventDefault();
                    var container = $(this).data('container');
                    var template = $(this).data('template');
                    var idx = Date.now();
                    var html = template.replace(/{{index}}/g, idx);
                    $(container).append(html);
                });

                // Remove repeatable item
                $(document).on('click', '.lf-remove-repeatable', function(e) {
                    e.preventDefault();
                    if (confirm('Remove this item?')) {
                        $(this).closest('.lf-repeatable-item').remove();
                    }
                });

            })(jQuery);
        </script>
<?php
    }

    private function render_field($section_key, $field_key, $field_config, $option_value)
    {
        $value = '';
        if (is_array($option_value) && isset($option_value[$field_key])) {
            $value = $option_value[$field_key];
        }

        $type = isset($field_config['type']) ? $field_config['type'] : 'text';

        if ($type === 'repeatable') {
            $this->render_repeatable_field($section_key, $field_key, $field_config, $value);
        } else {
            $this->render_single_field($section_key, $field_key, $field_config, $value);
        }
    }

    private function render_single_field($section_key, $field_key, $field_config, $value)
    {
        $name = "home_{$section_key}[{$field_key}]";
        $id = "home_{$section_key}_{$field_key}";
        $label = isset($field_config['label']) ? $field_config['label'] : $field_key;
        $type = isset($field_config['type']) ? $field_config['type'] : 'text';

        echo '<p>';
        echo '<label>' . esc_html($label) . '</label><br>';

        switch ($type) {
            case 'text':
            case 'url':
                echo '<input type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" style="width:60%;" />';
                break;

            case 'wysiwyg':
                // ensure unique id for wp_editor
                $editor_id = $id . '_' . rand(1000, 9999);

                // Ensure value is properly formatted for the editor
                if (!empty($value) && strpos(trim($value), '<p>') !== 0) {
                    $value = wpautop($value);
                }

                wp_editor($value, $editor_id, array(
                    'textarea_name' => $name,
                    'textarea_rows' => 6,
                    'teeny' => true,
                    'media_buttons' => false,
                    'tinymce' => array(
                        'toolbar1' => '',
                        'toolbar2' => '',
                        'toolbar3' => '',
                        'toolbar4' => '',
                        'menubar' => false,
                    ),
                    'quicktags' => false,
                ));
                break;

            case 'textarea':
                echo '<textarea name="' . esc_attr($name) . '" rows="3" style="width:80%;">' . esc_textarea($value) . '</textarea>';
                break;

            case 'media':
                echo '<input type="text" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" style="width:60%;" />';
                echo '<button class="button lf-media-btn" type="button">Select Image</button>';
                echo '<div class="lf-preview">';
                if ($value) {
                    echo '<img src="' . esc_url($value) . '" style="max-width:160px;height:auto;border:1px solid #ccc;padding:4px;">';
                }
                echo '</div>';
                break;

            default:
                echo '<input type="text" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" style="width:60%;" />';
                break;
        }

        echo '</p>';
    }

    private function render_repeatable_field($section_key, $field_key, $field_config, $items)
    {
        $container_id = "lf-{$section_key}-{$field_key}";
        $title = isset($this->sections[$section_key]['title']) ? $this->sections[$section_key]['title'] : $field_key;
        $default_count = isset($field_config['default_count']) ? intval($field_config['default_count']) : 0;
        $fixed_count = ! empty($field_config['fixed_count']);
        $simple_array = ! empty($field_config['simple_array']);

        // Normalize items
        if (empty($items) && $default_count > 0) {
            if ($simple_array) {
                // simple array of empty strings
                $items = array_fill(0, $default_count, '');
            } else {
                $items = array_fill(0, $default_count, array());
            }
        }

        if (! is_array($items)) {
            // If stored as single string, make it an array
            $items = array($items);
        }

        echo '<div id="' . esc_attr($container_id) . '">';

        foreach ($items as $index => $item) {
            $item_class = $fixed_count ? 'lf-repeatable-item dashed' : 'lf-repeatable-item';
            echo '<div class="' . esc_attr($item_class) . '" data-index="' . esc_attr($index) . '">';

            if (! $fixed_count) {
                echo '<strong>' . esc_html($title) . ' Item</strong>';
            }

            // If simple_array, the stored $item may be a scalar (string)
            if ($simple_array) {
                // Expect single sub-field (first defined field)
                $first_sub_key = null;
                $first_sub_config = null;
                if (isset($field_config['fields']) && is_array($field_config['fields'])) {
                    foreach ($field_config['fields'] as $k => $cfg) {
                        $first_sub_key = $k;
                        $first_sub_config = $cfg;
                        break;
                    }
                }

                $sub_field_key = $first_sub_key ? $first_sub_key : 'value';
                $sub_field_config = is_array($first_sub_config) ? $first_sub_config : array('type' => 'text', 'label' => ucwords($sub_field_key));
                $sub_value = is_array($item) && isset($item[$sub_field_key]) ? $item[$sub_field_key] : (is_scalar($item) ? $item : '');
                $sub_name = "home_{$section_key}[{$field_key}][{$index}][{$sub_field_key}]";

                echo '<p>';
                echo '<label>' . esc_html(isset($sub_field_config['label']) ? $sub_field_config['label'] : $sub_field_key) . '</label><br>';

                switch (isset($sub_field_config['type']) ? $sub_field_config['type'] : 'text') {
                    case 'text':
                    case 'url':
                        echo '<input type="text" name="' . esc_attr($sub_name) . '" value="' . esc_attr($sub_value) . '" style="width:60%;" />';
                        break;

                    case 'textarea':
                        echo '<textarea name="' . esc_attr($sub_name) . '" rows="3" style="width:80%;">' . esc_textarea($sub_value) . '</textarea>';
                        break;

                    case 'media':
                        echo '<input type="text" name="' . esc_attr($sub_name) . '" value="' . esc_attr($sub_value) . '" style="width:60%;" />';
                        echo '<button class="button lf-media-btn" type="button">Select Image</button>';
                        echo '<div class="lf-preview">';
                        if ($sub_value) {
                            echo '<img src="' . esc_url($sub_value) . '" style="max-width:160px;height:auto;border:1px solid #ccc;padding:4px;">';
                        }
                        echo '</div>';
                        break;

                    default:
                        echo '<input type="text" name="' . esc_attr($sub_name) . '" value="' . esc_attr($sub_value) . '" style="width:60%;" />';
                        break;
                }

                echo '</p>';
            } else {
                // Normal repeatable: $item expected to be array of subfields
                foreach ($field_config['fields'] as $sub_field_key => $sub_field_config) {
                    $sub_value = is_array($item) && isset($item[$sub_field_key]) ? $item[$sub_field_key] : '';
                    $sub_name = "home_{$section_key}[{$field_key}][{$index}][{$sub_field_key}]";
                    $label = isset($sub_field_config['label']) ? $sub_field_config['label'] : $sub_field_key;
                    $type = isset($sub_field_config['type']) ? $sub_field_config['type'] : 'text';

                    echo '<p>';
                    echo '<label>' . esc_html($label) . '</label><br>';

                    switch ($type) {
                        case 'text':
                        case 'url':
                            $style = isset($field_config['simple_array']) && $field_config['simple_array'] ? 'width:60%;' : 'width:70%;';
                            echo '<input type="' . esc_attr($type) . '" name="' . esc_attr($sub_name) . '" value="' . esc_attr($sub_value) . '" style="' . $style . '" />';
                            break;

                        case 'textarea':
                            echo '<textarea name="' . esc_attr($sub_name) . '" rows="3" style="width:80%;">' . esc_textarea($sub_value) . '</textarea>';
                            break;

                        case 'media':
                            echo '<input type="text" name="' . esc_attr($sub_name) . '" value="' . esc_attr($sub_value) . '" style="width:60%;" />';
                            echo '<button class="button lf-media-btn" type="button">Select Image</button>';
                            echo '<div class="lf-preview">';
                            if ($sub_value) {
                                $max_width = $section_key === 'carousel' ? '220px' : '160px';
                                echo '<img src="' . esc_url($sub_value) . '" style="max-width:' . esc_attr($max_width) . ';height:auto;border:1px solid #ccc;padding:4px;">';
                            }
                            echo '</div>';
                            break;

                        default:
                            echo '<input type="text" name="' . esc_attr($sub_name) . '" value="' . esc_attr($sub_value) . '" style="width:70%;" />';
                            break;
                    }

                    echo '</p>';
                }
            }

            if (! $fixed_count) {
                echo '<p><button class="button lf-remove-repeatable" type="button">Remove this item</button></p>';
            }

            echo '</div>';
        }

        echo '</div>';

        if (! $fixed_count) {
            $template = $this->get_repeatable_template($section_key, $field_key, $field_config);
            echo '<p><button class="button button-primary lf-add-repeatable" type="button" data-container="#' . esc_attr($container_id) . '" data-template="' . esc_attr($template) . '">Add ' . esc_html($title) . ' Item</button></p>';
        }
    }

    private function get_repeatable_template($section_key, $field_key, $field_config)
    {
        $simple_array = ! empty($field_config['simple_array']);
        $title = isset($this->sections[$section_key]['title']) ? $this->sections[$section_key]['title'] : $field_key;

        $template = '<div class="lf-repeatable-item" data-index="{{index}}" style="border:1px solid #ddd;padding:10px;margin-bottom:10px;">';
        $template .= '<strong>' . esc_html($title) . ' Item</strong>';

        if ($simple_array) {
            // Use first sub field if available
            $first_sub_key = null;
            $first_sub_config = null;
            if (isset($field_config['fields']) && is_array($field_config['fields'])) {
                foreach ($field_config['fields'] as $k => $cfg) {
                    $first_sub_key = $k;
                    $first_sub_config = $cfg;
                    break;
                }
            }
            $sub_field_key = $first_sub_key ? $first_sub_key : 'value';
            $sub_field_config = is_array($first_sub_config) ? $first_sub_config : array('type' => 'text', 'label' => ucwords($sub_field_key));
            $sub_name = "home_{$section_key}[{$field_key}][{{index}}][{$sub_field_key}]";

            $template .= '<p>';
            $template .= '<label>' . esc_html(isset($sub_field_config['label']) ? $sub_field_config['label'] : $sub_field_key) . '</label><br>';

            $type = isset($sub_field_config['type']) ? $sub_field_config['type'] : 'text';
            switch ($type) {
                case 'text':
                case 'url':
                    $template .= '<input type="text" name="' . esc_attr($sub_name) . '" value="" style="width:60%;" />';
                    break;
                case 'textarea':
                    $template .= '<textarea name="' . esc_attr($sub_name) . '" rows="3" style="width:80%;"></textarea>';
                    break;
                case 'media':
                    $template .= '<input type="text" name="' . esc_attr($sub_name) . '" value="" style="width:60%;" />';
                    $template .= '<button class="button lf-media-btn" type="button">Select Image</button>';
                    $template .= '<div class="lf-preview"></div>';
                    break;
                default:
                    $template .= '<input type="text" name="' . esc_attr($sub_name) . '" value="" style="width:60%;" />';
                    break;
            }

            $template .= '</p>';
        } else {
            foreach ($field_config['fields'] as $sub_field_key => $sub_field_config) {
                $sub_name = "home_{$section_key}[{$field_key}][{{index}}][{$sub_field_key}]";
                $label = isset($sub_field_config['label']) ? $sub_field_config['label'] : $sub_field_key;
                $type = isset($sub_field_config['type']) ? $sub_field_config['type'] : 'text';

                $template .= '<p>';
                $template .= '<label>' . esc_html($label) . '</label><br>';

                switch ($type) {
                    case 'text':
                    case 'url':
                        $style = 'width:70%;';
                        $template .= '<input type="' . esc_attr($type) . '" name="' . esc_attr($sub_name) . '" value="" style="' . $style . '" />';
                        break;

                    case 'textarea':
                        $template .= '<textarea name="' . esc_attr($sub_name) . '" rows="3" style="width:80%;"></textarea>';
                        break;

                    case 'media':
                        $template .= '<input type="text" name="' . esc_attr($sub_name) . '" value="" style="width:60%;" />';
                        $template .= '<button class="button lf-media-btn" type="button">Select Image</button>';
                        $template .= '<div class="lf-preview"></div>';
                        break;

                    default:
                        $template .= '<input type="text" name="' . esc_attr($sub_name) . '" value="" style="width:70%;" />';
                        break;
                }

                $template .= '</p>';
            }
        }

        $template .= '<p><button class="button lf-remove-repeatable" type="button">Remove this item</button></p>';
        $template .= '</div>';

        return $template;
    }

    private function handle_save()
    {
        foreach (array_keys($this->sections) as $section_key) {
            if (isset($_POST["home_{$section_key}"])) {
                $data = wp_unslash($_POST["home_{$section_key}"]);

                // Sanitize data based on field types
                $data = $this->sanitize_section_data($section_key, $data);

                update_option("home_{$section_key}", $data);
            } else {
                // If nothing posted for this section, optionally clear it? (currently do nothing)
            }
        }
    }

    private function sanitize_section_data($section_key, $data)
    {
        if (! isset($this->sections[$section_key]['fields']) || ! is_array($this->sections[$section_key]['fields'])) {
            return $data;
        }

        foreach ($this->sections[$section_key]['fields'] as $field_key => $field_config) {
            if (! isset($data[$field_key])) continue;

            if (isset($field_config['type']) && $field_config['type'] === 'repeatable') {
                $data[$field_key] = $this->sanitize_repeatable_data($field_config, $data[$field_key]);
            } else {
                $data[$field_key] = $this->sanitize_single_field($field_config, $data[$field_key]);
            }
        }

        return $data;
    }

    private function sanitize_repeatable_data($field_config, $items)
    {
        $sanitized_items = array();
        $simple_array = ! empty($field_config['simple_array']);

        // If items is not array, wrap it
        if (! is_array($items)) {
            $items = array($items);
        }

        foreach ($items as $item) {
            if ($simple_array) {
                // Expect scalar or single-field array; sanitize scalar as URL (media) or text depending on definition
                $first_sub_key = null;
                $first_sub_config = null;
                if (isset($field_config['fields']) && is_array($field_config['fields'])) {
                    foreach ($field_config['fields'] as $k => $cfg) {
                        $first_sub_key = $k;
                        $first_sub_config = $cfg;
                        break;
                    }
                }

                $type = isset($first_sub_config['type']) ? $first_sub_config['type'] : 'text';
                if (is_array($item) && isset($item[$first_sub_key])) {
                    $raw = $item[$first_sub_key];
                } else {
                    // scalar
                    $raw = is_scalar($item) ? $item : '';
                }

                $sanitized_items[] = $this->sanitize_single_field(array('type' => $type), $raw);
            } else {
                $sanitized_item = array();

                if (! is_array($item)) {
                    // item should be array of subfields; if not, skip or turn into empty array
                    $item = array();
                }

                foreach ($field_config['fields'] as $sub_field_key => $sub_field_config) {
                    if (isset($item[$sub_field_key])) {
                        $sanitized_item[$sub_field_key] = $this->sanitize_single_field($sub_field_config, $item[$sub_field_key]);
                    } else {
                        // Empty or not provided - set default empty
                        $sanitized_item[$sub_field_key] = '';
                    }
                }

                $sanitized_items[] = $sanitized_item;
            }
        }

        return $sanitized_items;
    }

    private function sanitize_single_field($field_config, $value)
    {
        $type = isset($field_config['type']) ? $field_config['type'] : 'text';

        switch ($type) {
            case 'text':
                return sanitize_text_field($value);
            case 'url':
                return esc_url_raw($value);
            case 'wysiwyg':
                // Only allow <p> tags, nothing else
                $allowed_tags = array(
                    'p' => array(), // Only allow <p> tags with no attributes
                );

                // Strip all other HTML tags including <br>
                $value = wp_kses($value, $allowed_tags);

                // Ensure the content is properly formatted with paragraphs
                // This will preserve the paragraph structure when re-displaying in editor
                if (!empty($value)) {
                    // If content doesn't start with <p>, wrap it
                    if (strpos(trim($value), '<p>') !== 0) {
                        $value = wpautop($value);
                    }
                }

                return $value;

                return $value;
            case 'textarea':
                return sanitize_textarea_field($value);
            case 'media':
                return esc_url_raw($value);
            default:
                return sanitize_text_field($value);
        }
    }

    public function homepage_shortcode($atts)
    {
        ob_start();

        // This outputs the homepage sections with dynamic data
        foreach ($this->sections as $section_key => $section) {
            $data = get_option("home_{$section_key}", array());
            if (! empty($data)) {
                echo '<div class="home-section home-' . esc_attr($section_key) . '">';
                echo '<h3>' . esc_html(isset($section['title']) ? $section['title'] : $section_key) . '</h3>';
                echo '<pre style="white-space:pre-wrap;">' . esc_html(print_r($data, true)) . '</pre>'; // safer debug view
                echo '</div>';
            }
        }

        return ob_get_clean();
    }

    // Helper function to get section data for use in templates
    public static function get_section_data($section_key)
    {
        return get_option("home_{$section_key}", array());
    }
}

// Initialize the plugin
new Learnify_Homepage_Editor();

// Template function for easy access to section data
function lf_get_home_section($section_key)
{
    return Learnify_Homepage_Editor::get_section_data($section_key);
}
