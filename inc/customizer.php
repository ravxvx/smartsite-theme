<?php
if (!defined('ABSPATH')) exit;
function smartsite_customize_register($wp_customize) {
    $wp_customize->add_section('smartsite_contact', array(
        'title'=>__('SmartSite Contact Details','smartsite'),
        'priority'=>35,
        'description'=>__('Optional contact details used in the theme footer.','smartsite')
    ));
    $fields = array(
        'smartsite_email'=>array('label'=>__('Contact email','smartsite'),'default'=>''),
        'smartsite_phone'=>array('label'=>__('Contact phone','smartsite'),'default'=>''),
        'smartsite_footer_note'=>array('label'=>__('Footer note','smartsite'),'default'=>'Practical technology. Built around your needs.')
    );
    foreach ($fields as $id=>$field) {
        $wp_customize->add_setting($id,array('default'=>$field['default'],'sanitize_callback'=>'sanitize_text_field'));
        $wp_customize->add_control($id,array('label'=>$field['label'],'section'=>'smartsite_contact','type'=>'text'));
    }
}
add_action('customize_register','smartsite_customize_register');
