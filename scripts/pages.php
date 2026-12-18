<?php
if (!defined('ABSPATH')) exit;
if(get_stylesheet()!=='medibook') switch_theme('medibook');
require_once get_theme_file_path('functions.php');
if (get_option('medibook_seeded')) return;
$sections=['hero'=>'','departments'=>'Explore departments','doctors'=>'Featured doctors','services'=>'Care at our clinic','process'=>'How booking will work','stories'=>'Patient stories','faq'=>'Frequently asked questions','contact'=>''];
$pages=['home'=>['Home',$sections],'about-us'=>['About Us',['about'=>'']],'departments'=>['Departments',['directory'=>'']],'doctors'=>['Doctors',['doctors'=>'Our specialists']],'book-appointment'=>['Book Appointment',['process'=>'Online booking is currently unavailable']],'contact-us'=>['Contact Us',['contact'=>'']]];
foreach(mb_examples() as $slug=>$doctor) $pages[$slug]=['Dr. '.$doctor[0],[$slug=>'']];
function mb_widget($type,$settings){
    return ['id'=>bin2hex(random_bytes(4)),'elType'=>'widget','widgetType'=>$type,'settings'=>$settings,'elements'=>[]];
}
foreach($pages as $slug=>[$title,$parts]){
    $existing=get_page_by_path($slug); if ($existing && get_post_meta($existing->ID,"_elementor_data",true)) continue;
    $data=[];
    $fallback='';
    foreach ($parts as $part=>$heading){
        $widgets=[];
        if($heading) $widgets[]=mb_widget('heading',['title'=>$heading,'header_size'=>'h2']);
        $code='[medibook section="'.$part.'"]';
        $widgets[]=mb_widget('shortcode',['shortcode'=>$code]);
        $fallback.=($heading?"<h2>$heading</h2>":'').$code."\n";
        $data[]=['id'=>bin2hex(random_bytes(4)),'elType'=>'container','settings'=>['content_width'=>'full','flex_direction'=>'column','flex_direction_mobile'=>'column','css_classes'=>'mb-panel '.$part.($heading?' inset':''),'_title'=>ucfirst($part)],'elements'=>$widgets];
    }
    $id=$existing ? $existing->ID : wp_insert_post(['post_title'=>$title,'post_name'=>$slug,'post_type'=>'page','post_status'=>'publish','post_content'=>wp_slash($fallback)],true);
    if(is_wp_error($id)) throw new Exception($id->get_error_message());
    update_post_meta($id,'_elementor_edit_mode','builder');
    update_post_meta($id,'_elementor_template_type','wp-page');
    update_post_meta($id,'_elementor_version','4.4.3');
    update_post_meta($id,'_elementor_data',wp_slash(wp_json_encode($data)));
    if($slug==='home'){
        update_option('show_on_front','page');
        update_option('page_on_front',$id);
    }
}
flush_rewrite_rules(false);
update_option('medibook_seeded',1);
