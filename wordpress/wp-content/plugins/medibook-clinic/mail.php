<?php
defined('ABSPATH') || exit;
// Fail closed if the local-only transport is unavailable or changed.
add_filter('pre_wp_mail',function($result){
    $config=get_option('wp_mail_smtp');
    if(!function_exists('wp_mail_smtp') || ($config['mail']['mailer']??'')!=='smtp'
        || ($config['smtp']['host']??'')!=='127.0.0.1' || (int)($config['smtp']['port']??0)!==10258) return false;
    return $result;
},1);
add_action('phpmailer_init',function($mail){
    $mail->isSMTP();
    $mail->Host='127.0.0.1';
    $mail->Port=10258;
    $mail->SMTPAuth=false;
    $mail->SMTPSecure='';
    $mail->SMTPAutoTLS=false;
    $mail->Timeout=4;
},PHP_INT_MAX);
add_action('mb_confirmed',function($id,$row,$doctor){
    $name=wp_specialchars_decode($doctor[0],ENT_QUOTES);
    $body="MediBook Clinic | Demo reservation #$id\n\nDr. $name\nDate: {$row['date']}\nTime: {$row['start']} IST\nFee: INR {$row['price']}\n\nFictional visit for demonstration only.";
    $GLOBALS['mb_captured']=wp_mail('visitor@medibook.example',"MediBook appointment #$id confirmed",$body);
},10,3);
