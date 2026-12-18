<?php
if(PHP_SAPI!=='cli') exit;
$_SERVER['HTTP_HOST']='127.0.0.1:8088';
$_SERVER['REQUEST_URI']='/';
$_SERVER['SERVER_PROTOCOL']='HTTP/1.1';
require dirname(__DIR__).'/wordpress/wp-load.php';
wp_set_current_user(1);
require_once ABSPATH.'wp-admin/includes/plugin.php';
$plugins=['wp-mail-smtp/wp_mail_smtp.php','easy-appointments/main.php','advanced-custom-fields/acf.php','medibook-clinic/clinic.php'];
foreach($plugins as $plugin){
    if(is_plugin_active($plugin)) continue;
    $result=activate_plugin($plugin);
    if(is_wp_error($result)) throw new Exception($result->get_error_message());
}
if(!get_option('mb_doctor_seed')){
    foreach(mb_examples() as $slug=>[$name,$department,$photo,$icon,$qualifications,$experience,$focus]){
        $id=get_page_by_path($slug)->ID;
        foreach(['doctor'=>1,'fee'=>800]+compact('department','photo','qualifications','experience','focus') as $key=>$value){
            update_post_meta($id,'mb_'.$key,$value);
            update_post_meta($id,'_mb_'.$key,'field_mb_'.$key);
        }
    }
    update_option('mb_doctor_seed',1);
}
if(!function_exists('mb_directory')) require_once WP_PLUGIN_DIR.'/medibook-clinic/clinic.php';
require __DIR__.'/schedule.php';
$config=get_option('wp_mail_smtp',[]);
$config['mail']=array_merge($config['mail']??[],['mailer'=>'smtp','from_email'=>'clinic@medibook.example','from_name'=>'MediBook','from_email_force'=>true,'from_name_force'=>true]);
$config['smtp']=['host'=>'127.0.0.1','port'=>10258,'encryption'=>'','autotls'=>false,'auth'=>false];
update_option('wp_mail_smtp',$config);
delete_transient('wp_mail_smtp_activation_redirect');
echo "Clinic configured\n";
