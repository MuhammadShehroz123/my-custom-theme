<?php
add_action('acf/init', function() {
    if ( ! function_exists('acf_add_local_field_group') ) return;

    acf_add_local_field_group(array(
        'key'    => 'group_service',
        'title'  => 'Service Page Content',
        'fields' => array(
            // Section 1 — Top
            array('key'=>'s1','label'=>'Breadcrumb','name'=>'service_breadcrumb','type'=>'text'),
            array('key'=>'s2','label'=>'Banner Image','name'=>'service_banner','type'=>'image','return_format'=>'array'),
            array('key'=>'s3','label'=>'Page Title','name'=>'service_title','type'=>'text'),
            array('key'=>'s4','label'=>'Intro Text','name'=>'service_intro','type'=>'wysiwyg'),
            array('key'=>'s5','label'=>'Button Text','name'=>'service_btn_text','type'=>'text','default_value'=>'KONTAKT'),
            array('key'=>'s6','label'=>'Button Link','name'=>'service_btn_link','type'=>'url'),

            // Section 2 — Grid
            array('key'=>'s7','label'=>'Grid Label','name'=>'service_grid_label','type'=>'text'),
            array('key'=>'s8','label'=>'Grid Title','name'=>'service_grid_title','type'=>'text'),
            array(
                'key'          => 's9',
                'label'        => 'Service Boxes',
                'name'         => 'service_boxes',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Box',
                'sub_fields'   => array(
                    array(
                        'key'           => 's9a',
                        'label'         => 'Icon',
                        'name'          => 'box_icon',
                        'type'          => 'image',
                        'return_format' => 'array',
                    ),
                    array(
                        'key'   => 's9b',
                        'label' => 'Text',
                        'name'  => 'box_text',
                        'type'  => 'text',
                    ),
                    array(
                        'key'     => 's9c',
                        'label'   => 'Column Size',
                        'name'    => 'box_column',
                        'type'    => 'select',
                        'choices' => array(
                            '4' => '3 per row (col-sm-4)',
                            '6' => '2 per row (col-sm-6)',
                        ),
                        'default_value' => '4',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'page_template',
                    'operator' => '==',
                    'value'    => 'template-service.php',
                ),
            ),
        ),
    ));
});