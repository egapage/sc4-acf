<?php
// Register the testimonial field group
function register_testimonial_field_group() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_testimonial_block',
            'title' => 'Block: Testimonial',
            'fields' => array(
                // Quote Field
                array(
                    'key' => 'field_testimonial_quote',
                    'label' => 'Quote',
                    'name' => 'quote',
                    'type' => 'textarea',
                    'instructions' => 'Enter the testimonial quote',
                    'required' => 1,
                    'default_value' => '',
                    'placeholder' => 'Enter quote here...',
                    'maxlength' => '',
                    'rows' => 4,
                    'new_lines' => 'wpautop',
                ),
                
                // Author Field
                array(
                    'key' => 'field_testimonial_author',
                    'label' => 'Author',
                    'name' => 'author',
                    'type' => 'text',
                    'instructions' => 'Enter the name of the person giving the testimonial',
                    'required' => 1,
                    'default_value' => '',
                    'placeholder' => 'John Doe',
                    'maxlength' => '',
                ),
                
                // Role Field
                array(
                    'key' => 'field_testimonial_role',
                    'label' => 'Role',
                    'name' => 'role',
                    'type' => 'text',
                    'instructions' => "Enter the customer's position with their company",
                    'required' => 0,
                    'default_value' => '',
                    'placeholder' => 'CEO, Company Name',
                    'maxlength' => '',
                ),
                
                // Image Field
                array(
                    'key' => 'field_testimonial_image',
                    'label' => 'Image',
                    'name' => 'image',
                    'type' => 'image',
                    'instructions' => 'Upload an image of the customer',
                    'required' => 0,
                    'return_format' => 'id', // Can be 'id', 'url', or 'array'
                    'preview_size' => 'medium',
                    'library' => 'all',
                    'min_width' => '',
                    'min_height' => '',
                    'max_size' => '',
                    'mime_types' => '',
                ),
                
                // Color Settings Accordion
                array(
                    'key' => 'field_testimonial_color_settings_accordion',
                    'label' => 'Color Settings',
                    'name' => 'color_settings',
                    'type' => 'accordion',
                    'instructions' => '',
                    'open' => 0,
                    'multi_expand' => 0,
                    'endpoint' => 0,
                ),
                
                // Background Color
                array(
                    'key' => 'field_testimonial_background_color',
                    'label' => 'Background Color',
                    'name' => 'background_color',
                    'type' => 'color_picker',
                    'instructions' => 'Select the background color for the testimonial',
                    'required' => 0,
                    'default_value' => '#FFFFFF',
                    'enable_opacity' => 1,
                ),
                
                // Text Color
                array(
                    'key' => 'field_testimonial_text_color',
                    'label' => 'Text Color',
                    'name' => 'text_color',
                    'type' => 'color_picker',
                    'instructions' => 'Select the text color for the testimonial',
                    'required' => 0,
                    'default_value' => '#333333',
                    'enable_opacity' => 1,
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'block',
                        'operator' => '==',
                        'value' => 'acf/testimonial',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'description' => 'ACF field group for the testimonial block',
        ));
    }
}
add_action('acf/init', 'register_testimonial_field_group');