<?php
defined('ABSPATH') || exit;

// ACF saves its metadata at priority 10. A later publication can also
// arrive without an ACF payload, e.g. when publishing a saved draft.
add_action('acf/save_post','mb_provision_doctor',20);
add_action('wp_after_insert_post','mb_provision_doctor',20);

function mb_provision_doctor($id){
    global $wpdb;
    if(!is_numeric($id) || !current_user_can('manage_options') || !current_user_can('edit_post',$id)
        || get_post_type($id)!=='page' || get_post_status($id)!=='publish'
        || !get_post_meta($id,'mb_doctor',true) || get_post_meta($id,'mb_worker',true)) return;
    $schedule=get_option('mb_schedule');
    if(!$schedule || !defined('EASY_APPOINTMENTS_VERSION')) return;
    $lock='medibook_setup_'.(int)$id;
    if(!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,5)',$lock))) return;
    try {
        wp_cache_delete($id,'post_meta');
        if(get_post_meta($id,'mb_worker',true)) return;
        $wpdb->query('START TRANSACTION');
        $saved=$wpdb->insert($wpdb->prefix.'ea_staff',[
            'name'=>get_post_field('post_title',$id,'raw'),'email'=>"doctor$id@medibook.example"
        ]);
        $worker=(int)$wpdb->insert_id;
        if(!$saved || !$wpdb->insert($wpdb->prefix.'ea_connections',$schedule+[
            'worker'=>$worker,'slot_count'=>1,'day_of_week'=>'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'time_from'=>'09:00','time_to'=>'18:00','day_from'=>current_time('Y-m-d'),'day_to'=>'2099-12-31',
            'is_working'=>1,'repeat_week'=>1,'group_id'=>$worker
        ]) || !add_post_meta($id,'mb_worker',$worker,true)){
            $wpdb->query('ROLLBACK');
            error_log('MediBook schedule creation failed for page '.(int)$id);
            return;
        }
        $wpdb->query('COMMIT');
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    }
}
