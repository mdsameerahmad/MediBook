<?php
/**
 * Plugin Name: MediBook Clinic
 * Description: Doctor directory and demo appointment integration.
 * Version: 2.0
 */
defined('ABSPATH') || exit;
require_once __DIR__.'/booking.php';
require_once __DIR__.'/mail.php';
require_once __DIR__.'/scheduling.php';
add_action('acf/init',function(){
    $fields=[];
    foreach (['doctor'=>'true_false','department'=>'text','qualifications'=>'text','experience'=>'number','fee'=>'number','focus'=>'text'] as $key=>$type) {
        $field=['key'=>'field_mb_'.$key,'name'=>'mb_'.$key,'type'=>$type,'label'=>ucfirst($key),'min'=>0];
        if ($key!=='doctor') {
            $field['required']=1;
            $field['conditional_logic']=[[['field'=>'field_mb_doctor','operator'=>'==','value'=>'1']]];
        } else $field['instructions']='List this page as a doctor. Use Dr. Name as title and a featured image.';
        $fields[]=$field;
    }
    acf_add_local_field_group(['key'=>'group_mb','title'=>'MediBook doctor','fields'=>$fields,
        'location'=>[[['param'=>'post_type','operator'=>'==','value'=>'page']]]]);
});
function mb_directory(){
    static $rows;
    if (isset($rows)) return $rows;
    $rows=[];
    $pages=get_posts(['post_type'=>'page','post_status'=>'publish','has_password'=>false,'numberposts'=>-1,'meta_key'=>'mb_doctor','meta_value'=>'1','orderby'=>'title','order'=>'ASC']);
    foreach ($pages as $page) {
        $id=$page->ID;
        $read=fn($key)=>esc_html((string)get_post_meta($id,'mb_'.$key,true));
        $dept=$read('department');
        $rows[$page->post_name]=[
            esc_html(preg_replace('/^Dr\.\s*/i','',$page->post_title)), $dept,
            get_the_post_thumbnail_url($id,'large') ?: (int)$read('photo'),
            ['Cardiology'=>'heart','Pediatrics'=>'baby','Dermatology'=>'skin'][$dept]??'logo',
            $read('qualifications'),$read('experience'),$read('focus'),$read('fee'),get_permalink($id),$id
        ];
    }
    return $rows;
}
add_filter('the_content',function($content){
    if(is_page() && in_the_loop() && is_main_query() && get_post_meta(get_the_ID(),'mb_doctor',true)
        && !str_contains($content,'class="bio"')) {
        return do_shortcode('[medibook section="profile"]');
    }
    return $content;
},99);
