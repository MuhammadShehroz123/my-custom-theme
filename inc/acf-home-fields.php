<?php
add_action('acf/init', function() {
    if ( ! function_exists('acf_add_local_field_group') ) return;

    acf_add_local_field_group(array(
        'key' => 'group_home',
        'title' => 'Home Page',
        'fields' => array(
            // Hero
            array('key'=>'f1','label'=>'Hero Title','name'=>'home_hero_title','type'=>'text'),
            array('key'=>'f2','label'=>'Hero Text','name'=>'home_hero_text','type'=>'textarea'),
            array('key'=>'f3','label'=>'Hero Button Text','name'=>'home_hero_btn_text','type'=>'text'),
            array('key'=>'f4','label'=>'Hero Button Link','name'=>'home_hero_btn_link','type'=>'url'),
            array('key'=>'f5','label'=>'Hero Background','name'=>'home_hero_bg','type'=>'image','return_format'=>'array'),

            // Stats
            array(
                    'key'   => 'f6',
                    'label' => 'Stats Title',
                    'name'  => 'home_stats_title',
                    'type'  => 'text',
                ),
            array(
                    'key'          => 'f7',
                    'label'        => 'Stats Items',
                    'name'         => 'home_stats_items',
                    'type'         => 'repeater',
                    'layout'       => 'table',
                    'button_label' => 'Add Stat',
                    'sub_fields'   => array(
                    array(
                        'key'   => 'f7a',
                        'label' => 'Number',
                        'name'  => 'stat_number',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'f7b',
                        'label' => 'Unit',
                        'name'  => 'stat_unit',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'f7c',
                        'label' => 'Text',
                        'name'  => 'stat_text',
                        'type'  => 'text',
                    ),
                ),
            ),

            // CTA
            array('key'=>'f8','label'=>'CTA Title','name'=>'home_cta_title','type'=>'text'),
            array('key'=>'f9','label'=>'CTA Text','name'=>'home_cta_text','type'=>'textarea'),
            array('key'=>'f10','label'=>'CTA Button Text','name'=>'home_cta_btn_text','type'=>'text'),
            array('key'=>'f11','label'=>'CTA Button Link','name'=>'home_cta_btn_link','type'=>'url'),
            array('key'=>'f12','label'=>'CTA Image','name'=>'home_cta_image','type'=>'image','return_format'=>'array'),

            // Quality
            array('key'=>'f13','label'=>'Quality Quote','name'=>'home_quality_quote','type'=>'textarea'),
            array('key'=>'f14','label'=>'Quality Author Name','name'=>'home_quality_author','type'=>'text'),
            array('key'=>'f15','label'=>'Quality Author Role','name'=>'home_quality_role','type'=>'text'),
            array('key'=>'f16','label'=>'Quality Author Image','name'=>'home_quality_author_img','type'=>'image','return_format'=>'array'),
            array('key'=>'f17','label'=>'Quality Logos Image','name'=>'home_quality_logos','type'=>'image','return_format'=>'array'),
            array('key'=>'f18','label'=>'Quality Label','name'=>'home_quality_label','type'=>'text'),
            array('key'=>'f19','label'=>'Quality Title','name'=>'home_quality_title','type'=>'text'),
            array('key'=>'f20','label'=>'Quality Text','name'=>'home_quality_text','type'=>'textarea'),
            array('key'=>'f21','label'=>'Quality Button Text','name'=>'home_quality_btn_text','type'=>'text'),
            array('key'=>'f22','label'=>'Quality Button Link','name'=>'home_quality_btn_link','type'=>'url'),

            // Company
            array('key'=>'f23','label'=>'Company Image','name'=>'home_company_image','type'=>'image','return_format'=>'array'),
            array('key'=>'f24','label'=>'Company Label','name'=>'home_company_label','type'=>'text'),
            array('key'=>'f25','label'=>'Company Title','name'=>'home_company_title','type'=>'text'),
            array(
                'key'          => 'f26',
                'label'        => 'Company Items',
                'name'         => 'home_company_items',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Item',
                'sub_fields'   => array(
                    array(
                        'key'   => 'f26a',
                        'label' => 'Text',
                        'name'  => 'info_text',
                        'type'  => 'text',
                    ),
                ),
            ),

            // Team
            array('key'=>'f27','label'=>'Team Label','name'=>'home_team_label','type'=>'text'),
            array('key'=>'f28','label'=>'Team Title','name'=>'home_team_title','type'=>'text'),
            array(
                'key'          => 'f29',
                'label'        => 'Team Items',
                'name'         => 'home_team_items',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Item',
                'sub_fields'   => array(
                    array(
                        'key'   => 'f29a',
                        'label' => 'Text',
                        'name'  => 'info_text',
                        'type'  => 'text',
                    ),
                ),
            ),
            array('key'=>'f30','label'=>'Team Image','name'=>'home_team_image','type'=>'image','return_format'=>'array'),

            // Team
            array('key'=>'f27','label'=>'Team Label','name'=>'home_team_label','type'=>'text'),
            array('key'=>'f28','label'=>'Team Title','name'=>'home_team_title','type'=>'text'),
            array(
                'key'          => 'f29',
                'label'        => 'Team Items',
                'name'         => 'home_team_items',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Item',
                'sub_fields'   => array(
                    array(
                        'key'   => 'f29a',
                        'label' => 'Text',
                        'name'  => 'info_text',
                        'type'  => 'text',
                    ),
                ),
            ),
            array('key'=>'f30','label'=>'Team Image','name'=>'home_team_image','type'=>'image','return_format'=>'array'),

            // Services
            array('key'=>'f31','label'=>'Services Label','name'=>'home_services_label','type'=>'text'),
            array('key'=>'f32','label'=>'Services Title','name'=>'home_services_title','type'=>'text'),
            array('key'=>'f33','label'=>'Services Subtitle','name'=>'home_services_subtitle','type'=>'textarea'),
            array(
                'key'          => 'f34',
                'label'        => 'Service Tabs',
                'name'         => 'home_service_tabs',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add Tab',
                'sub_fields'   => array(
                    array(
                        'key'   => 'f34a',
                        'label' => 'Tab Title',
                        'name'  => 'tab_title',
                        'type'  => 'text',
                    ),
                    array(
                        'key'           => 'f34b',
                        'label'         => 'Column Size',
                        'name'          => 'tab_columns',
                        'type'          => 'select',
                        'choices'       => array(
                            '6' => '2 columns (col-sm-6)',
                            '4' => '3 columns (col-sm-4)',
                        ),
                        'default_value' => '4',
                    ),
                    array(
                        'key'          => 'f34c',
                        'label'        => 'Tab Services',
                        'name'         => 'tab_services',
                        'type'         => 'repeater',
                        'layout'       => 'table',
                        'button_label' => 'Add Service',
                        'sub_fields'   => array(
                            array(
                                'key'           => 'f34c1',
                                'label'         => 'Icon',
                                'name'          => 'service_icon',
                                'type'          => 'image',
                                'return_format' => 'array',
                            ),
                            array(
                                'key'   => 'f34c2',
                                'label' => 'Title',
                                'name'  => 'service_title',
                                'type'  => 'text',
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
    ));
});