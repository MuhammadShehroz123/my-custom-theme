<?php
add_action('acf/init', function() {
    if ( ! function_exists('acf_add_local_field_group') ) return;

    acf_add_local_field_group(array(
        'key'    => 'group_kontakt',
        'title'  => 'Kontakt Page Content',
        'fields' => array(
            array('key'=>'k1','label'=>'Breadcrumb','name'=>'contact_breadcrumb','type'=>'text'),
            array('key'=>'k2','label'=>'Page Title','name'=>'contact_title','type'=>'text'),
            array('key'=>'k3','label'=>'Form Image','name'=>'contact_form_image','type'=>'image','return_format'=>'array'),
            array('key'=>'k4','label'=>'Form Title','name'=>'contact_form_title','type'=>'text'),
            array('key'=>'k5','label'=>'Form Text','name'=>'contact_form_text','type'=>'textarea'),
            array('key'=>'k6','label'=>'Phone','name'=>'contact_phone','type'=>'text'),
            array('key'=>'k7','label'=>'Email','name'=>'contact_email','type'=>'text'),
            array('key'=>'k8','label'=>'Address','name'=>'contact_address','type'=>'text'),
            array('key'=>'k9','label'=>'Google Map URL','name'=>'contact_map','type'=>'url'),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'page_template',
                    'operator' => '==',
                    'value'    => 'template-kontakt.php',
                ),
            ),
        ),
    ));
});