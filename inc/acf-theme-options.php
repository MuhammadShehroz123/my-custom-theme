<?php
// Theme Options page (Admin sidebar mein dikhega)
add_action('acf/init', function() {
    if ( ! function_exists('acf_add_options_page') ) return;

    acf_add_options_page(array(
        'page_title' => 'Theme Settings',
        'menu_title' => 'Theme Settings',
        'menu_slug'  => 'theme-settings',
        'capability' => 'edit_posts',
    ));
});

// Header fields
add_action('acf/init', function() {
    if ( ! function_exists('acf_add_local_field_group') ) return;

    acf_add_local_field_group(array(
        'key'    => 'group_theme_options',
        'title'  => 'Theme Settings',
        'fields' => array(
            // Logo
            array(
                'key'           => 'opt1',
                'label'         => 'Logo',
                'name'          => 'site_logo',
                'type'          => 'image',
                'return_format' => 'array',
            ),
            // Kontakt button
            array(
                'key'   => 'opt2',
                'label' => 'Contact Button Text',
                'name'  => 'header_contact_text',
                'type'  => 'text',
                'default_value' => 'Kontakt',
            ),
            array(
                'key'   => 'opt3',
                'label' => 'Contact Button Link',
                'name'  => 'header_contact_link',
                'type'  => 'url',
            ),
            // Mobile menu — NESTED repeater
            array(
                'key'          => 'opt4',
                'label'        => 'Mobile Menu Sections',
                'name'         => 'mobile_menu_sections',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add Section',
                'sub_fields'   => array(
                    array(
                        'key'   => 'opt4a',
                        'label' => 'Section Title',
                        'name'  => 'section_title',
                        'type'  => 'text',
                    ),
                    array(
                        'key'          => 'opt4b',
                        'label'        => 'Menu Items',
                        'name'         => 'section_items',
                        'type'         => 'repeater',
                        'layout'       => 'table',
                        'button_label' => 'Add Item',
                        'sub_fields'   => array(
                            array(
                                'key'           => 'opt4b1',
                                'label'         => 'Icon',
                                'name'          => 'item_icon',
                                'type'          => 'image',
                                'return_format' => 'array',
                            ),
                            array(
                                'key'   => 'opt4b2',
                                'label' => 'Text',
                                'name'  => 'item_text',
                                'type'  => 'text',
                            ),
                            array(
                                'key'   => 'opt4b3',
                                'label' => 'Link',
                                'name'  => 'item_link',
                                'type'  => 'url',
                            ),
                        ),
                    ),
                ),
            ),

            // Footer Logo
            array(
                'key'           => 'opt5',
                'label'         => 'Footer Logo',
                'name'          => 'footer_logo',
                'type'          => 'image',
                'return_format' => 'array',
            ),
            // Social Links
            array(
                'key'          => 'opt6',
                'label'        => 'Social Links',
                'name'         => 'social_links',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Link',
                'sub_fields'   => array(
                    array(
                        'key'     => 'opt6a',
                        'label'   => 'Icon',
                        'name'    => 'social_icon',
                        'type'    => 'select',
                        'choices' => array(
                        'fa-linkedin-square' => 'LinkedIn',
                        'fa-envelope'        => 'Email',
                    ),
                ),
                    array(
                        'key'   => 'opt6b',
                        'label' => 'URL',
                        'name'  => 'social_url',
                        'type'  => 'url',
                    ),
                ),
            ),
            // Footer Link Columns (nested repeater)
            array(
                'key'          => 'opt7',
                'label'        => 'Footer Link Columns',
                'name'         => 'footer_link_columns',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add Column',
                'sub_fields'   => array(
                    array(
                        'key'   => 'opt7a',
                        'label' => 'Column Title',
                        'name'  => 'column_title',
                        'type'  => 'text',
                    ),
                    array(
                        'key'          => 'opt7b',
                        'label'        => 'Links',
                        'name'         => 'column_links',
                        'type'         => 'repeater',
                        'layout'       => 'table',
                        'button_label' => 'Add Link',
                        'sub_fields'   => array(
                            array(
                                'key'   => 'opt7b1',
                                'label' => 'Text',
                                'name'  => 'link_text',
                                'type'  => 'text',
                            ),
                            array(
                                'key'   => 'opt7b2',
                                'label' => 'URL',
                                'name'  => 'link_url',
                                'type'  => 'url',
                            ),
                        ),
                    ),
                ),
            ),
        // Contact Info
            array('key'=>'opt8','label'=>'Phone Label','name'=>'footer_phone_label','type'=>'text','default_value'=>'Telefon'),
            array('key'=>'opt9','label'=>'Phone Number','name'=>'footer_phone','type'=>'text'),
            array('key'=>'opt10','label'=>'Email Label','name'=>'footer_email_label','type'=>'text','default_value'=>'Mail'),
            array('key'=>'opt11','label'=>'Email','name'=>'footer_email','type'=>'email'),
            array('key'=>'opt12','label'=>'Company Name','name'=>'footer_company','type'=>'text'),
            array('key'=>'opt13','label'=>'Address','name'=>'footer_address','type'=>'text'),
            array('key'=>'opt14','label'=>'Representative Label','name'=>'footer_rep_label','type'=>'text','default_value'=>'Vertreten durch:'),
            array('key'=>'opt15','label'=>'Representative Name','name'=>'footer_rep_name','type'=>'text'),
            // Bottom Bar
            array('key'=>'opt16','label'=>'Impressum Link','name'=>'footer_impressum_link','type'=>'url'),
            array('key'=>'opt17','label'=>'Privacy Link','name'=>'footer_privacy_link','type'=>'url'),
            array('key'=>'opt18','label'=>'Copyright Text','name'=>'footer_copyright','type'=>'text','default_value'=>'©2026 - All Right Reserved. Ex-Mil'),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'options_page',
                    'operator' => '==',
                    'value'    => 'theme-settings',
                ),
            ),
        ),
    ));
});