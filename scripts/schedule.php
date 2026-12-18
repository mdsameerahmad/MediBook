<?php
if(!defined('ABSPATH')) exit;
function mb_seed_row($table,$data){
    global $wpdb;
    if(!$wpdb->insert($wpdb->prefix.'ea_'.$table,$data)) throw new RuntimeException($wpdb->last_error);
    return (int)$wpdb->insert_id;
}
if(!get_option('mb_schedule')){
    $location=mb_seed_row('locations',['name'=>'MediBook Clinic','address'=>'18 Willow Lane, Demo Park, Pune']);
    $service=mb_seed_row('services',['name'=>'Consultation','sequence'=>1,'duration'=>30,'slot_step'=>30,'price'=>800]);
    update_option('mb_schedule',compact('location','service'));
}
foreach(mb_directory() as $doctor) mb_provision_doctor($doctor[9]);
foreach(['home','book-appointment'] as $slug){
    $id=get_page_by_path($slug)->ID;
    $before=$slug==='home'?'How booking will work':'Online booking is currently unavailable';
    $after=$slug==='home'?'How to book':'Choose your visit';
    $data=get_post_meta($id,'_elementor_data',true);
    if(str_contains($data,$before)){
        update_post_meta($id,'_elementor_data',wp_slash(str_replace($before,$after,$data)));
        wp_update_post(['ID'=>$id,'post_content'=>str_replace($before,$after,get_post_field('post_content',$id))]);
        delete_post_meta($id,'_elementor_element_cache');
    }
}
